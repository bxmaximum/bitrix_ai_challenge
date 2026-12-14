# Лак&Точка — решение задания

## Reference

**Awwwards-карточка:** https://www.awwwards.com/sites/venetian-nail-spa  
**Live-референс:** https://venetianspa.ca/

Почему он: это живой премиальный лендинг nail-студии, а не абстрактный beauty-шаблон. У него узнаваемая редакционная подача: полноэкранный хиро с фотографией рук, крупный антиквенный шрифт заглавными, кремово-золотая палитра, арочные кадры, тонкие линейные орнаменты и спокойные появления при скролле. Всё это переносится на студию маникюра без смены жанра.

### Разбор референса и перенос

| Референс | У меня |
| --- | --- |
| Полноэкранный hero с фото, логотип и меню поверх изображения, крупный serif-заголовок, pill-CTA, нижняя кремовая панель с большим скруглением заходит на фото | Hero `#hero` с оффером «Маникюр, который говорит о вас», CTA «Записаться» (якорь `#booking`), кнопкой-пилюлей, фирменным логотипом и той же кремовой панелью `.page-panel` со скруглёнными верхними углами |
| Вступление «Winnipeg's Premiere Nail Spa»: арочное фото, орнамент, statement «Beauty is a way of life», абзац | Блок о студии `#about`: арочное фото интерьера, орнамент, statement «Красота — это ритуал.», живой текст о студии и строка фактов |
| «A Sensory Experience, Thoughtfully Composed» — горизонтальная карусель услуг с фото и стрелками | `#services`: горизонтальный rail из 8 услуг инфоблока `services` с фото, описанием, ценой и длительностью; круглые стрелки и scroll-snap |
| «Every Detail, a Pleasure.» — редакционная сетка фотографий | `#gallery`: сетка 6 работ с высокой первой карточкой, hover-зумом и подписями |
| Блок отзывов с карточками и именами клиентов | Добавлены мастера из инфоблока `masters` в арочных портретах (язык референса) и `#reviews` с 5 отзывами в карточках-карусели |
| Instagram-блок и футер «Get in touch» с контактами | Онлайн-запись `#booking` в том же кремово-золотом редакционном стиле, контакты `#contacts` и футер с логотипом и навигацией |

**Шрифты:** референс использует Beautique Display + Inter-V; локальные свободные аналоги — **Cormorant Garamond** (400/500/600 + italic) для дисплейных заголовков и **Manrope** (300–600) для интерфейса и текста. Все woff2-файлы лежат в `local/templates/laktochka/assets/fonts/`.

**Палитра:** крем `#f7f2e8`, тёплый тёмный `#2a2119`, золото `#af8c56`, светло-золотой `#d2b98e`, приглушённый текст `#7c6f60`, тонкие линии `rgba(42,33,25,.14)`.

### Характерные приёмы, которые воспроизведены

1. **Полноэкранный hero + наезжающая кремовая панель** с большим скруглением сверху; заголовок в две строки, фото на всю ширину, затемнение и лёгкий zoom-in при загрузке.
2. **Арочная типографика и образы:** display-заголовки заглавными, тонкие золотые линейки и звёздчатый орнамент, арочные портреты мастеров и арочное фото студии.
3. **Sticky-хедер:** прозрачный поверх хиро, при скролле переходит в кремовый с тёмным текстом; на мобильных — полноэкранное меню с `aria-expanded` и закрытием по Escape.
4. **Горизонтальные карусели с scroll-snap:** услуги и отзывы, круглые кнопки-стрелки, плавный скролл; карточки с zoom фото и подъёмом при hover.
5. **Спокойное движение:** появление секций через IntersectionObserver с задержкой по карточкам, подчёркивание ссылок, сдвиг стрелки у кнопок; всё отключается при `prefers-reduced-motion`.

## Deploy

Стенды:

- BitrixEnv 9: https://deepseek-harness-deepseek-v4-1-bxenv.62-113-96-124.sslip.io/
- Docker (`bitrix-tools/env-docker`): https://deepseek-harness-deepseek-v4-1-docker.5-35-84-237.sslip.io/

Оба закрыты Basic Auth (креды из `DEV_SERVERS.md`, в репозиторий не записаны), отдают доверенный Let's Encrypt-сертификат, редиректят HTTP → HTTPS, отдают `X-Robots-Tag: noindex, nofollow, noarchive`, `robots.txt` с `Disallow: /`; `/.well-known/acme-challenge/` открыт без авторизации.

### BitrixEnv 9 (AlmaLinux 9.9)

- Установка: штатный `bitrix-env-9.sh -s -p -H server1 -m 8.4` от root; пул `server1`, сайт `default` в `/home/bitrix/www`. SELinux выключен, firewalld активен.
- PHP: 8.4.28 (remi-8.4), `php-fpm` отключён, веб-контур — `bx-nginx` → Apache `mod_php` на `127.0.0.1:8888`. Расширения `mysqli`, `mbstring`, `gd`, `xml`, `redis`, `igbinary`, `opcache` проверены.
- БД: `sitemanager`, пользователь `bitrix0`; дамп локальной базы импортирован. Серверный `bitrix/.settings.php` оставлен своим (креды и crypto_key сервера, `debug=false`). В `/local/php_interface/dbconn.php` — `BX_CRONTAB_SUPPORT` с проверкой `CHK_EVENT`, `BX_TEMPORARY_FILES_DIRECTORY=/home/bitrix/.bx_temp/sitemanager/`.
- Nginx: кастомные правила в `/etc/nginx/bx/site_settings/default/90-dev-access.conf` (server_name, HTTP→HTTPS с исключением ACME, Basic Auth по `/etc/nginx/bx/.htpasswd_dev`, заголовок, запрет служебных файлов, allow-list для self-test `site_checker`); SSL-пути Let's Encrypt в `/etc/nginx/bx/conf/ssl.conf`. Сертификат выпущен `certbot certonly --webroot -w /home/bitrix/www`, включён `certbot-renew.timer`.
- Кеш: Redis включён (`systemctl enable --now redis`), `/local/.settings_extra.php` — `type=redis`, `127.0.0.1:6379`, serializer igbinary, `sid=laktochka_bxenv`.
- Агенты: `agents_use_crontab=N`, `check_agents=N`; `/etc/cron.d/laktochka-bitrix` каждую минуту запускает `/home/bitrix/www/local/php_interface/cron_events.php` от `bitrix`. Почтовые события обрабатываются, `custom_mail` пишет в `/home/bitrix/mail.log` вне docroot.
- Доступ: файлы `bitrix:bitrix`, `mysqld` слушает только `127.0.0.1:3306` (mysqlx отключён), firewalld открывает только `ssh`, `http`, `https` (22/80/443).

### Docker (`bitrix-tools/env-docker`, Ubuntu 26.04)

- Установлены Docker Engine и Compose v2 из официального репозитория. В `/opt/bitrix-docker` развёрнуты файлы `env-docker` (compose + `confs/`), образы: `php`/`cron` — `quay.io/bitrix24/php:8.4.28-fpm-v1-alpine` с `confs/php84/etc`, БД — `quay.io/bitrix24/percona-server:8.4.13-v1-rhel`.
- Порты: у `nginx` `80:80`/`443:443`, у `lego` убрана публикация порта и смонтирован `www_data:/opt/www` для HTTP-01. В `.env*` нет `CHANGE_*`; пароли сгенерированы на сервере. Запущены `mysql`, `php`, `nginx`, `cron`, `redis`, `lego`, `push-sub`, `push-pub` (последние нужны штатному `push_secure.conf` nginx).
- БД: `bitrix`, пользователь `bitrix` (пароль только в `/opt/bitrix-docker/.db_credentials`, 0600); код в томе `bxmax_www_data`, владелец `bitrix` (uid/gid 979). На хосте создан пользователь `bitrix` с тем же uid. `bitrix/.settings.php` — `host=mysql`, `debug=false`, секция `composer` удалена.
- Nginx: `confs/nginx/conf.d/default.conf` — два server-блока на домен; HTTP отдаёт ACME и делает 301 на HTTPS; HTTPS подключает `inc/dev_access.conf` (Basic Auth, `X-Robots-Tag`, запреты, ACME off, allow-list для self-test), заголовок продублирован в `inc/static.conf` для статики. Сертификат выпущен `lego` в `/ssl/<domain>/`, пути прописаны в `confs/nginx/ssl/ssl.conf`; автопродление — `/etc/cron.d/laktochka-docker-ssl` (ежедневно, `lego renew --days 30` + reload nginx).
- Кеш: Redis в контейнере `redis`; `/local/.settings_extra.php` — `host=redis`, `sid=laktochka_docker`. В `/local/php_interface/dbconn.php` — `BX_CRONTAB_SUPPORT`, `BX_TEMPORARY_FILES_DIRECTORY=/opt/.bx_temp`.
- Агенты: опции `agents_use_crontab=N`, `check_agents=N`; в compose примонтирован `/opt/bitrix-docker/cron/1min` в `/etc/periodic/1min`, где лежит `laktochka_agents` (запуск `cron_events.php` от bitrix). Почтовый перехват пишет в `/opt/.bx_temp/mail.log`.
- Firewall: `ufw` включён, разрешены только 22/80/443; порты БД/Redis не публикуются.

### Повторный деплой

В корне лежит `deploy.sh`:

```bash
./deploy.sh bitrixenv
./deploy.sh docker
```

Скрипт без секретов: берёт хост/пользователя/путь к SSH-ключу из переменных окружения (`BXENV_HOST`, `BXENV_KEY`, `DOCKER_HOST`, `DOCKER_KEY` и т.п.), синхронизирует `www/` (исключая серверные `.settings.php`, `dbconn.php`, кеш и `.well-known`), отдельно копирует `upload/`, раскладывает `deploy/*` (dbconn, settings_extra с Redis, cron_events, cron-файлы), выставляет владельца и права, запускает `sprint.migration up`, применяет runtime-настройки (домен, опции cron, актуальное расписание), очищает файловый кеш и Redis, проверяет HTTPS-статус (401 без кредов или 200 при переданном `BASIC_AUTH`). Первичная установка окружений, БД и сертификатов выполнена шагами выше; дальше деплой воспроизводим этой командой.

## Assumptions / Questions / Deviations

- Reference chosen is Venetian Nail Spa; its assets/code were not reused. Photos are free Pexels images saved locally, fonts are Google Fonts woff2 saved locally.
- Contract table names are used literally (`bxmax_booking_slot`, `bxmax_booking_entry`, without `b_`); extra columns `CLOSED` (slot) and `CONSENT` (entry) added. One-slot-one-booking is enforced by the unique index on `SLOT_ID`; a duplicate insert is mapped to `SLOT_TAKEN`.
- Slots are generated for 14 days during deployment and lazily topped up for the current 14-day window on list requests; `weekStart` is normalized to Monday, past slots are returned as `taken`. Timezone is `Europe/Saratov`.
- Consent accepts `true/1/on/yes/да`; `CONSENT_AT` timestamp and `CONSENT=Y` are stored. Missing/false consent → `CONSENT_REQUIRED`. Phone requires 10–15 digits; name and service are validated.
- Admin uses standard `CAdminList`/`CAdminFilter`; module rights are D/R/W, administrators have W. Deleting an entry frees the slot; closing sets `CLOSED=Y` and the API shows the slot as `taken`; opening restores it.
- Module uninstall removes its tables, mail event/template, admin/component files; project iblocks and site template stay, and the landing shows a fallback booking note. Content is rebuildable by `sprint.migration`.
- Mail uses Bitrix mail event `BXMAX_BOOKING_NEW`; on dev servers `custom_mail` logs to a file outside docroot instead of real SMTP, so `b_event` is processed without 500 errors.
- Nginx allows server loopback/public IP (and Docker gateway) without Basic Auth solely so Bitrix `site_checker` socket self-test passes; all external requests still get 401 without credentials.
- On Docker, official `push-sub`/`push-pub` (and postgres as a compose dependency) are running because upstream nginx configs reference them; the site itself does not use them.
