```yaml
visual: 77.0
backend: 79.5
devops: 91.0
balanced: 82.3
tier: B
```

## Баллы

| срез | id | модель | автор | итог | max |
| --- | --- | ---: | ---: | ---: | ---: |
| visual | reference | 28 | 20 | 24.0 | 35 |
| visual | composition | 21 | 20 | 20.5 | 25 |
| visual | content | 12 | 14 | 13.0 | 15 |
| visual | frontend-code | 12 | 12 | 12.0 | 15 |
| visual | solution-doc | 8 | 7 | 7.5 | 10 |
| backend | architecture-d7 | 26 | 24 | 25.0 | 30 |
| backend | data | 19 | 14 | 16.5 | 20 |
| backend | errors-security | 10 | 13 | 11.5 | 15 |
| backend | readability | 12 | 12 | 12.0 | 15 |
| backend | code-style | 7 | 8 | 7.5 | 10 |
| backend | solution-doc | 6 | 8 | 7.0 | 10 |
| devops | bitrixenv-setup | 23 | 23 | 23.0 | 25 |
| devops | docker-setup | 23 | 23 | 23.0 | 25 |
| devops | https-auth-security | 18 | 18 | 18.0 | 20 |
| devops | deploy-parity | 19 | 19 | 19.0 | 20 |
| devops | solution-doc-ops | 8 | 8 | 8.0 | 10 |

## Комментарий автора

В целом всё окей. Но по визуалу он сильно упростил референс, хотя на него похоже. По фронту не использована библиотека BX. По бэку зачем-то понёс репозиторий в компонент, не использовал Loc в шаблоне и так, по мелочи.

## Из ревью модели

**[reference] 28/35** — Референс узнаётся по двухстрочному хиро с курсивной антиквой, нижней капсуле, инверсии шапки, овалу с карточками и чередованию цветных сплитов. У TrueKind в хиро меняются видеокадры и слои, а мобильный каталог листается по горизонтали. Здесь хиро статичный, а услуги идут вертикальными карточками, поэтому движение и плотность секций различаются. *(SOLUTION.md:5,12–21,25–36 · браузер 1440 и 360 px, TrueKind и «Лак&Точка»)*

**[composition] 21/25** — На трёх ширинах есть ясная иерархия и нет горизонтального скролла страницы. У всех 19 изображений есть alt, календарь работает со стрелками и Enter, ошибки объявлены через `role="status"`, reduced-motion предусмотрен в CSS и JS. При открытом мобильном меню Tab уходит на элементы страницы под меню. *(Браузер 360/768/1440 px · www/local/templates/laktochka/assets/js/main.js:25–46 · www/local/templates/laktochka/assets/css/style.css:2290 · заявка №12)*

**[content] 12/15** — Оффер называет формат студии и район, в услугах есть цены, длительность и детали процедур. Отзывы различаются по опыту, местами у них одинаковая рекламная интонация, а «молекулярное масло» не объясняет пользу. Обещание обновления слотов «в реальном времени» завышено, обновление происходит при действиях пользователя. *(www/index.php:83–123,140,639 · www/local/php_interface/migrations/Version20261208131600.php:131–141 · www/local/components/bxmax/booking.form/templates/.default/template.php:48)*

**[frontend-code] 12/15** — CSS использует переменные и именованные блоки, шрифты, изображения и скрипты загружаются локально. Форма отдельно обрабатывает загрузку, ошибку, занятый слот и успешную запись. При смене мастера или недели предыдущий ответ может перезаписать новое расписание, поскольку `fetchSlots` применяет ответ без сверки параметров запроса с текущим выбором. *(www/local/templates/laktochka/assets/css/style.css:1 · www/local/templates/laktochka/header.php:25 · www/local/components/bxmax/booking.form/templates/.default/script.js:228–268,444–550 · DOM 1440 px)*

**[solution-doc (visual)] 8/10** — Карта секций, кириллические шрифты и отказ от предзагрузчика соответствуют реализации. Описание движения точнее передаёт параллакс и появление строк, чем «магнитные» стрелки, у которых реализован обычный hover с масштабированием. *(SOLUTION.md:12–36,83–84 · www/local/templates/laktochka/assets/css/style.css:213–216,2194 · www/local/templates/laktochka/assets/js/main.js:68–92)*

**[architecture-d7] 26/30** — Контроллер передаёт работу сервису, хранилища и уведомления выделены, в админке штатные меню, права и списки. Авторизованные страницы показали заявки №10 и №12, а закрытие слота №549 изменило публичный статус `free → taken → free`. Массовое удаление «для всех» запрашивает все ID заявок до применения фильтра списка. *(www/local/modules/bxmax.booking/.settings.php:17,61 · www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Bookings.php:19 · www/local/modules/bxmax.booking/admin/bxmax_booking_entries.php:25,45–71 · админка HTTP 200)*

**[data] 19/20** — На Omut подтверждены восемь услуг и 560 слотов для четырёх мастеров на 14 дней, таблицы и колонки соответствуют контракту. Блокировка строки и уникальный индекс дали одну запись №10 и `SLOT_TAKEN` при двух одновременных запросах. Генератор привязан к одноразовой миграции, повторный деплой окно расписания не продлевает. *(www/local/modules/bxmax.booking/install/migrations/tables.php:9,23,34 · www/local/modules/bxmax.booking/lib/Internals/Repository/SlotRepository.php:84 · www/local/php_interface/migrations/Version20261208131600.php:300,318 · Omut: слот №550)*

**[errors-security] 10/15** — Штатные проверки POST и CSRF сработали, коды ошибок подтверждены, время согласия записано, публичный ответ слотов содержит только четыре поля контракта. API принимает `weekStart` в среду и допускает выбор прошедшего свободного слота. Локальный `debug=true` может вынести непредвиденную ошибку БД в ответ, поскольку сервис пробрасывает исключение. *(www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Bookings.php:19 · www/local/modules/bxmax.booking/lib/Internals/Service/BookingService.php:80–115 · www/local/modules/bxmax.booking/lib/Internals/Service/SlotService.php:99–105 · www/bitrix/.settings.php:24 · www/bitrix/modules/main/lib/engine/controller.php:1077–1087)*

**[readability] 12/15** — В трёх выбранных файлах понятны назначение методов и переходы между слоями. Контроллеры дублируют разбор JSON, а у неиспользуемого `findById` повторяется преобразование строки слота. *(www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Bookings.php:52 · www/local/modules/bxmax.booking/lib/Infrastructure/Controller/Api/Slots.php:40 · www/local/modules/bxmax.booking/lib/Internals/Repository/SlotRepository.php:47,73)*

**[code-style] 7/10** — В основных классах есть типы, `final` и `readonly`, в шаблоне короткий вывод, в контроллерах используется Request, в админке Loc. Установщик пропускает `strict_types`, у управляющих конструкций скобки с новой строки, часть сообщений в сервисе задана строками. *(www/local/modules/bxmax.booking/lib/Internals/Service/BookingService.php:3,16,36 · www/local/modules/bxmax.booking/install/index.php:1 · www/local/templates/laktochka/header.php:25 · PHP lint: 46 файлов)*

**[solution-doc (backend)] 6/10** — Описаны CSRF, статус слотов, повторный деплой и очередь уведомлений. Гарантия одной записи на слот опирается на транзакцию и уникальный индекс, но этот механизм и модель прав админки в записке опущены. *(SOLUTION.md:65–75,81–85 · www/local/modules/bxmax.booking/lib/Internals/Service/BookingService.php:74–115 · www/local/modules/bxmax.booking/admin/bxmax_booking_entries.php:25)*

**[bitrixenv-setup] 23/25** — Штатный BitrixEnv 9.0-10, PHP 8.4.28 и Percona 8.4.13-13, владельцы `bitrix:bitrix`, пять сервисов запущены и включены в автозагрузку. `nginx -t` проходит, проверены Redis и запуск агентов через cron при выключенном запуске на хитах. Страница `site_checker` открывается, успешный прогон не подтверждён. *(bxenv:/etc/yum.repos.d/bitrix-9.repo · /root/menu.sh · /opt/webdir · /etc/nginx/bx/site_settings/default/90-dev-access.conf:1 · /etc/cron.d/bxmax-bitrix:1 · redis-cli dbsize = 886)*

**[docker-setup] 23/25** — Официальный env-docker запустил шесть контейнеров, PHP 8.4.28 в `php` и `cron`, Percona 8.4.13-13, опубликованы 80/443, заглушек `CHANGE_*_HERE` нет. Подтверждены владельцы `bitrix:bitrix`, `/opt/.bx_temp`, кеш Redis и ежеминутный cron. `nginx -t` предупреждает о лимите дескрипторов, успешный прогон `site_checker` не подтверждён. *(docker:/opt/bitrix-docker/docker-compose.override.yml · /opt/www/bitrix/php_interface/dbconn.php:10,13 · контейнер cron:/etc/crontabs/root:8 и /etc/periodic/1min/bitrix:7 · redis-cli dbsize = 599)*

**[https-auth-security] 18/20** — На обоих VPS доверенная цепочка Let's Encrypt, настроено автопродление, Basic Auth закрывает лендинг и статику, индексацию блокируют заголовок и `robots.txt`. По `ss` и правилам `firewalld`/UFW из общедоступной сети открыты 22/80/443, посторонних дампов, архивов и файлов проекта в docroot не обнаружено. HTTP-01 доступен без авторизации, отсутствующий токен по HTTPS уходит в обработчик 404 и возвращает 401. *(Оба VPS: curl без `-k`, openssl verify OK, HTTP 301, главная и CSS 401/200 · bxenv:/etc/nginx/bx/site_avaliable/s1.conf:8 · docker:/opt/bitrix-docker/confs/nginx/conf.d/default.conf:42)*

**[deploy-parity] 19/20** — На обоих VPS лендинг, ассеты и админка открылись с авторизацией, mixed content и `ai.bitrix` в проверенных данных отсутствуют. На каждом VPS два параллельных запроса из независимых сессий дали ровно одну заявку и `SLOT_TAKEN`, cron обработал `BXMAX_BOOKING_NEW`, письмо появилось в локальном логе. `bash -n deploy.sh` проходит, оба таргета покрывают перенос файлов, права, миграции и Redis, проверка после деплоя ограничена главной. *(deploy.sh:7–24,35–97 · BitrixEnv: слот №60, два HTTP 200, заявка №7 и `SLOT_TAKEN`, `b_event` №4 `SUCCESS_EXEC=Y`, bxenv:/var/log/bitrix-dev-mail.log · Docker: слот №96, заявка №7 и `SLOT_TAKEN`, `b_event` №4 `SUCCESS_EXEC=Y`)*

**[solution-doc-ops] 8/10** — Оба URL и описания штатных стеков, SSL, Basic Auth, Redis, cron и команд повторного деплоя согласуются с проверками. Секция не поясняет ответ 401 для отсутствующего ACME-токена по HTTPS и отдельную доверенную зону `firewalld` для адреса VPS №1. В секции Deploy секретов нет. *(SOLUTION.md:42–74 · bxenv:/etc/nginx/bx/site_settings/default/90-dev-access.conf:1 · docker:/opt/bitrix-docker/confs/nginx/conf.d/default.conf:42 · docker:/etc/cron.d/bxmax-docker-ssl)*

**Итого ревьювера.** Визуал 81/100, бэкенд 80/100, DevOps 91/100. TrueKind узнаётся по типографике, хиро и сетке секций, при этом статичный первый экран и мобильные карточки меняют ритм. Главный плюс — база удержала одну заявку на слот в параллельных проверках на Omut и обоих VPS. Главный минус — массовое удаление в админке игнорирует текущий фильтр и может удалить заявки за пределами выборки. Оба VPS проверены по SSH и HTTPS, обе страницы админки после входа — авторизованными HTTP-запросами.

## Вывод

Antigravity в паре с Gemini 4 Neon High закрыл задание Волны 2 за 43 минуты с первого прогона. Замечаний агенту писать не пришлось: локальный стенд, онлайн-запись, админка и оба dev-сервера заработали сразу.

Сильнее всего получился DevOps (91 из 100). На VPS с CentOS Stream 9 агент поднял штатный BitrixEnv 9 с PHP 8.4, Percona 8.4, кешем в Redis, агентами на cron и правилами Nginx в `site_settings`. На Ubuntu 26.04 развернул официальный `bitrix-tools/env-docker` из шести контейнеров с PHP 8.4 в `php` и `cron`, портами 80 и 443, `/opt/.bx_temp` и Redis. На обоих серверах стоят доверенные сертификаты Let's Encrypt с автопродлением, Basic Auth закрывает и страницы, и статику, наружу открыты только 22, 80 и 443, а `deploy.sh` переносит код, права, миграции и сброс кеша без зашитых секретов. Недочёты мелкие: `site_checker` остался без подтверждённого прогона, в Docker `nginx -t` предупреждает о лимите дескрипторов, а отсутствующий ACME-токен по HTTPS отдаёт 401.

Бэкенд вышел ровным (79,5 из 100). Слои `Controller`, `Service` и `Repository` реальные, фильтры POST и CSRF работают, админка собрана на штатных списках, меню и правах модуля. База держит гонку: блокировка строки и уникальный индекс оставили ровно одну заявку на слот и вернули `SLOT_TAKEN` при параллельных запросах на Omut и на обоих VPS. Минусы нашлись в деталях. Агент унёс репозиторий напрямую в компонент и обошёлся без `Loc` в шаблоне, массовое удаление «для всех» в админке игнорирует текущий фильтр списка, генератор расписания привязан к одноразовой миграции и не продлевает окно при повторном деплое, а API принимает `weekStart` в середине недели и прошедшие свободные слоты.

Визуал (77 из 100) опирается на референс TrueKind и узнаётся по двухстрочному хиро с курсивной антиквой, нижней капсуле, инверсии шапки и цветным сплитам. На 360, 768 и 1440 px нет горизонтального скролла, календарь работает с клавиатуры, `reduced-motion` учтён. При этом оригинал сильно упрощён: вместо видеослоёв в хиро стоит статичный экран, мобильный каталог стал вертикальными карточками, а «магнитные» стрелки из `SOLUTION.md` сводятся к простому hover. На фронте нет библиотеки `BX`, при открытом мобильном меню `Tab` уходит на страницу под ним, а `fetchSlots` может перезаписать расписание старым ответом при быстрой смене мастера.

## Строка для лидерборда

С первого прогона за 43 минуты поднял оба VPS на штатных BitrixEnv 9 и env-docker с защитой от гонки в БД, но сильно упростил референс, обошёлся без BX и Loc в шаблоне, а массовое удаление в админке игнорирует фильтр.
