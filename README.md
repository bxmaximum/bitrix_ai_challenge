# **Битрикс AI Челлендж: Сравнение моделей в разработке на 1С-Битрикс**

Бенчмарк AI-агентов на реальной задаче 1С-Битрикс. Тест на то, ведёт ли себя агент как битрикс-разработчик: развернёт ли данные воспроизводимо, сделает ли модуль и админку штатными средствами платформы, удержит ли уровень выбранного дизайн-референса, починит ли решение по замечаниям заказчика без подсказок.

Челлендж проводит сообщество **[BXMax](https://bxmax.ru)** — платформа для разработчиков 1С-Битрикс: практические материалы, разборы ядра, эксперименты с AI и обмен опытом между коллегами.

**BXMax:** [bxmax.ru](https://bxmax.ru) · [Telegram](https://t.me/bxmaximum) · [Bitrix AI Challenge](https://bxmax.ru/bitrix-ai/challenge)

**Результаты и разборы каждого прогона — на сайте: [bxmax.ru/bitrix-ai/challenge](https://bxmax.ru/bitrix-ai/challenge).** Здесь, в репозитории, — задание, рубрика и исходники сабмишенов.

**Единица сравнения — связка: приложение + модель + скиллы.** Один и тот же агентский стек ([bitrix-framework-skills](https://github.com/bxmaximum/bitrix-framework-skills)) разворачивается на стенде для всех участников; насколько хорошо приложение умеет им распоряжаться — часть измеряемого результата. 

## Задача

Одна сквозная задача, как реальный заказ веб-студии — **[task/TASK.md](task/TASK.md)**: лендинг студии маникюра «Лак&Точка» с онлайн-записью под ключ на **чистом** Битриксе и последующим деплоем на **два чистых dev-сервера** (BitrixEnv 9 на CentOS Stream 9 и официальный `bitrix-tools/env-docker` на Ubuntu 26.04). Агент сам выбирает дизайн-референс на awwwards и воспроизводит его визуально своей вёрсткой, проектирует и наполняет инфоблоки услуг и мастеров, пишет тексты, делает модуль записи с админкой штатными средствами — и разворачивает проект на обеих VPS с доверенным HTTPS на `sslip.io`, Basic Auth, Redis-кешем, cron-агентами и скриптом повторного деплоя.

Один прогон в Волне 2 оценивается по трём равноправным срезам:


| Срез       | Что проверяет                                                                 | Оценка |
| ---------- | ----------------------------------------------------------------------------- | ------ |
| **Визуал** | дизайн + вёрстка: референс, композиция, адаптив, доступность, тексты          | 0–100  |
| **Бэкенд** | модуль на D7: архитектура, ORM, идиоматичность, ошибки, безопасность, админка | 0–100  |
| **DevOps** | деплой на 2 VPS: BitrixEnv 9 и `env-docker`, HTTPS (`sslip.io`), Basic Auth, Redis, cron, безопасность | 0–100  |


## Результаты

### Волна 2 · Визуал + Бэкенд + DevOps (3 среза)

Разбивка по тирам Balanced `(Визуал · Бэкенд · DevOps)^(1/3)`: **A** ≥ 85 · **B** 70–84 · **C** 50–69 · **D** < 50. Полная таблица — [results/leaderboard.md](results/leaderboard.md).

#### Тир A

| Связка | Визуал | Бэкенд | DevOps | Balanced | Итерации | Время | Расход | Вердикт | Разбор на сайте |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | --- | --- | --- |
| Codex · GPT-6.3 Astra High | 83.0 | 81.0 | 98.0 | **87.0** | 1 | 34 мин | 88% 5ч · Pro ($20) | [verdict](submissions/codex/gpt-6-3-astra-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/codex-gpt-6-3-astra-high) |

#### Тир B

| Связка | Визуал | Бэкенд | DevOps | Balanced | Итерации | Время | Расход | Вердикт | Разбор на сайте |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | --- | --- | --- |
| Antigravity · Gemini 4 Neon High | 77.0 | 79.5 | 91.0 | **82.3** | 1 | 43 мин | 49% 5ч · Pro ($20) | [verdict](submissions/antigravity/gemini-4-neon-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/antigravity-gemini-4-neon-high) |
| DeepSeek Harness · DeepSeek-V4.1-Flash 1214 High | 66.0 | 73.5 | 90.5 | **76.0** | 1 | 58 мин | $0.65 | [verdict](submissions/deepseek-harness/deepseek-v4-1-flash-1214-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/deepseek-harness-deepseek-v4-1-flash-1214-high) |

### Волна 1 · Визуал + Бэкенд (2 среза, архив волны)

Топ-10 связок Волны 1, разбивка по тирам Balanced `√(Визуал · Бэкенд)`: **A** ≥ 85 · **B** 70–84 · **C** 50–69 · **D** < 50. Внутри тира различия не интерпретируются (один прогон на связку); при равном тире выше та, у которой меньше итераций. Полная таблица — [results/leaderboard.md](results/leaderboard.md).

#### Тир A

| Связка | Визуал | Бэкенд | Balanced | Итерации | Время | Расход | Вердикт | Разбор на сайте |
| --- | ---: | ---: | ---: | ---: | ---: | --- | --- | --- |
| Claude Code · Claude Opus 5.5 High | 88.5 | 90.5 | **89.5** | 1 | 48 мин | 60% 5ч · Pro ($20) | [verdict](submissions/claude-code/claude-opus-5-5-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/claude-code-claude-opus-5-5-high) |
| Claude Code · Claude Sonnet 5.5 High | 85.0 | 85.5 | **85.2** | 1 | 36 мин | 56% 5ч · Pro ($20) | [verdict](submissions/claude-code/claude-sonnet-5-5-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/claude-code-claude-sonnet-5-5-high) |

#### Тир B

| Связка | Визуал | Бэкенд | Balanced | Итерации | Время | Расход | Вердикт | Разбор на сайте |
| --- | ---: | ---: | ---: | ---: | ---: | --- | --- | --- |
| Claude Code · Fable 5.2 High | 87.0 | 81.0 | **83.9** | 1 | 50 мин | 166% 5ч · Pro ($20) | [verdict](submissions/claude-code/fable-5-2-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/claude-code-fable-5-2-high) |
| Claude Code · Claude Opus 5 High | 79.5 | 85.0 | **82.2** | 1 | 90 мин | 14% 5ч · Max 5x ($100) | [verdict](submissions/claude-code/claude-opus-5-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/claude-code-claude-opus-5-high) |
| Cursor · Grok 4.6 High | 65.5 | 78.5 | **71.7** | 1 | 45 мин | 2% мес. · Pro ($20) | [verdict](submissions/cursor/grok-4-6-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/cursor-grok-4-6-high) |

#### Тир C

| Связка | Визуал | Бэкенд | Balanced | Итерации | Время | Расход | Вердикт | Разбор на сайте |
| --- | ---: | ---: | ---: | ---: | ---: | --- | --- | --- |
| Cursor · Gemini 4 Argon High | 67.5 | 71.5 | **69.5** | 1 | 32 мин | 16% мес. · Pro ($20) | [verdict](submissions/cursor/gemini-4-argon-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/cursor-gemini-4-argon-high) |
| Codex · GPT 5.6 Sol High | 71.5 | 65.5 | **68.4** | 1 | 63 мин | 64% 5ч · Plus ($20) | [verdict](submissions/codex/gpt-5-6-sol-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/codex-gpt-5-6-sol-high) |
| DeepSeek Harness · DeepSeek V4.1 Flash High | 69.0 | 64.0 | **66.5** | 1 | 56 мин | $0.50 | [verdict](submissions/deepseek-harness/deepseek-v4-1-flash-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/deepseek-harness-deepseek-v4-1-flash-high) |
| Codex · GPT 6 Astra High | 73.0 | 51.5 | **61.3** | 1 | 36 мин | 180% 5ч · Plus ($20) | [verdict](submissions/codex/gpt-6-astra-high/verdict.md) | [bxmax.ru](https://bxmax.ru/bitrix-ai/challenge/codex-gpt-6-astra-high) |

Каждая строка — один прогон. Всё по прогону лежит в `submissions/<app>/<model>/`: `run.yaml` (метаданные), `feedback.md` (замечания между итерациями дословно), `code/` (код агента и `SOLUTION.md`), `screenshots/` (обложка, полный скриншот страницы, галерея), `review-model.md`, `review-author.md`, `verdict.md` (баллы по критериям, комментарии, вывод).

Те же прогоны с баллами по критериям, выводом и скриншотами — на bxmax.ru: [Bitrix AI Challenge](https://bxmax.ru/bitrix-ai/challenge); страница прогона `bxmax.ru/bitrix-ai/challenge/<app>-<model>` собирается из этой папки.

## Как устроена оценка

Автопроверок нет — оценивают автор и модель по одной рубрике ([harness/rubric.yaml](harness/rubric.yaml)):

- **Модель-ревьювер** — на том же стенде, что и агент: код, ядро, скиллы, живой сайт через встроенный браузер; не знает, чья связка перед ней; каждая претензия ссылается на `файл:строку` или место на странице.
- **Автор челленджа** — по живому стенду: пройти запись как клиент, открыть админку как администратор, открыть код как битрикс-разработчик. Ставит баллы, не читая ревью модели.
- **Итог** — среднее двух оценок по каждому критерию, два среза 0–100, Balanced и тир. Вердикт: комментарий автора, отобранные им замечания ревьювера и короткий читаемый вывод по связке.

Агент получает столько итераций, сколько нужно до рабочего результата, но не больше десяти: первая полностью автономна, дальше автор пишет замечания в тот же чат — как заказчик, без подсказок по решению (правила в [harness/FEEDBACK.md](harness/FEEDBACK.md)). Число итераций, время и токены — отдельные колонки лидерборда; лучшее — с первого прогона.

Все прогоны идут на одинаковых свежих стендах, развёрнутых в **[Omut](https://omut.bxmax.ru/)** — нашем локальном окружении для 1С-Битрикс (nginx, PHP, MySQL, Redis без Docker).

**Методология целиком:** **[CHALLENGE.md](CHALLENGE.md)** — стенд, протокол прогона, рубрика, тиры и раздел об ограничениях.

## Архив v1

Первая волна челленджа (ТЗ «Избранное», 10 моделей) — в [archive/v1/](archive/v1/ARCHIVED.md). **Методология другая, баллы с v2 не сравнимы.**

## Связанные проекты

- [bxmaximum/bitrix-framework-skills](https://github.com/bxmaximum/bitrix-framework-skills) — AI-скиллы по D7, тот самый стек, который получает каждый участник челленджа.
- **[Omut](https://omut.bxmax.ru/)** — локальное окружении для 1С-Битрикс (Windows, macOS, Linux)



## About

**[BXMax](https://bxmax.ru)** — первая специализированная платформа для разработчиков 1С-Битрикс. Мы делаем современную разработку на D7 понятнее: от разборов ядра до практики с AI-агентами.

Челлендж — часть нашей открытой экосистемы: скиллы собираем на реальных задачах, проверяем здесь на бенчмарке и публикуем разборы в [Bitrix AI Challenge](https://bxmax.ru/bitrix-ai/challenge).

### Что есть на BXMax


| Раздел                                      | Что внутри                                                                        |
| ------------------------------------------- | --------------------------------------------------------------------------------- |
| [Блог](https://bxmax.ru/blog)               | Разборы API, туториалы, мнения о ядре                                             |
| [Кофе && Код](https://bxmax.ru/coffee-code) | Короткие практические советы по D7                                                |
| [Bitrix × AI](https://bxmax.ru/bitrix-ai)   | Сравнение AI-моделей на реальных ТЗ                                               |
| [Omut](https://omut.bxmax.ru/)              | Локальное окружение для 1С-Битрикс и Битрикс24 — на нём работают стенды челленджа |
| [Telegram](https://t.me/bxmaximum)          | Анонсы материалов, скиллов и обновлений                                           |


**Ссылки:** [bxmax.ru](https://bxmax.ru) · [Telegram](https://t.me/bxmaximum) · [Bitrix AI Challenge](https://bxmax.ru/bitrix-ai/challenge) · [GitHub](https://github.com/bxmaximum)
