<?php

declare(strict_types=1);

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Loader;
use Bitrix\Main\Text\HtmlFilter;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

/** @global CMain $APPLICATION */
$APPLICATION->SetTitle('Лак&Точка — Студия маникюра и бережного ухода в Москве');

$tplPath = SITE_TEMPLATE_PATH;
$bookingAvailable = Loader::includeModule('bxmax.booking');

$services = [];
$masters = [];

if ($bookingAvailable)
{
    /** @var CatalogRepositoryInterface $catalog */
    $catalog = ServiceLocator::getInstance()->get(CatalogRepositoryInterface::class);
    $services = $catalog->getActiveServices();
    $masters = $catalog->getActiveMasters();
}
elseif (Loader::includeModule('iblock'))
{
    // Graceful fallback if bxmax.booking module is uninstalled: keep landing page working
    $loadIblock = static function (string $code): array {
        $iblock = \Bitrix\Iblock\IblockTable::query()
            ->setSelect(['ID'])
            ->where('CODE', $code)
            ->where('ACTIVE', 'Y')
            ->setLimit(1)
            ->fetch();
        if (!$iblock)
        {
            return [];
        }
        $entity = \Bitrix\Iblock\Iblock::wakeUp((int)$iblock['ID'])?->getEntityDataClass();
        if (!$entity)
        {
            return [];
        }

        return $entity::query()->setSelect(['ID', 'NAME', 'PREVIEW_TEXT', 'PREVIEW_PICTURE'])->where('ACTIVE', 'Y')->setOrder(['SORT' => 'ASC'])->fetchAll();
    };

    foreach ($loadIblock('services') as $row)
    {
        $services[] = [
            'id' => (int)$row['ID'],
            'name' => (string)$row['NAME'],
            'description' => trim((string)($row['PREVIEW_TEXT'] ?? '')),
            'price' => 0,
            'duration' => 60,
            'category' => 'Услуга',
            'badge' => '',
        ];
    }
    foreach ($loadIblock('masters') as $row)
    {
        $picId = (int)($row['PREVIEW_PICTURE'] ?? 0);
        $masters[] = [
            'id' => (int)$row['ID'],
            'name' => (string)$row['NAME'],
            'description' => trim((string)($row['PREVIEW_TEXT'] ?? '')),
            'specialization' => '',
            'experience' => '',
            'photo' => $picId > 0 ? (string)\CFile::GetPath($picId) : '',
        ];
    }
}

$splitOneServices = array_slice($services, 0, 4);
$splitTwoServices = array_slice($services, 4);

$featuredMaster = $masters[0] ?? null;
$otherMasters = array_slice($masters, 1);

$reviews = [
    [
        'author' => 'Екатерина В.',
        'service' => 'Комбинированный маникюр + тонкий гель',
        'master' => 'Алина Соколова',
        'date' => '28 ноября',
        'tone' => 'white',
        'text' => 'Хожу в «Лак&Точку» уже седьмой месяц — ни одной отслойки за три недели, при этом покрытие ощущается невесомым, как свои ногти. Отдельное спасибо за тишину и вкусный фильтр-кофе.',
    ],
    [
        'author' => 'Мария К.',
        'service' => 'Японский эко-маникюр P.Shine',
        'master' => 'Алина Соколова',
        'date' => '21 ноября',
        'tone' => 'blush',
        'text' => 'После долгого перерыва от гель-лака пластина была совсем тонкой. Алина сделала японский уход и подобрала масло: ногти стали глянцевыми и плотными уже после первого визита.',
    ],
    [
        'author' => 'Полина Д.',
        'service' => 'Микро-френч и выравнивание',
        'master' => 'Дарья Миронова',
        'date' => '15 ноября',
        'tone' => 'stone',
        'text' => 'Даша рисует идеально ровную улыбку френча без единой ступеньки. Крафт-пакет вскрывают прямо при тебе, все пилки одноразовые — чувствуешь абсолютное спокойствие.',
    ],
    [
        'author' => 'Ольга С.',
        'service' => 'Смарт-педикюр + SPA-ритуал',
        'master' => 'Вероника Громова',
        'date' => '9 ноября',
        'tone' => 'white',
        'text' => 'Самый деликатный педикюр в городе. Вероника бережно решила проблему сухости пяток, без боли и спешки. Выходишь из студии как после мини-отпуска.',
    ],
    [
        'author' => 'Анастасия Л.',
        'service' => 'Минималистичный nail-арт',
        'master' => 'Ксения Лебедева',
        'date' => '2 ноября',
        'tone' => 'blush',
        'text' => 'Показала Ксении два референса в пастельных тонах — она смешала идеальный молочно-розовый оттенок и добавила тончайший жемчужный акцент. Записалась онлайн за минуту.',
    ],
];
?>

<!-- 1. HERO -->
<section id="intro" class="hero" aria-label="Первый экран студии Лак&amp;Точка">
    <div class="hero__media">
        <img
            src="<?= $tplPath ?>/assets/img/hero.jpg"
            alt="Ухоженные руки с чистым нюдовым маникюром в студии Лак&amp;Точка"
            class="hero__img"
            fetchpriority="high"
            data-parallax="0.14"
        >
        <div class="hero__overlay" aria-hidden="true"></div>
    </div>

    <div class="hero__text">
        <h1 class="hero__title" data-reveal>
            <span class="reveal-mask"><span class="reveal-line"><em>Чистый</em> маникюр</span></span>
            <span class="reveal-mask"><span class="reveal-line">без <em>компромиссов</em></span></span>
        </h1>
        <p class="hero__sub reveal-fade" data-reveal>
            Камерная студия эстетики рук и стоп на Малой Бронной. Медицинская стерильность, невесомая архитектура и бережные составы.
        </p>
    </div>

    <a href="#booking" class="hero__cta" aria-label="Записаться онлайн в студию Лак&amp;Точка">
        <span class="hero__cta-label">Записаться онлайн</span>
        <span class="circle-arrow hero__cta-arrow" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
            </svg>
        </span>
    </a>
</section>

<!-- 2. ABOUT STUDIO & 4 PILLARS -->
<section id="about" class="about-section" aria-labelledby="about-heading">
    <div class="container">
        <div class="about__header" data-reveal>
            <h2 id="about-heading" class="section-heading">
                <span class="reveal-mask"><span class="reveal-line">Чёткий уход,</span></span>
                <span class="reveal-mask"><span class="reveal-line">честные <em>составы.</em></span></span>
            </h2>
            <p class="about__intro">
                «Лак&amp;Точка» выросла из простой идеи: маникюр не должен истончать ногти и занимать половину дня. Мы работаем на бескислотных японских и европейских системах, строго соблюдаем протокол СанПиН и ценим тишину вашего личного часа.
            </p>
        </div>

        <div class="about__stage">
            <svg class="about__curve-arrow" viewBox="0 0 110 190" fill="none" aria-hidden="true">
                <path d="M62 4 C 102 62, 92 135, 16 178" stroke="currentColor" stroke-width="1" />
                <path d="M24 166 L 14 179 L 30 180" stroke="currentColor" stroke-width="1" />
            </svg>

            <div class="about__ellipse-wrap" aria-hidden="true">
                <img
                    src="<?= $tplPath ?>/assets/img/studio.jpg"
                    alt="Светлый минималистичный интерьер студии Лак&amp;Точка"
                    class="about__ellipse-img"
                    loading="lazy"
                >
            </div>

            <div class="pillars__row pillars__row--top">
                <article class="pillar-card reveal-fade" data-reveal>
                    <span class="pillar-card__icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="M9 12l2 2 4-4"></path>
                        </svg>
                    </span>
                    <h3 class="pillar-card__title">3 этапа стерилизации</h3>
                    <p class="pillar-card__desc">
                        Ультразвуковая мойка, автоклав класса B и индивидуальный крафт-пакет с индикатором вскрывается при вас.
                    </p>
                </article>

                <article class="pillar-card reveal-fade" data-reveal>
                    <span class="pillar-card__icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                            <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                        </svg>
                    </span>
                    <h3 class="pillar-card__title">Безопасные базы 11-Free</h3>
                    <p class="pillar-card__desc">
                        Гипоаллергенные покрытия без HEMA, толуола и формальдегида — бережно к тонкой ногтевой пластине.
                    </p>
                </article>
            </div>

            <div class="pillars__row pillars__row--bottom">
                <article class="pillar-card reveal-fade" data-reveal>
                    <span class="pillar-card__icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3 2"></path>
                        </svg>
                    </span>
                    <h3 class="pillar-card__title">Точность до минуты</h3>
                    <p class="pillar-card__desc">
                        Начинаем вовремя и укладываемся в заявленный тайминг: чистый маникюр с покрытием занимает ровно 90 минут.
                    </p>
                </article>

                <article class="pillar-card reveal-fade" data-reveal>
                    <span class="pillar-card__icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </span>
                    <h3 class="pillar-card__title">Гарантия носки 7 дней</h3>
                    <p class="pillar-card__desc">
                        Если за первую неделю появится скол или трещина — бесплатно и без лишних вопросов восстановим покрытие.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- 3. SERVICES & PRICING (FROM IBLOCK services) -->
<section id="services" class="services-section" aria-labelledby="services-heading">
    <div class="container services-section__head" data-reveal>
        <h2 id="services-heading" class="section-heading">
            <span class="reveal-mask"><span class="reveal-line">Меню <em>услуг</em></span></span>
            <span class="reveal-mask"><span class="reveal-line">и честные цены</span></span>
        </h2>
        <p class="services-section__note">
            В стоимость уже включены снятие предыдущего покрытия, одноразовый набор пилок и уходовое масло для кутикулы.
        </p>
    </div>

    <!-- Split 1: Manicure & Coating (Blush #f1cccf) -->
    <div class="half-grid">
        <div class="half-grid__media">
            <img
                src="<?= $tplPath ?>/assets/img/split1.jpg"
                alt="Нюдовое глянцевое покрытие ногтей и ухоженная кутикула"
                class="half-grid__img"
                loading="lazy"
                data-parallax="0.1"
            >
        </div>

        <div class="half-grid__content">
            <div class="half-grid__top">
                <h3 class="half-grid__title">
                    Чистый<br><em>Маникюр</em>
                </h3>
                <a href="#booking" class="circle-arrow" aria-label="Записаться на маникюр">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"></path>
                    </svg>
                </a>
            </div>

            <div class="service-cards-grid">
                <?php foreach ($splitOneServices as $service): ?>
                    <article class="service-card service-card--blush reveal-fade" data-reveal>
                        <div class="service-card__top">
                            <span class="pill-tag pill-tag--white">
                                <?= HtmlFilter::encode($service['badge'] !== '' ? $service['badge'] : ($service['category'] !== '' ? $service['category'] : 'Маникюр')) ?>
                            </span>
                            <a
                                href="#booking"
                                class="service-card__book-icon"
                                data-pick-service="<?= (int)$service['id'] ?>"
                                aria-label="Записаться на услугу «<?= HtmlFilter::encode($service['name']) ?>»"
                            >
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M7 17L17 7M17 7H8M17 7v9"></path>
                                </svg>
                            </a>
                        </div>

                        <div class="service-card__mid">
                            <h4 class="service-card__name"><?= HtmlFilter::encode($service['name']) ?></h4>
                            <?php if ($service['description'] !== ''): ?>
                                <p class="service-card__desc"><?= HtmlFilter::encode($service['description']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="service-card__bottom">
                            <span class="service-card__duration"><?= (int)$service['duration'] ?> мин</span>
                            <span class="service-card__price"><?= number_format((int)$service['price'], 0, '.', ' ') ?> ₽</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <p class="half-grid__tagline">
                Безупречная линия кутикулы и естественная архитектура без лишней толщины.
            </p>
        </div>
    </div>

    <!-- Split 2: Spa, Pedicure & Design (Warm Stone #d8d0c4) -->
    <?php if ($splitTwoServices !== []): ?>
        <div class="half-grid half-grid--reverse">
            <div class="half-grid__media">
                <img
                    src="<?= $tplPath ?>/assets/img/split2.jpg"
                    alt="SPA-уход за руками и смарт-педикюр в студии Лак&amp;Точка"
                    class="half-grid__img"
                    loading="lazy"
                    data-parallax="0.1"
                >
            </div>

            <div class="half-grid__content">
                <div class="half-grid__top">
                    <h3 class="half-grid__title">
                        Уход и<br><em>Эстетика</em>
                    </h3>
                    <a href="#booking" class="circle-arrow" aria-label="Записаться на уход и педикюр">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"></path>
                        </svg>
                    </a>
                </div>

                <div class="service-cards-grid">
                    <?php foreach ($splitTwoServices as $service): ?>
                        <article class="service-card service-card--stone reveal-fade" data-reveal>
                            <div class="service-card__top">
                                <span class="pill-tag pill-tag--white">
                                    <?= HtmlFilter::encode($service['badge'] !== '' ? $service['badge'] : ($service['category'] !== '' ? $service['category'] : 'Уход')) ?>
                                </span>
                                <a
                                    href="#booking"
                                    class="service-card__book-icon"
                                    data-pick-service="<?= (int)$service['id'] ?>"
                                    aria-label="Записаться на услугу «<?= HtmlFilter::encode($service['name']) ?>»"
                                >
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M7 17L17 7M17 7H8M17 7v9"></path>
                                    </svg>
                                </a>
                            </div>

                            <div class="service-card__mid">
                                <h4 class="service-card__name"><?= HtmlFilter::encode($service['name']) ?></h4>
                                <?php if ($service['description'] !== ''): ?>
                                    <p class="service-card__desc"><?= HtmlFilter::encode($service['description']) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="service-card__bottom">
                                <span class="service-card__duration"><?= (int)$service['duration'] ?> мин</span>
                                <span class="service-card__price"><?= number_format((int)$service['price'], 0, '.', ' ') ?> ₽</span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <p class="half-grid__tagline">
                    Восстанавливающие ритуалы, деликатный смарт-педикюр и аккуратный микро-арт.
                </p>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- 4. ETHOS STATEMENT -->
<section class="ethos-section" aria-label="Стандарты качества студии">
    <div class="container">
        <div class="ethos__top" data-reveal>
            <div class="ethos__pill">
                <span class="pill-tag pill-tag--ink">Стандарт студии</span>
            </div>
            <p class="ethos__display">
                <span class="reveal-mask"><span class="reveal-line">Абсолютная</span></span>
                <span class="reveal-mask"><span class="reveal-line"><em>стерильность.</em></span></span>
                <span class="reveal-mask"><span class="reveal-line">Точка.</span></span>
            </p>
        </div>

        <div class="ethos__grid">
            <div>
                <a href="#booking" class="ethos__cta-link">
                    <span class="circle-arrow circle-arrow--lg" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M7 17L17 7M17 7H8M17 7v9"></path>
                        </svg>
                    </span>
                    <span class="text-underline-border">Выбрать время визита</span>
                </a>
            </div>

            <div class="ethos__specs">
                <div class="ethos__spec-row reveal-fade" data-reveal>
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                        <path d="M9 3h6v4l4 9a3 3 0 0 1-2.7 4.3H7.7A3 3 0 0 1 5 16l4-9V3z"></path>
                        <path d="M8 14h8"></path>
                    </svg>
                    <h3 class="ethos__spec-title">100% прозрачный протокол</h3>
                    <p class="ethos__spec-text">
                        Стерилизационная зона отделена стеклом — вы видите автоклав, журнал контроля и дату обработки каждого набора.
                    </p>
                </div>

                <div class="ethos__spec-row reveal-fade" data-reveal>
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                    </svg>
                    <h3 class="ethos__spec-title">Палитра 280+ оттенков</h3>
                    <p class="ethos__spec-text">
                        От полупрозрачного молочного и тёплого фарфора до глубокого бордо и горького шоколада — составы Luxio, Emi и Bandi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. MASTERS DARK EDITORIAL BAND (FROM IBLOCK masters) -->
<section id="masters" class="masters-section" aria-labelledby="masters-heading">
    <div class="container masters__layout">
        <?php if ($featuredMaster !== null): ?>
            <article class="master-card master-card--featured reveal-fade" data-reveal>
                <div class="master-card__media">
                    <span class="pill-tag pill-tag--white master-card__badge">Топ-мастер</span>
                    <?php if ($featuredMaster['photo'] !== ''): ?>
                        <img
                            src="<?= HtmlFilter::encode($featuredMaster['photo']) ?>"
                            alt="Мастер студии <?= HtmlFilter::encode($featuredMaster['name']) ?>"
                            class="master-card__img"
                            loading="lazy"
                        >
                    <?php endif; ?>
                </div>
                <div class="master-card__body">
                    <div>
                        <h3 class="master-card__name"><?= HtmlFilter::encode($featuredMaster['name']) ?></h3>
                        <?php if ($featuredMaster['specialization'] !== ''): ?>
                            <p class="master-card__spec"><?= HtmlFilter::encode($featuredMaster['specialization']) ?></p>
                        <?php endif; ?>
                        <?php if ($featuredMaster['description'] !== ''): ?>
                            <p class="master-card__bio"><?= HtmlFilter::encode($featuredMaster['description']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="master-card__foot">
                        <span class="master-card__exp"><?= HtmlFilter::encode($featuredMaster['experience']) ?></span>
                        <a
                            href="#booking"
                            class="master-card__cta text-underline-border"
                            data-pick-master="<?= (int)$featuredMaster['id'] ?>"
                        >
                            Записаться к мастеру
                        </a>
                    </div>
                </div>
            </article>
        <?php endif; ?>

        <div>
            <div class="masters__right-head" data-reveal>
                <h2 id="masters-heading" class="section-heading masters__heading">
                    <em>наши</em> Мастера
                </h2>
                <p class="masters__sub">
                    Каждый специалист проходит внутреннюю аттестацию по чистоте среза, анатомии ногтя и подбору безопасных баз.
                </p>
            </div>

            <div class="masters__grid">
                <?php foreach ($otherMasters as $master): ?>
                    <article class="master-card reveal-fade" data-reveal>
                        <div class="master-card__media">
                            <?php if ($master['photo'] !== ''): ?>
                                <img
                                    src="<?= HtmlFilter::encode($master['photo']) ?>"
                                    alt="Мастер студии <?= HtmlFilter::encode($master['name']) ?>"
                                    class="master-card__img"
                                    loading="lazy"
                                >
                            <?php endif; ?>
                        </div>
                        <div class="master-card__body">
                            <div>
                                <h3 class="master-card__name"><?= HtmlFilter::encode($master['name']) ?></h3>
                                <?php if ($master['specialization'] !== ''): ?>
                                    <p class="master-card__spec"><?= HtmlFilter::encode($master['specialization']) ?></p>
                                <?php endif; ?>
                                <?php if ($master['description'] !== ''): ?>
                                    <p class="master-card__bio"><?= HtmlFilter::encode($master['description']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="master-card__foot">
                                <span class="master-card__exp"><?= HtmlFilter::encode($master['experience']) ?></span>
                                <a
                                    href="#booking"
                                    class="master-card__cta text-underline-border"
                                    data-pick-master="<?= (int)$master['id'] ?>"
                                >
                                    Выбрать
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <a href="#booking" class="masters__all-cta">
                <span class="circle-arrow circle-arrow--lg circle-arrow--white" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M7 17L17 7M17 7H8M17 7v9"></path>
                    </svg>
                </span>
                <span class="text-underline-border">Смотреть расписание всех мастеров</span>
            </a>
        </div>
    </div>
</section>

<!-- 6. GALLERY COLLAGE -->
<section id="gallery" class="gallery-section" aria-labelledby="gallery-heading">
    <div class="container">
        <div class="gallery__hero-bar" data-reveal>
            <h2 id="gallery-heading" class="section-heading">
                <span class="reveal-mask"><span class="reveal-line">Галерея работ</span></span>
            </h2>
        </div>

        <div class="gallery__collage">
            <div class="gallery__col">
                <figure class="gallery__item gallery__item--tall reveal-fade" data-reveal>
                    <img
                        src="<?= $tplPath ?>/assets/img/gallery-1.jpg"
                        alt="Молочный нюдовый маникюр с мягким глянцем"
                        class="gallery__img"
                        loading="lazy"
                    >
                    <figcaption class="gallery__caption">Молочный нюд</figcaption>
                </figure>
                <figure class="gallery__item gallery__item--square reveal-fade" data-reveal>
                    <img
                        src="<?= $tplPath ?>/assets/img/gallery-2.jpg"
                        alt="Чистый маникюр с деликатным розовым подтоном"
                        class="gallery__img"
                        loading="lazy"
                    >
                    <figcaption class="gallery__caption">Вуаль-роза</figcaption>
                </figure>
            </div>

            <div class="gallery__col">
                <figure class="gallery__item gallery__item--wide reveal-fade" data-reveal>
                    <img
                        src="<?= $tplPath ?>/assets/img/gallery-3.jpg"
                        alt="Тонкий минималистичный френч на миндалевидной форме"
                        class="gallery__img"
                        loading="lazy"
                    >
                    <figcaption class="gallery__caption">Микро-френч</figcaption>
                </figure>
                <figure class="gallery__item gallery__item--wide reveal-fade" data-reveal>
                    <img
                        src="<?= $tplPath ?>/assets/img/gallery-4.jpg"
                        alt="Глубокий оттенок лака и идеальный блик на ногтях"
                        class="gallery__img"
                        loading="lazy"
                    >
                    <figcaption class="gallery__caption">Чистый глянец</figcaption>
                </figure>
            </div>

            <div class="gallery__col">
                <figure class="gallery__item gallery__item--square reveal-fade" data-reveal>
                    <img
                        src="<?= $tplPath ?>/assets/img/gallery-5.jpg"
                        alt="Японский глянцевый уход для натуральных ногтей"
                        class="gallery__img"
                        loading="lazy"
                    >
                    <figcaption class="gallery__caption">Японский уход</figcaption>
                </figure>
                <figure class="gallery__item gallery__item--tall reveal-fade" data-reveal>
                    <img
                        src="<?= $tplPath ?>/assets/img/gallery-6.jpg"
                        alt="Сдержанный дизайн с тонким акцентом на коротких ногтях"
                        class="gallery__img"
                        loading="lazy"
                    >
                    <figcaption class="gallery__caption">Минимализм</figcaption>
                </figure>
            </div>
        </div>

        <div class="gallery__footer-cta">
            <p class="gallery__italic-accent">в деталях</p>
            <a href="#booking" class="pill-btn">
                <span class="text-underline-border">Записаться на такой же</span>
                <span class="circle-arrow pill-btn__circle" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M5 12h14M13 6l6 6-6 6"></path>
                    </svg>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- 7. REVIEWS -->
<section id="reviews" class="reviews-section" aria-labelledby="reviews-heading">
    <div class="container">
        <div class="reviews__head" data-reveal>
            <div>
                <span class="pill-tag pill-tag--ink" style="margin-bottom: 1rem;">Отзывы гостей</span>
                <h2 id="reviews-heading" class="section-heading">
                    Честные <em>впечатления</em>
                </h2>
            </div>
            <div class="reviews__meta">
                <span class="reviews__score">4.95 / 5</span>
                <span class="reviews__count">на основе 340+ визитов в студию</span>
            </div>
        </div>

        <div class="reviews__grid">
            <?php foreach ($reviews as $review): ?>
                <article class="review-card review-card--<?= HtmlFilter::encode($review['tone']) ?> reveal-fade" data-reveal>
                    <div>
                        <p class="review-card__stars" aria-label="Оценка 5 из 5">★★★★★</p>
                        <p class="review-card__quote" style="margin-top: 1rem;">«<?= HtmlFilter::encode($review['text']) ?>»</p>
                    </div>
                    <div class="review-card__foot">
                        <div>
                            <p class="review-card__author"><?= HtmlFilter::encode($review['author']) ?></p>
                            <p class="review-card__service">
                                <?= HtmlFilter::encode($review['service']) ?> · <?= HtmlFilter::encode($review['master']) ?>
                            </p>
                        </div>
                        <span class="review-card__date"><?= HtmlFilter::encode($review['date']) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. ONLINE BOOKING WIDGET -->
<section id="booking" class="booking-section" aria-labelledby="booking-title">
    <div class="container">
        <?php if ($bookingAvailable): ?>
            <?php
            $APPLICATION->IncludeComponent(
                'bxmax:booking.form',
                '.default',
                [],
                false
            );
            ?>
        <?php else: ?>
            <div class="booking-shell">
                <h2 id="booking-title" class="section-heading">Онлайн-запись временно недоступна</h2>
                <p style="margin-top: 1rem; color: var(--muted);">
                    Пожалуйста, позвоните нам по номеру <a href="tel:+74957482219" class="text-underline-border">+7 (495) 748-22-19</a> — администратор подберёт удобное время.
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
