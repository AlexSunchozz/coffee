import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { execFileSync } from 'node:child_process';

// Render through the existing PHP front controller. The sentinel also supports
// repository names with dots, which the production APP_BASE_PATH does not allow.
const root = fileURLToPath(new URL('../', import.meta.url));
const dist = path.join(root, 'dist');
const output = path.join(root, 'pages-demo');
const sentinel = '/__coffee_pages_base__';
const base = (process.env.PAGES_BASE_PATH ?? '').replace(/\/+$/, '');
if (base && !/^\/(?:[A-Za-z0-9._-]+\/)*[A-Za-z0-9._-]+$/.test(base)) {
  throw new Error('Invalid PAGES_BASE_PATH: ' + base);
}
if (base.split('/').some((part) => part === '.' || part === '..')) {
  throw new Error('Invalid PAGES_BASE_PATH: ' + base);
}
if (!fs.existsSync(path.join(dist, 'index.php'))) {
  throw new Error('Сначала выполните npm run build.');
}
const php = process.env.COFFEE_PHP || 'php';
const scratch = fs.mkdtempSync(path.join(os.tmpdir(), 'coffee-pages-'));
const config = path.join(scratch, 'empty.env');
fs.writeFileSync(config, '');
// Never use a developer's .env or production credentials for static rendering.
const env = { ...process.env };
for (const key of Object.keys(env)) {
  if (/^(APP_|COFFEE_ENV_FILE$|FORM_|TELEGRAM_|SMTP_|MAIL_)/i.test(key)) delete env[key];
}
Object.assign(env, {
  COFFEE_ENV_FILE: config, APP_BASE_PATH: sentinel, APP_ENV: 'development',
  APP_URL: '', FORM_TEST_MODE: 'true', TELEGRAM_ENABLED: 'false', SMTP_ENABLED: 'false',
});
function render(arg) {
  return execFileSync(php, [
    '-d', 'display_errors=stderr', '-d', `session.save_path=${scratch}`,
    'scripts/check-render.php', arg,
  ], { cwd: root, env, encoding: 'utf8', timeout: 15000, maxBuffer: 16 * 1024 * 1024 });
}
const publicDirs = ['css', 'js', 'img', 'fonts'];
const publicExt = new Set(['.css', '.js', '.mjs', '.svg', '.png', '.jpg', '.jpeg', '.webp', '.avif', '.gif', '.ico', '.woff', '.woff2', '.ttf', '.otf', '.eot', '.txt']);
function copyPublic(from, to) {
  for (const entry of fs.readdirSync(from, { withFileTypes: true })) {
    if (entry.name.startsWith('.')) continue;
    const source = path.join(from, entry.name);
    const target = path.join(to, entry.name);
    if (entry.isDirectory()) {
      fs.mkdirSync(target, { recursive: true });
      copyPublic(source, target);
    } else if (entry.isFile() && publicExt.has(path.extname(entry.name).toLowerCase())) {
      fs.copyFileSync(source, target);
    } else {
      throw new Error('Unexpected public asset: ' + source);
    }
  }
}
try {
  const routes = JSON.parse(render('--routes'));
  if (!Array.isArray(routes) || !routes.includes('/')) throw new Error('Missing root route');
  for (const route of routes) {
    if (typeof route !== 'string' || (route !== '/' && !/^\/[A-Za-z0-9_-]+(?:\/[A-Za-z0-9_-]+)*$/.test(route))) {
      throw new Error('Unsupported static route: ' + route);
    }
    if (publicDirs.includes(route.split('/')[1])) throw new Error('Route conflicts with assets: ' + route);
  }
  fs.rmSync(output, { recursive: true, force: true });
  fs.mkdirSync(output, { recursive: true });
  for (const dir of publicDirs) {
    fs.mkdirSync(path.join(output, dir));
    copyPublic(path.join(dist, dir), path.join(output, dir));
  }
  for (const file of ['site.webmanifest', 'favicon.ico']) {
    if (fs.existsSync(path.join(dist, file))) fs.copyFileSync(path.join(dist, file), path.join(output, file));
  }
  fs.copyFileSync(path.join(root, 'scripts/demo-forms.js'), path.join(output, 'js/demo-forms.js'));
  fs.writeFileSync(path.join(output, '.nojekyll'), '');

  function writePage(route, filename) {
    let html = render(route);
    if (!/<!doctype html>/i.test(html) || /<\?(?:php|=)/i.test(html)) throw new Error('Invalid HTML: ' + route);
    // Convert route URLs to directory URLs, retaining fragments and query strings.
    html = html.replace(/\b(href|src|srcset|poster)=(['"])([\s\S]*?)\2/gi, (whole, attr, quote, value) => {
      if (attr.toLowerCase() === 'href' && value.startsWith(sentinel + '/')) {
        const [, pathname, suffix = ''] = value.slice(sentinel.length).match(/^([^?#]*)([?#].*)?$/s);
        if (routes.includes(pathname) && pathname !== '/') value = sentinel + pathname + '/' + suffix;
      }
      return `${attr}=${quote}${value.replaceAll(sentinel + '/', base + '/')}${quote}`;
    });
    // Keep the real form layout and client-side validation; no real form action or tokens.
    html = html.replace(/<form\b[^>]*\bdata-coffee-form(?=[\s>])[^>]*>/gi, (tag) => tag
      .replace(/\saction=(['"])[\s\S]*?\1/i, '')
      .replace(/\bdata-coffee-form(?=[\s>])/i, 'data-coffee-demo-form'))
      .replace(/<input\b[^>]*\bname=(['"])(?:csrf|request_id)\1[^>]*>\s*/gi, '');
    // Block native form submission even when JavaScript is unavailable.
    html = html.replace(/<head>/i, '<head>\n    <meta http-equiv="Content-Security-Policy" content="form-action \'none\'">');
    html = html.replace(/<\/body>/i, `<script defer src="${base}/js/demo-forms.js"></script>\n</body>`);
    if (html.includes(sentinel) || /\bname=["']csrf["']|\bdata-coffee-form(?=[\s>])|\/api\/send\.php/i.test(html)) {
      throw new Error('Unresolved URL or production form: ' + route);
    }
    const destination = path.join(output, filename);
    fs.mkdirSync(path.dirname(destination), { recursive: true });
    fs.writeFileSync(destination, html);
    console.log(`${route} -> ${filename}`);
  }
  for (const route of routes) writePage(route, path.posix.join(route.slice(1), 'index.html'));
  writePage('--404', '404.html');
  console.log(`GitHub Pages: ${routes.length} pages + 404; base=${base || '/'}`);
} catch (error) {
  fs.rmSync(output, { recursive: true, force: true });
  throw error;
} finally {
  fs.rmSync(scratch, { recursive: true, force: true });
}
