import gulp from 'gulp';
import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
import postcss from 'gulp-postcss';
import autoprefixer from 'autoprefixer';
import pxtorem from 'postcss-pxtorem';
import svgSprite from 'gulp-svg-sprite';
import * as esbuild from 'esbuild';
import browserSync from 'browser-sync';
import { deleteAsync } from 'del';
import fs from 'node:fs';
import path from 'node:path';
import net from 'node:net';
import { execFileSync, spawn } from 'node:child_process';
import { Transform } from 'node:stream';
import { pipeline } from 'node:stream/promises';
import * as prettier from 'prettier';
import { checkPages, checkPhp, checkSections, filesUnder, php } from './scripts/checks.mjs';

const { src, dest, watch, series, parallel } = gulp;
const sass = gulpSass(dartSass);
const bs = browserSync.create();
const isDev = !process.argv.includes('build') && !process.argv.includes('preview');
const host = '127.0.0.1';
const privateDirs = ['pages', 'layout', 'ui', 'sections', 'data', 'services', 'config', 'helpers'];

const paths = {
  styles: 'src/scss/template_styles.scss',
  js: 'src/js/main.js',
  images: ['src/img/**/*.{svg,webp,avif,png,jpg,jpeg,gif,ico}', '!src/img/sprite.svg'],
  icons: 'src/icons/*.svg',
  fonts: 'src/fonts/**/*.woff2',
  root: ['src/root/.htaccess', 'src/root/favicon.ico', 'src/root/site.webmanifest'],
};

const clean = () => deleteAsync(['dist']);
const copy = (globs, output, options = {}) =>
  pipeline(src(globs, { encoding: false, allowEmpty: true, ...options }), dest(output));

const copyTemplates = (globs, output, options = {}) =>
  pipeline(
    src(globs, { base: 'src', encoding: false, allowEmpty: true, ...options }),
    new Transform({
      objectMode: true,
      transform(file, _encoding, done) {
        try {
          if (file.extname === '.php') {
            file.contents = execFileSync(php, ['scripts/strip-template-comments.php'], {
              input: file.contents,
              timeout: 15000,
            });
          }
          done(null, file);
        } catch (error) {
          done(error);
        }
      },
    }),
    dest(output),
  );

async function templates() {
  const publicFiles = ['src/index.php', 'src/bootstrap.php', 'src/api/send.php'];
  const privateFiles = privateDirs.map((dir) => 'src/' + dir + '/**/*.' + (dir === 'data' ? '{json,php}' : 'php'));
  const allowed = new Set(privateDirs.flatMap((dir) => filesUnder('src/' + dir))
    .filter((file) => file.endsWith('.php') || (file.startsWith(path.join('src', 'data') + path.sep) && file.endsWith('.json')))
    .map((file) => path.relative('src', file)));
  await Promise.all([
    copyTemplates(publicFiles, 'dist', { allowEmpty: false }),
    copyTemplates(privateFiles, 'dist/app'),
  ]);

  const stale = privateDirs.flatMap((dir) => filesUnder('dist/app/' + dir))
    .filter((file) => !allowed.has(path.relative('dist/app', file)));
  if (stale.length) await deleteAsync(stale);
}

async function composerVendor() {
  if (!fs.existsSync('vendor/autoload.php')) {
    throw new Error('Установите PHP-зависимости: composer install --no-dev --optimize-autoloader');
  }
  // Развёртывание должно соответствовать composer.lock и содержать только production-пакеты.
  const locked = JSON.parse(fs.readFileSync('composer.lock', 'utf8')).packages;
  const installed = JSON.parse(fs.readFileSync('vendor/composer/installed.json', 'utf8')).packages;
  if (locked.length !== installed.length || locked.some((item) =>
    !installed.some(({ name, version }) => name === item.name && version === item.version))) {
    throw new Error('Состав vendor/ отличается от composer.lock. Выполните composer install --no-dev.');
  }

  await copy([
    'vendor/**/*',
    '!vendor/**/{README.md,SECURITY.md,SMTPUTF8.md,COMMITMENT,VERSION,composer.json,get_oauth_token.php}',
  ], 'dist/app/vendor', { base: 'vendor' });
}

const sassOptions = {
  loadPaths: ['node_modules'],
  quietDeps: true,
  silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'legacy-js-api', 'if-function'],
};
const noCssComments = () => ({
  postcssPlugin: 'no-comments',
  Comment(comment) {
    if (!comment.text.startsWith('!')) comment.remove();
  },
});
noCssComments.postcss = true;

const styles = () =>
  pipeline(
    src(paths.styles, { sourcemaps: isDev }),
    sass(sassOptions),
    postcss([pxtorem({ rootValue: 16, propList: ['*'], minPixelValue: 2, mediaQuery: false }), autoprefixer(), noCssComments()]),
    dest('dist/css', { sourcemaps: isDev ? '.' : false }),
  );

const noPackagesInApp = {
  name: 'no-packages-in-app',
  setup(build) {
    build.onResolve({ filter: /^[^./]/ }, (args) => ({
      errors: [{ text: 'Подключите «' + args.path + '» в src/vendor/vendor.js и экспортируйте через src/js/vendors.js' }],
    }));
  },
};

const scripts = () => esbuild.build({
  entryPoints: [paths.js],
  outfile: 'dist/js/script.js',
  bundle: true,
  format: 'iife',
  target: ['es2018'],
  sourcemap: isDev,
  minify: false,
  logLevel: 'warning',
  plugins: [noPackagesInApp],
});

// Backport upstream d3e6633 to the Swiper 11 modules that use the same guard.
const swiperMergeGuard = {
  name: 'swiper-11-merge-guard',
  setup(build) {
    const patched = new Set();
    build.onLoad({ filter: /swiper[\\/]shared[\\/](utils|ssr-window\.esm|update-swiper)\.mjs$/ }, ({ path: file }) => {
      const source = fs.readFileSync(file, 'utf8');
      const declaration = "  const noExtend = ['__proto__', 'constructor', 'prototype'];";
      const expression = 'noExtend.indexOf(key) < 0';
      if (!source.includes(declaration) || source.split(expression).length !== 2) {
        throw new Error('Проверьте backport CVE-2026-27212 для ' + path.basename(file));
      }
      const contents = source.replace(declaration, '')
        .replace(expression, "key !== '__proto__' && key !== 'constructor' && key !== 'prototype'");
      patched.add(path.basename(file));
      return { contents, loader: 'js', resolveDir: path.dirname(file) };
    });
    build.onEnd(({ errors }) => {
      if (!errors.length && (!patched.has('utils.mjs') || !patched.has('ssr-window.esm.mjs'))) {
        return { errors: [{ text: 'Исправление Swiper 11 не применилось к основным модулям' }] };
      }
    });
  },
};

const vendor = () => esbuild.build({
  entryPoints: { 'js/vendor': 'src/vendor/vendor.js', 'css/vendor': 'src/vendor/vendor.css' },
  outdir: 'dist',
  bundle: true,
  format: 'iife',
  target: ['es2018'],
  minify: true,
  legalComments: 'none',
  logLevel: 'warning',
  plugins: [swiperMergeGuard],
});

async function sprite() {
  fs.mkdirSync('dist/img', { recursive: true });
  if (!fs.readdirSync('src/icons').some((file) => file.endsWith('.svg'))) {
    fs.writeFileSync('dist/img/sprite.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>\n');
    return;
  }
  await pipeline(
    src(paths.icons),
    svgSprite({ mode: { symbol: { dest: '.', sprite: 'sprite.svg' } } }),
    new Transform({
      objectMode: true,
      transform(file, _encoding, callback) {
        file.contents = Buffer.from(file.contents.toString().replace(/<symbol /g, '<symbol overflow="visible" '));
        callback(null, file);
      },
    }),
    dest('dist/img'),
  );
}

const images = () => copy(paths.images, 'dist/img', { base: 'src/img' });
async function fonts() {
  fs.mkdirSync('dist/fonts', { recursive: true });
  await copy(paths.fonts, 'dist/fonts', { base: 'src/fonts' });
}
const root = () => copy(paths.root, 'dist', { base: 'src/root', dot: true });

async function format() {
  if (isDev) return;
  const config = (await prettier.resolveConfig('gulpfile.mjs')) ?? {};
  for (const [file, parser] of [['dist/css/template_styles.css', 'css'], ['dist/js/script.js', 'babel']]) {
    const source = fs.readFileSync(file, 'utf8');
    fs.writeFileSync(file, await prettier.format(source, { ...config, parser }));
  }
}

export const build = series(
  parallel(checkSections, checkPhp),
  clean,
  parallel(templates, composerVendor, styles, scripts, vendor, sprite, images, fonts, root),
  parallel(format, checkPages),
);

function availablePort(preferred) {
  return new Promise((resolve, reject) => {
    const probe = net.createServer();
    probe.once('error', (error) => {
      if (error.code === 'EADDRINUSE' && preferred) resolve(availablePort(0));
      else reject(error);
    });
    probe.listen(preferred, host, () => {
      const port = probe.address().port;
      probe.close((error) => error ? reject(error) : resolve(port));
    });
  });
}

function startPhp(port) {
  return new Promise((resolve, reject) => {
    const args = [
      '-d', 'display_errors=0',
      '-d', 'post_max_size=32K',
      '-d', 'file_uploads=0',
      '-d', 'session.save_path=' + path.resolve('var/sessions'),
      '-S', host + ':' + port, '-t', 'dist', 'scripts/router.php',
    ];
    fs.mkdirSync('var/sessions', { recursive: true });
    const server = spawn(php, args, { stdio: ['ignore', 'inherit', 'pipe'], windowsHide: true });
    const cleanup = () => server.kill();
    const interrupt = () => {
      cleanup();
      process.exit(0);
    };
    const timer = setTimeout(() => {
      cleanup();
      reject(new Error('PHP-сервер не запустился за 10 секунд'));
    }, 10000);
    const exited = (code) => {
      clearTimeout(timer);
      reject(new Error('PHP-сервер завершился, код ' + code));
    };

    server.once('error', (error) => {
      clearTimeout(timer);
      reject(error);
    });
    server.once('exit', exited);
    let startup = '';
    const ready = (chunk) => {
      process.stderr.write(chunk);
      startup += chunk.toString();
      if (!startup.includes('Development Server')) return;
      server.stderr.off('data', ready);
      server.stderr.on('data', (output) => process.stderr.write(output));
      server.off('exit', exited);
      server.once('exit', () => {
        if (bs.active) bs.exit();
        else process.exitCode = 1;
      });
      process.once('exit', cleanup);
      process.once('SIGINT', interrupt);
      process.once('SIGTERM', interrupt);
      clearTimeout(timer);
      resolve(server);
    };
    server.stderr.on('data', ready);
  });
}

function observe(globs, task, remove) {
  // Keep watching when a local edit temporarily breaks PHP, Sass or JS.
  const watcher = watch(globs, { dot: true });
  let pending = Promise.resolve();
  watcher.on('all', (event, file) => {
    if (!['add', 'change', 'unlink'].includes(event)) return;
    pending = pending.then(async () => {
      if (remove && event === 'unlink') await remove(file);
      await task();
      bs.reload();
    }).catch((error) => console.error('[watch]', error.message));
  });
}

const removeAsset = (from, to) => (file) =>
  deleteAsync([path.join(to, path.relative(from, file))]);

const refreshTemplates = series(checkSections, checkPhp, templates, checkPages);
const serve = async () => {
  const proxyPort = await availablePort(0);
  const port = await availablePort(3000);
  const server = await startPhp(proxyPort);
  await new Promise((resolve, reject) => {
    bs.init({ proxy: 'http://' + host + ':' + proxyPort, listen: host, host, port, notify: false, open: false, ui: false },
      (error) => error ? reject(error) : resolve());
  }).catch((error) => {
    server.kill();
    throw error;
  });

  observe('src/**/*.{php,json}', () => new Promise((resolve, reject) =>
    refreshTemplates((error) => error ? reject(error) : resolve())));
  observe('src/**/*.scss', styles);
  observe(['src/**/*.js', '!src/vendor/**'], scripts);
  observe('src/vendor/*', vendor);
  observe(paths.icons, sprite);
  observe(paths.images, images, removeAsset('src/img', 'dist/img'));
  observe(paths.fonts, fonts, removeAsset('src/fonts', 'dist/fonts'));
  observe(paths.root, root, removeAsset('src/root', 'dist'));
};

export default series(build, serve);

export const preview = series(build, async function servePreview() {
  const port = await availablePort(3000);
  await startPhp(port);
  console.log('Preview http://' + host + ':' + port);
});
