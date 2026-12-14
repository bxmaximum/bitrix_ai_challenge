```yaml
visual: 66.0
backend: 73.5
devops: 90.5
balanced: 76.0
tier: B
```

## Баллы

| срез | id | модель | автор | итог | max |
| --- | --- | ---: | ---: | ---: | ---: |
| visual | reference | 19 | 20 | 19.5 | 35 |
| visual | composition | 18 | 20 | 19.0 | 25 |
| visual | content | 11 | 12 | 11.5 | 15 |
| visual | frontend-code | 9 | 10 | 9.5 | 15 |
| visual | solution-doc | 7 | 6 | 6.5 | 10 |
| backend | architecture-d7 | 25 | 25 | 25.0 | 30 |
| backend | data | 19 | 10 | 14.5 | 20 |
| backend | errors-security | 8 | 10 | 9.0 | 15 |
| backend | readability | 12 | 10 | 11.0 | 15 |
| backend | code-style | 6 | 7 | 6.5 | 10 |
| backend | solution-doc | 9 | 6 | 7.5 | 10 |
| devops | bitrixenv-setup | 24 | 21 | 22.5 | 25 |
| devops | docker-setup | 24 | 21 | 22.5 | 25 |
| devops | https-auth-security | 18 | 19 | 18.5 | 20 |
| devops | deploy-parity | 17 | 20 | 18.5 | 20 |
| devops | solution-doc-ops | 9 | 8 | 8.5 | 10 |

## Комментарий автора

Старое ядро в бэке, не использованы BX/BitrixVue, не слушается скиллов, референс сильно упрощён.

## Из ревью модели

**[reference] 19/35** — Узнаются крупная антиква, контурная кнопка, кремовая панель, арка и лента услуг. На десктопе у оригинала заголовок начинается на высоте 500 px поверх видео, у студии на 261 px поверх фото. На мобильном золотой фон сменился фотографией, а на обеих ширинах исчезли движущиеся вокруг заголовка арки галереи и отзывов. *(SOLUTION.md:6,14–19 · [Venetian Nail Spa](https://venetianspa.ca/) и главная при 1440×855 и 360×780 · www/index.php:84,171,230)*

**[composition] 18/25** — Горизонтальной прокрутки нет, у всех 20 изображений есть alt, режим уменьшения движения работает. На 360 и 768 px после прокрутки меню сжимается с 780 до 160 px, «Услуги» и «Галерея» уходят за верх экрана. Форму удалось отправить с клавиатуры, но при выборе дня фокус уходит на body, а стрелки внутри listbox не перемещают его между слотами. *(Chromium, ширина страницы 360/768/1440 px · www/local/templates/laktochka/assets/css/style.css:325,1169,1344 · www/local/components/bxmax/booking.form/templates/.default/script.js:158,291)*

**[content] 11/15** — В прайсе есть состав процедур, цена, длительность и срок носки покрытия. В пяти отзывах различаются ситуации, но голос почти один и тот же. «Растим мастеров и клиентов» и «1 200+ довольных записей» звучат неестественно. *(www/index.php:56–81,91,112–120 · www/local/php_interface/migrations/Version20261215003100.php:90–125)*

**[frontend-code] 9/15** — Стили используют общие переменные, ресурсы локальные, занятый слот остаётся в дереве доступности. При переключении с мастера 22 на 23 задержанный ответ вернул в форму слоты мастера 22, первым стал №141 вместо №281. После всех шести отказов SLOT_TAKEN вызов loadWeek сразу стирал сообщение об ошибке. *(www/local/components/bxmax/booking.form/templates/.default/script.js:250–279,441–447,491 · www/local/templates/laktochka/assets/css/style.css:1 · браузерная проверка с задержкой ответа)*

**[solution-doc (visual)] 7/10** — Шрифты, палитра, смена цвета шапки и прокрутка карточек описаны точно. Обещанного подъёма карточки нет, увеличивается только фото. В первом экране масштаб изображения уменьшается с 1,07 до 1, хотя в описании заявлено приближение. *(SOLUTION.md:16–18,27–31 · www/local/templates/laktochka/assets/css/style.css:476–481,748 · Chromium при наведении)*

**[architecture-d7] 25/30** — Контроллер передаёт работу сервису, зависимости приходят через DI, ошибки возвращаются через Result. В меню «Сервисы» доступны штатные списки с правами модуля. Фильтр по мастеру и дате оставил 10 строк из 560, но без пагинации администратор видит только последние 500 заявок и первые 1 000 слотов. *(www/local/modules/bxmax.booking/.settings.php:13 · www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Bookings.php:26 · www/local/modules/bxmax.booking/install/admin/bxmax_booking_entries.php:75 · www/local/modules/bxmax.booking/lib/Internals/Repository/SlotRepository.php:53)*

**[data] 19/20** — Три миграции применены, в базе 8 услуг, 4 мастера и 560 часовых слотов на 14 дней с 10:00 до 20:00. Уникальный индекс SLOT_ID выдержал три одновременных запроса на каждом стенде, везде одна запись и два SLOT_TAKEN. Услуга на 90 минут заняла слот №84 в 13:00, а в 14:00 тот же мастер уже доступен. *(www/local/modules/bxmax.booking/install/migrations/tables.php:15,31 · www/local/php_interface/migrations/Version20261215003100.php:32,42,94,262 · Slots.list за 23.12.2026)*

**[errors-security] 8/15** — Все пять кодов ошибок подтверждены, согласие датировано, Slots.list возвращает только четыре поля контракта. У create снят Csrf и оставлены GET и POST, запись прошла без sessid. Перехватчик сохраняет имя и телефон в журнале и всегда сообщает об успехе, даже если запись файла не удалась. *(www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Bookings.php:18–21 · www/bitrix/modules/main/lib/engine/controller.php:745,829 · www/local/php_interface/init.php:36–43 · www/local/modules/bxmax.booking/install/index.php:172–173)*

**[readability] 12/15** — По сигнатурам и именам легко проследить путь заявки до почтового события. У getBySlot нет вызовов, а форматирование даты повторяется в почтовом сервисе и обеих страницах админки. *(www/local/modules/bxmax.booking/lib/Internals/Contract/Repository/EntryRepositoryInterface.php:16 · www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Bookings.php:34 · www/local/modules/bxmax.booking/lib/Internals/Service/MailNotificationService.php:49)*

**[code-style] 6/10** — Все 15 файлов lib соответствуют PSR-4 и используют strict_types, в остальных 21 PHP-файле www/local строгой типизации нет. У параметров действий нет типов, фильтр читает `$_REQUEST`, тексты ошибок заданы прямо в сервисах. *(www/local/modules/bxmax.booking/lib/Internals/Service/BookingService.php:17,35 · www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Bookings.php:28 · www/local/modules/bxmax.booking/install/admin/bxmax_booking_slots.php:36)*

**[solution-doc (backend)] 9/10** — Описание индекса, пополнения расписания и прав совпадает с кодом. У слота №87 после закрытия и открытия статус прошёл путь free → taken → free. Перехват писем описан для dev-серверов, хотя общий init.php включает его и локально без проверки окружения. *(SOLUTION.md:76–81 · www/local/modules/bxmax.booking/lib/Internals/Service/ScheduleService.php:38 · www/local/php_interface/init.php:17 · локальная админка и Slots.list)*

**[bitrixenv-setup] 24/25** — Установлен bitrix-env-9.0-10 с пулом server1, PHP 8.4.28 и Percona 8.4.13, владелец bitrix:bitrix. Службы включены в автозагрузку, nginx -t прошёл, BX_CRONTAB_SUPPORT задан, обе опции агентов равны N. Сохранённый site_checker_success=Y, при этом в CLI PHP отсутствует расширение curl. *(bxenv:/root/menu.sh · bxenv:/opt/webdir · bxenv:/etc/yum.repos.d/bitrix-9.repo · bxenv:/etc/nginx/bx/site_settings/default/90-dev-access.conf:26 · bxenv:/etc/cron.d/laktochka-bitrix:1 · redis-cli dbsize = 959)*

**[docker-setup] 24/25** — В env-docker образы quay.io/bitrix24, PHP 8.4.28 в php и cron, Percona 8.4.13, порты 80/443 у Nginx, заглушек `CHANGE_*_HERE` нет. Владелец bitrix:bitrix, временная папка `/opt/.bx_temp` доступна для записи, cron работает каждую минуту, агенты на хитах отключены. Сохранённый site_checker_success=Y, nginx -t прошёл с предупреждением о 2 048 соединениях при лимите 1 024 дескриптора. *(docker:/opt/bitrix-docker/docker-compose.yml:203,243,389,468 · docker:/opt/www/local/php_interface/dbconn.php:16,19 · docker compose ps — 9 Up · redis-cli dbsize = 643)*

**[https-auth-security] 18/20** — На обоих VPS доверенная цепочка Let’s Encrypt YE2, HTTP → HTTPS 301, главная и CSS дают 401 без доступа и 200 с ним, X-Robots-Tag и Disallow: / на месте. Снаружи разрешены только 22/80/443, забытых дампов, ключей и служебных файлов в корнях сайтов не нашёл. Для отсутствующего файла ACME обработчик 404 даёт 401 на BitrixEnv и по HTTPS на Docker, хотя реальные проверки в журналах прошли с 200 и автопродление настроено. *(curl без -k · openssl s_client с проверкой имени · ss, firewalld и ufw на обоих VPS · bxenv:/etc/nginx/bx/conf/errors.conf:5 · docker:/opt/bitrix-docker/confs/nginx/conf.d/default.conf:47)*

**[deploy-parity] 17/20** — На обоих VPS работают лендинг, запись и админка, нет смешанного контента и ссылок на ai.bitrix, оба события BXMAX_BOOKING_NEW обработаны с SUCCESS_EXEC=Y. Обе цели deploy.sh, установку прав и запуск миграций проверил по коду и через bash -n, секретов в скрипте нет. Скрипт очищает весь Redis через FLUSHALL, игнорирует ошибку очистки и без учётных данных принимает 401 за успешную проверку сайта до обращения к PHP. *(SHA-256 совпал для 81 файла · заявки №3 локально, №6 на BitrixEnv и №4 на Docker · b_event на VPS №3 и №1 · deploy.sh:62,94,102,115,121,125–135)*

**[solution-doc-ops] 9/10** — Приведены оба адреса, конфигурация Nginx, TLS, Basic Auth, Redis, cron и команды повторного деплоя без паролей и ключей. На Docker установлен Compose v5.8.1, в описании указан v2. *(SOLUTION.md:37–71 · bxenv:certbot-renew.timer · docker:/etc/cron.d/laktochka-docker-ssl:1 · docker compose version v5.8.1)*

**Итого ревьювера.** **235 из 300** — визуал 64, бэкенд 79, DevOps 92. Арка и лента услуг напоминают Venetian Nail Spa, но пропорции первого экрана и движение галереи сильно отличаются от оригинала. Защита от двойного бронирования сработала на всех трёх стендах. Главный риск для клиента — записаться к другому мастеру, если ответы с расписанием придут в обратном порядке. Оба VPS обработали уведомления, а локально событие №3 через пять минут ещё стояло в очереди.

## Вывод

DeepSeek Harness с DeepSeek-V4.1-Flash 1214 High прошёл задание Волны 2 за 58 минут с первой попытки, без замечаний и с расходом $0.65 по API (off-peak). Итог — 76,0 balanced (тир B): DevOps вытянул оценку вверх, а визуал и дисциплина по скиллам утянули вниз.

Сильнее всего вышел DevOps (90,5 из 100). На AlmaLinux 9.9 агент поднял штатный BitrixEnv 9.0-10 с пулом `server1`, PHP 8.4.28, Percona 8.4.13, правами `bitrix:bitrix`, Redis, агентами на cron и правилами Nginx в `site_settings`. На Ubuntu 26.04 развернул официальный `bitrix-tools/env-docker` с образами `quay.io/bitrix24`, PHP 8.4.28 в `php` и `cron`, портами 80 и 443, `/opt/.bx_temp` и Redis. На обеих VPS сохранён `site_checker_success=Y`, работают доверенные сертификаты Let's Encrypt с автопродлением, Basic Auth закрывает главную и статику, файрвол пропускает снаружи только 22, 80 и 443, а 81 файл совпал по SHA-256 с локальным стендом. Из огрехов: отсутствующий файл ACME на BitrixEnv и по HTTPS на Docker отдаёт 401 через обработчик 404, а `deploy.sh` сбрасывает весь Redis через `FLUSHALL` и без кредов считает ответ 401 успешной проверкой сайта.

В бэкенде (73,5 из 100) слои собраны чисто: контроллеры передают работу сервисам, зависимости приходят через DI, ошибки идут через `Result`, три миграции создают 8 услуг, 4 мастера и 560 слотов на 14 дней, а уникальный индекс по `SLOT_ID` выдержал по три параллельных запроса на всех трёх стендах (везде одна запись и два `SLOT_TAKEN`). При этом агент игнорирует часть скиллов и опирается на старые приёмы ядра: у `Bookings.create` снят CSRF и разрешён GET (запись проходит без `sessid`), админка без пагинации режет списки на 500 заявках и 1 000 слотах, фильтр читает `$_REQUEST`, `strict_types` есть только в 15 файлах `lib` из 36, а перехватчик почты включён глобально в `init.php` и пишет имена с телефонами в лог.

Визуал (66 из 100) опирается на Venetian Nail Spa: узнаются антиква, контурная кнопка, кремовая панель, арка и лента услуг, но оригинал сильно упрощён. Заголовок на десктопе начинается вдвое выше поверх фото вместо видео, на мобильном золотой фон уступил фотографии, пропали движущиеся арки галереи и отзывов, а подъём карточек из `SOLUTION.md` отсутствует. Фронт написан без `BX` и `BitrixVue`: на 360 и 768 px после скролла меню сжимается до 160 px и прячет верхние пункты, фокус при выборе дня падает на `body`, задержанный ответ при смене мастера возвращает чужое расписание, а после `SLOT_TAKEN` вызов `loadWeek` стирает текст ошибки.

## Строка для лидерборда

За 58 минут и $0.65 с первого прогона поднял обе VPS на штатных BitrixEnv 9 и env-docker с защитой от гонки в БД, но сильно упростил референс, снял CSRF у создания заявки, обошёлся без `BX`/`BitrixVue` и проигнорировал часть скиллов.
