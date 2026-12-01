# Coffee — стартовая PHP-вёрстка

Главная страница Coffee собирается из отдельных PHP-шаблонов по макету Figma. Результат сборки, каталог dist/, размещается на PHP-хостинге. Общие цвета, шрифты, размеры контейнера и интервалы секций заданы в src/scss/_variables.scss.

## Требования и установка

- На рабочей машине нужны Node.js 22+, npm, PHP CLI 8.x (от 8.0.16) с curl, mbstring, openssl и сессиями, Composer 2. Для распаковки Composer-пакетов нужен ext-zip или поддерживаемый архиватор.
- На сервере нужны PHP 8.x (от 8.0.16), те же расширения PHP, HTTPS и Apache 2.4 с mod_rewrite или Nginx + PHP-FPM. Node.js и Composer используются на машине сборки. Composer подбирает зависимости с учётом PHP 8.0.16.
- Windows. Установите Node через [официальный установщик](https://nodejs.org/en/download). Распакуйте PHP x64 NTS, добавьте каталог php.exe в PATH, создайте php.ini из php.ini-development. Задайте extension_dir = "ext" и включите extension=curl, extension=mbstring и extension=openssl. Если в выводе `php -m` нет zip и сборка PHP содержит `ext/php_zip.dll`, добавьте extension=zip. Если требуется, установите указанный на странице Microsoft Visual C++ Redistributable. Затем запустите Composer-Setup.exe и укажите php.exe. [PHP для Windows](https://www.php.net/downloads.php?os=windows) · [Composer](https://getcomposer.org/doc/00-intro.md#installation-windows)

~~~powershell
node --version
php --version
php -m
composer --version
npm.cmd ci
composer install --no-dev --prefer-dist --optimize-autoloader
Copy-Item .env.example .env
npm.cmd run dev
~~~

В Windows PowerShell команды npm.cmd работают и при ограничении сценариев ps1. Для локального PHP без добавления в PATH задайте $env:COFFEE_PHP = 'C:\путь\к\php.exe'. Composer PHAR запускается как php composer.phar install --no-dev --prefer-dist --optimize-autoloader. PHP, вызываемый Gulp, должен видеть нужный php.ini.

## Команды

| Команда | Результат |
| --- | --- |
| npm run dev | Сборка, PHP + BrowserSync на http://127.0.0.1:3000, watch, sourcemap и Live Reload. При занятом порте используйте адрес из лога |
| npm run build | Чистая production-сборка dist/, PHP lint, рендер страниц и проверки. Сначала установите обе группы зависимостей |
| npm run build:pages | Статическая демо-сборка pages-demo/ из актуального dist/ для GitHub Pages |
| npm run preview | Чистая production-сборка и локальный PHP без watch и BrowserSync |

Останавливайте dev и preview через Ctrl+C. Если задан APP_BASE_PATH=/coffee, открывайте /coffee/. На локальном dev с HTTP оставьте APP_URL пустым или используйте http://…, иначе secure-cookie сессии потребует HTTPS.

Комментарии остаются в `src/`. Сборка удаляет их из PHP-шаблонов и CSS в `dist/`, сохраняя лицензионные CSS-комментарии `/*! … */`.

## Главная страница, секции и компоненты

Исходники находятся в src/. В dist/ готовые шаблоны и зависимости Composer находятся в app/, а ресурсы — в css/, js/, img/ и fonts/ по мере их появления. Для ресурсов и страниц используйте coffee_asset() и coffee_url(), поскольку адреса могут быть вложенными.

1. Контент главной добавляйте в src/pages/home.php. Маршруты заданы в src/config/routes.php. Каркас оборачивает шаблоны общими head, header, footer и scripts. Страницы `/privacy`, `/consent` и `/cookie` используют общий шаблон и документы из `src/data/legal/`.
2. Компонент или секция — PHP-файл внутри src/ui/<name>/ или src/sections/<name>/. Уникальную секцию главной положите в src/pages/home/<name>/. SCSS лежит рядом, импорты подключаются к существующим общим точкам входа.
3. Передавайте свойства массивом в coffee_render(), внутри доступны только аргументы текущего шаблона. Динамический текст и URL экранируйте с e(). HTML-структуру формируйте в шаблоне с foreach и if. Данные храните в доверенных PHP-массивах или JSON под src/data/. Динамический HTML из данных требует отдельной явно определённой обработки.

~~~php
<?php coffee_render('ui/form/form', [
    'type' => 'contact',
    'submitLabel' => 'Отправить',
    'closeModal' => true,
]); ?>
~~~

`closeModal` необязателен. Схема `contact` в `src/config/forms.php` задаёт список разрешённых полей, их типы, длины и согласие. Общий компонент связывает текст согласия со страницами `/consent` и `/privacy`, которые открываются в новой вкладке. В своей разметке сохраняйте служебные поля компонента и хук `data-coffee-form`. Подключите `data-coffee-form-status` с `role="status"` для обратной связи. Формы с CSRF-токенами должны отдаваться без публичного кэширования.

### Бегущие строки брендов

В [src/data/home.json](src/data/home.json) раздел `brandTabs.rowsByCategory` задаёт логотипы для вкладок `home` («Домашние»), `office` («Для офиса»), `cafe` («Для кофейни») и `grinders` («Кофемолки»). Значение `null` подставляет общий набор из `brandTabs.defaultRows`.

Для отдельного набора замените `null` на массив массивов. Первый вложенный массив задаёт верхнюю строку, второй — нижнюю. Указывайте имена файлов относительно `src/img/home/`. Пример значения для вкладки «Для офиса» в `rowsByCategory`:

~~~json
{
  "office": [
    ["brand-saeco.svg", "brand-bosch.png"],
    ["brand-philips.webp", "brand-delonghi.png"]
  ]
}
~~~

После правки запустите `npm run build`, чтобы перенести данные и ресурсы в `dist/`.

## События формы

События всплывают от элемента form. Их detail содержит { form, type, code }, где form — DOM-элемент, type — ключ схемы, code — результат API.

| Событие | Когда |
| --- | --- |
| coffee:form-success | Подтверждён хотя бы один канал, код sent или partial |
| coffee:form-error | Ошибка валидации на сервере, запроса или доставки |
| coffee:form-test | Валидация и транспорт приложения проверены в development. Реального сообщения нет |

API возвращает JSON с ok, test и code. Клиент сохраняет ключ запроса при ошибке, чтобы повтор запроса не доставлял ту же заявку второй раз. При partial проверяйте незавершённый канал по логу и у получателя. Если ответ потерян или все каналы не подтвердили доставку, используйте исходный идентификатор для проверки статуса и сверяйтесь с получателем перед ручным повтором.

## Секреты и каналы доставки

Настройки задаются переменными окружения или файлом .env рядом с dist/. Путь COFFEE_ENV_FILE позволяет передать абсолютный путь к другому приватному файлу. Переменные процесса приоритетны. В файле одна запись KEY=value на строку, сложные значения можно передать переменными процесса. В production используйте APP_ENV=production, укажите APP_URL как внешний HTTPS-адрес и задайте отдельный APP_BASE_PATH при размещении в поддиректории. По умолчанию служебное состояние хранится в var/ рядом с dist/. Для APP_STORAGE_DIR создайте отдельный каталог с правом записи для PHP, вне document root. Каталоги сессий PHP также должны быть приватными.

Локально для проверки без доставки задайте APP_ENV=development и FORM_TEST_MODE=true, оставив TELEGRAM_ENABLED и SMTP_ENABLED выключенными. Тест возвращает test=true и ok=false. В production с выключенными каналами API возвращает 503.

### Telegram

1. Создайте бота через @BotFather, получите токен и сохраните его в серверной настройке TELEGRAM_BOT_TOKEN. [Руководство Telegram](https://core.telegram.org/bots/tutorial#obtain-your-bot-token)
2. Откройте чат с ботом и отправьте /start, либо добавьте бота в группу и отправьте команду, адресованную ему. Для отдельного бота без webhook запросите getUpdates из защищённого окружения, используя токен из переменной. Значение result[].message.chat.id перенесите целиком в TELEGRAM_CHAT_ID, включая знак, если он присутствует. [Метод getUpdates](https://core.telegram.org/bots/api#getupdates)
3. Установите TELEGRAM_ENABLED=true. У сервера должен быть исходящий HTTPS-доступ к api.telegram.org. Для проверки используйте выделенный чат. [Метод sendMessage](https://core.telegram.org/bots/api#sendmessage)

### SMTP

Установите SMTP_ENABLED=true. Укажите SMTP_HOST, SMTP_PORT, SMTP_USERNAME, SMTP_PASSWORD по данным почтового провайдера. Для STARTTLS используйте SMTP_ENCRYPTION=tls (обычно 587), для implicit TLS — ssl (обычно 465), если этот режим указан провайдером. Заполните MAIL_FROM, MAIL_FROM_NAME и MAIL_RECIPIENT. MAIL_FROM должен быть разрешён SMTP-провайдером. Тема задаётся доверенной схемой формы в src/config/forms.php. Используйте тестовый почтовый ящик для проверки.

## GitHub Pages — демо для просмотра вёрстки

Один раз в репозитории выберите **Settings → Pages → Build and deployment → Source → GitHub Actions**. Workflow `.github/workflows/deploy.yml` после push в `main` (или ручного запуска) установит Node.js, PHP и Composer, соберёт `dist/`, отрендерит все маршруты и опубликует только `pages-demo/`. Фактический URL виден во вкладке Actions и Settings → Pages. Для обычного репозитория это `https://<owner>.github.io/<repo>/`.

Для локального просмотра выполните `npm run build`, затем `npm run build:pages` и запустите статический сервер из `pages-demo/`, например `python -m http.server 8080 --directory pages-demo`. По умолчанию статическая сборка рассчитана на корень сайта. Для тестирования поддиректории задайте `PAGES_BASE_PATH=/coffee` (PowerShell: `$env:PAGES_BASE_PATH='/coffee'`; Git Bash: `export PAGES_BASE_PATH=/coffee`) и разместите содержимое `pages-demo/` в соответствующей поддиректории статического сервера. Workflow получает этот префикс автоматически из `configure-pages`, включая пустой префикс для сайта в корне.

`pages-demo/` и `dist/` генерируются и игнорируются Git. Не редактируйте их вручную. Исходники остаются в `src/`. В демо нет PHP API, приватных файлов, Composer-зависимостей и CSRF-токенов. Формы проверяют поля, но не отправляют заявки; ссылки на телефон и мессенджеры остаются рабочими. Production-развёртывание на PHP описано ниже и не изменяется.

## Развёртывание

Соберите дистрибутив и загрузите его целиком, включая скрытый файл .htaccess для Apache. Назначьте dist/ корнем домена или сопоставьте каталог с настроенной поддиректорией. Соседние .env, var/, исходники, инструменты и lock-файлы остаются вне document root. Для production отключите display_errors, задайте post_max_size=32K и file_uploads=Off в настройках PHP сайта. Если выбран TLS-прокси, укажите внешний HTTPS-адрес в APP_URL.

### Apache

Для домена DocumentRoot указывает на dist/. Включите mod_rewrite. Для каталога сборки задайте AllowOverride All либо примените содержимое .htaccess в конфигурации vhost с эквивалентными разрешениями. Apache исполняет index.php и api/send.php, а правила закрывают app/, bootstrap.php, скрытые файлы и маршрутизируют чистые адреса. При размещении в поддиректории сохраните правила в её корне и укажите соответствующий APP_BASE_PATH. Проверьте, что запросы к приватным файлам возвращают 403 или 404. [Директива AllowOverride](https://httpd.apache.org/docs/2.4/mod/core.html#allowoverride)

### Nginx

Фрагмент server для размещения в корне домена. Замените root и сокет FastCGI на фактические значения. Примените HTTPS и стандартную для сервера настройку MIME-типов.

~~~nginx
root /srv/coffee/dist;

location = /app { return 404; }
location ^~ /app/ { return 404; }
location ~ (?:^|/)\. { return 404; }
location ~* \.(?:map|php)(?:/|$) { return 404; }

location ~ ^/(?:css/[\w/-]+\.css|js/[\w/-]+\.js|img/[\w./-]+\.(?:svg|webp|avif|png|jpe?g|gif|ico)|fonts/[\w./-]+\.woff2|favicon\.ico|site\.webmanifest)$ {
    try_files $uri =404;
}

location = /index.php {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root/index.php;
    fastcgi_pass unix:/run/php/php-fpm.sock;
}

location = /api/send.php {
    client_max_body_size 32k;
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root/api/send.php;
    fastcgi_pass unix:/run/php/php-fpm.sock;
}

location / {
    rewrite ^ /index.php last;
}
~~~

Для /coffee разместите содержимое dist/ в подкаталоге coffee под настроенным root. Добавьте /coffee к путям во всех location Coffee и к внутренней цели rewrite. В SCRIPT_FILENAME добавьте /coffee между $document_root и путём PHP-файла. Проверка скрытых файлов и запрет произвольных PHP-файлов действуют для префикса Coffee вместе с остальными правилами. Используйте APP_BASE_PATH=/coffee, переменные окружения или COFFEE_ENV_FILE за пределами общего document root и отдельный APP_STORAGE_DIR там же. Это относится и к размещению в поддиректории на Apache. [Выбор location](https://nginx.org/en/docs/http/ngx_http_core_module.html#location) · [FastCGI](https://nginx.org/en/docs/http/ngx_http_fastcgi_module.html)

После публикации откройте главную и проверьте загрузку CSS/JS. Проверьте ответ 404 для отсутствующего URL, ответ API на неверную форму и закрытие файлов app/config/environment.php, app/vendor/autoload.php и .env. Для фактической проверки доставки включайте каналы по одному, затем вместе.
