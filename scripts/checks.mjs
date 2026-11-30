import fs from 'node:fs';
import path from 'node:path';
import { execFileSync } from 'node:child_process';

export const php = process.env.COFFEE_PHP || 'php';

export function filesUnder(directory) {
  if (!fs.existsSync(directory)) return [];
  return fs.readdirSync(directory, { recursive: true, withFileTypes: true })
    .filter((entry) => entry.isFile())
    .map((entry) => path.join(entry.parentPath, entry.name));
}

export async function checkSections() {
  const code = "define('COFFEE_PRIVATE', __DIR__ . '/src'); echo json_encode(require COFFEE_PRIVATE . '/config/routes.php', JSON_THROW_ON_ERROR);";
  const routes = JSON.parse(runPhp(['-r', code]));
  const views = new Set(Object.values(routes).map(({ view }) => view));
  const seen = new Map();
  for (const directory of ['src/sections', 'src/pages']) {
    for (const file of filesUnder(directory).filter((entry) => entry.endsWith('.php'))) {
      const dir = path.dirname(file);
      const name = path.basename(dir);
      const template = path.relative('src', file).split(path.sep).join('/').slice(0, -4);
      if (path.basename(file) !== name + '.php' || views.has(template)) continue;
      if (directory === 'src/sections' && path.dirname(dir) !== path.normalize(directory)) continue;
      if (seen.has(name)) {
        throw new Error('Секция «' + name + '» объявлена дважды: ' + seen.get(name) + ' и ' + dir);
      }
      seen.set(name, dir);
    }
  }
}

const unresolved = /@@[A-Za-z_][\w.]*/;
const short = 'а|в|во|и|к|ко|о|об|обо|с|со|у|я|на|но|по|за|из|изо|от|до|не|ни|ну|да|для|при|без|под|над|про|или|как|что|это|его|её|их|мы|вы|он|она|оно|они';
const hanging = new RegExp('(?:^|[ \\t\\r\\n(«"„\\u0001])(' + short + ')[ \\t\\r\\n]+(?=[^\\s\\u0001])', 'gi');
const trailing = /[ \t\r\n]+(?:же|ли|бы)(?=[\s.,!?…;:\u0001]|$)/gi;

function checkHtml(route, html) {
  if (unresolved.test(html) || /<\?(?:php|=)/i.test(html) || !/<!doctype html>/i.test(html)) {
    throw new Error('Некорректная HTML-разметка на ' + route);
  }
  if (/<!--[\s\S]*?-->/.test(html)) {
    throw new Error('HTML-комментарий в собранной странице ' + route);
  }

  const visible = html
    .replace(/<(script|style|title)\b[\s\S]*?<\/\1>/gi, '\u0001')
    .replace(/<[^>]+>/g, '\u0001');
  const matches = [...visible.matchAll(hanging), ...visible.matchAll(trailing)];
  const examples = new Set(matches.map((match) =>
    visible.slice(Math.max(0, match.index - 8), match.index + 30).replace(/\u0001/g, ' ').trim()));
  if (examples.size) {
    console.warn('[typograph] ' + route + ': проверьте неразрывные пробелы в «' + [...examples].join('», «') + '»');
  }
}

function runPhp(args) {
  return execFileSync(php, [...args], { encoding: 'utf8', timeout: 15000, maxBuffer: 16 * 1024 * 1024 });
}

export async function checkPhp() {
  const files = [...filesUnder('src'), ...filesUnder('scripts')];
  for (const file of files) {
    if (!file.endsWith('.php')) continue;
    const source = fs.readFileSync(file, 'utf8');
    if (file.startsWith('src' + path.sep) && unresolved.test(source)) {
      throw new Error(file + ': осталась конструкция gulp-file-include');
    }
    runPhp(['-l', file]);
  }
}

export async function checkPages() {
  const render = ['-d', 'display_errors=stderr', 'scripts/check-render.php'];
  const routes = JSON.parse(runPhp([...render, '--routes']));
  for (const route of routes) checkHtml(route, runPhp([...render, route]));
}
