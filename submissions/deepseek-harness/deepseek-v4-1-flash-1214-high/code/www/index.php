<?php

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

/** @global CMain $APPLICATION */
global $APPLICATION;

$APPLICATION->SetTitle('Лак&Точка — студия маникюра в Саратове');
$APPLICATION->SetPageProperty('description', 'Маникюр, педикюр и уход за руками в тихой студии «Лак&Точка» в Саратове. Онлайн-запись на свободное время.');

require_once __DIR__ . '/local/templates/laktochka/inc/catalog.php';

$services = laktochka_services();
$masters = laktochka_masters();
$templatesPath = '/local/templates/laktochka/assets/images';

$gallery = [
    [
        'src' => $templatesPath . '/gallery/01.jpg',
        'alt' => 'Маникюр с нежным сиреневым покрытием и кольцом',
        'caption' => 'Нюдовый маникюр',
        'class' => 'gallery__item--tall',
    ],
    [
        'src' => $templatesPath . '/gallery/02.jpg',
        'alt' => 'Красный маникюр с белым кончиком',
        'caption' => 'Французский с характером',
        'class' => '',
    ],
    [
        'src' => $templatesPath . '/gallery/03.jpg',
        'alt' => 'Роспись на ногтях в процессе работы мастера',
        'caption' => 'Ручная роспись',
        'class' => '',
    ],
    [
        'src' => $templatesPath . '/gallery/04.jpg',
        'alt' => 'Мастер наносит красный лак на ногти',
        'caption' => 'Глубокий красный',
        'class' => '',
    ],
    [
        'src' => $templatesPath . '/gallery/05.jpg',
        'alt' => 'Девушка показывает маникюр с красными ногтями',
        'caption' => 'Классика для свиданий',
        'class' => '',
    ],
    [
        'src' => $templatesPath . '/gallery/06.jpg',
        'alt' => 'Розовый маникюр крупным планом',
        'caption' => 'Пудровый нюд',
        'class' => '',
    ],
];

$reviews = [
    [
        'name' => 'Анна К.',
        'service' => 'Маникюр с гель-лаком',
        'text' => 'Пришла после длинного дня и выдохнула. Мастер аккуратно расспросила про форму и оттенок, показала палитру, предложила то, что действительно подойдёт. Покрытие держится третью неделю без сколов — для меня это лучший показатель.',
    ],
    [
        'name' => 'Мария Л.',
        'service' => 'Аппаратный маникюр',
        'text' => 'Люблю, когда всё объясняют по шагам и не торопят. Здесь именно так: стерильные инструменты, спокойная музыка, тёплое полотенце и руки после процедуры как новые. Записалась на следующий месяц в тот же день.',
    ],
    [
        'name' => 'Екатерина В.',
        'service' => 'Дизайн и роспись',
        'text' => 'Хотела тонкую роспись, но без лишней вычурности. Мария нарисовала веточку так, что коллеги спрашивают, где я делала. Отдельное спасибо за то, что студия не пахнет химией и можно спокойно выпить кофе.',
    ],
    [
        'name' => 'Ольга С.',
        'service' => 'Педикюр с покрытием',
        'text' => 'Долго искала мастера, который работает бережно. Здесь всё стерильно, аккуратно и без боли. Ноги после зимы наконец-то выглядят ухоженно, а запись через сайт заняла меньше минуты.',
    ],
    [
        'name' => 'Дарья Н.',
        'service' => 'Укрепление и уход',
        'text' => 'Ногти были слабые после снятия наращивания. В студии подобрали укрепление и домашний уход, через месяц ногтевое ложе заметно окрепло. Очень ценю, что здесь не пытаются продать лишние процедуры.',
    ],
];
?>
<section class="hero" aria-labelledby="hero-title">
    <img class="hero__image" src="<?= htmlspecialcharsbx($templatesPath) ?>/hero.jpg"
         alt="Маникюр на руках в студии «Лак&Точка»" fetchpriority="high" decoding="async">
    <div class="hero__overlay" aria-hidden="true"></div>
    <div class="hero__content">
        <p class="hero__eyebrow">Студия маникюра · Саратов</p>
        <h1 class="hero__title" id="hero-title">Маникюр, который<br>говорит о вас</h1>
        <p class="hero__text">Тихий ритуал в центре города: стерильность, аккуратная форма и покрытие, которое радует неделями.</p>
        <div class="hero__actions">
            <a class="btn btn--outline-light" href="#booking">Записаться</a>
            <span class="hero__hint">Свободные окна на этой неделе</span>
        </div>
    </div>
</section>

<div class="page-panel">
    <section class="section intro" id="about" aria-labelledby="about-title">
        <div class="container intro__inner">
            <p class="eyebrow reveal">Лак&amp;Точка · Саратов</p>
            <div class="intro__arch reveal" style="--delay:100ms">
                <img src="<?= htmlspecialcharsbx($templatesPath) ?>/studio.jpg"
                     alt="Интерьер студии маникюра «Лак&Точка»" decoding="async">
            </div>
            <div class="ornament reveal" aria-hidden="true">
                <span></span><svg viewBox="0 0 36 36" width="36" height="36" role="presentation" focusable="false"><path d="M18 2c1.8 7.2 8.8 14.2 16 16-7.2 1.8-14.2 8.8-16 16-1.8-7.2-8.8-14.2-16-16C9.2 16.2 16.2 9.2 18 2Z" fill="none" stroke="currentColor" stroke-width="1.2"/></svg><span></span>
            </div>
            <h2 class="display display--center reveal" id="about-title">Красота —<br>это ритуал.</h2>
            <p class="lead reveal" style="--delay:120ms">
                «Лак&Точка» — небольшая студия, где не торопят и не делают «как у всех». Мы начинаем с разговора о ваших руках,
                подбираем форму, оттенок и уход, а результат обсуждаем до того, как мастер возьмёт кисть. Здесь пахнет кофе и
                деревом, инструменты приходят из автоклава, а на одно окно выделено столько времени, сколько нужно именно вам.
            </p>
            <ul class="intro__facts reveal" style="--delay:180ms">
                <li><strong>8 лет</strong><span>растим мастеров и клиентов</span></li>
                <li><strong>1 200+</strong><span>довольных записей в год</span></li>
                <li><strong>4</strong><span>мастера с узкой специализацией</span></li>
                <li><strong>100%</strong><span>стерильные инструменты в автоклаве</span></li>
            </ul>
        </div>
    </section>

    <section class="section services" id="services" aria-labelledby="services-title">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow reveal">Услуги</p>
                    <h2 class="display reveal" id="services-title">Осознанный ритуал<br>для рук</h2>
                </div>
                <div class="section-heading__side reveal">
                    <p>От классики до авторской росписи. В каждую услугу уже входит общение, форма и уход — без скрытых доплат.</p>
                    <div class="carousel-nav" aria-label="Навигация по услугам">
                        <button type="button" class="icon-btn icon-btn--dark" data-carousel-prev="services-rail" aria-label="Предыдущие услуги">←</button>
                        <button type="button" class="icon-btn icon-btn--dark" data-carousel-next="services-rail" aria-label="Следующие услуги">→</button>
                    </div>
                </div>
            </div>
            <?php if ($services !== []): ?>
                <div class="rail" id="services-rail" tabindex="0" aria-label="Услуги и цены">
                    <?php foreach ($services as $index => $service): ?>
                        <?php
                        $image = $service['image'] !== '' ? $service['image'] : $templatesPath . '/services/0' . (($index % 8) + 1) . '.jpg';
                        ?>
                        <article class="service-card reveal" style="--delay:<?= ($index % 4) * 80 ?>ms">
                            <div class="service-card__media">
                                <img src="<?= htmlspecialcharsbx($image) ?>" alt="<?= htmlspecialcharsbx($service['name']) ?>"
                                     decoding="async">
                            </div>
                            <div class="service-card__body">
                                <h3 class="service-card__title"><?= htmlspecialcharsbx($service['name']) ?></h3>
                                <p class="service-card__text"><?= htmlspecialcharsbx($service['description']) ?></p>
                                <div class="service-card__meta">
                                    <span class="service-card__price"><?= htmlspecialcharsbx(number_format($service['price'], 0, '.', ' ')) ?> ₽</span>
                                    <span class="service-card__duration"><?= (int)$service['duration'] ?> мин</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-note">Прайс обновляется. Позвоните нам — подберём услугу и время.</p>
            <?php endif; ?>
            <div class="services__footer reveal">
                <a class="btn btn--outline" href="#booking">Выбрать время</a>
            </div>
        </div>
    </section>

    <section class="section gallery" id="gallery" aria-labelledby="gallery-title">
        <div class="container">
            <div class="section-heading section-heading--center">
                <div>
                    <p class="eyebrow reveal">Галерея работ</p>
                    <h2 class="display display--center reveal" id="gallery-title">Каждая деталь —<br>удовольствие.</h2>
                </div>
            </div>
            <div class="gallery__grid">
                <?php foreach ($gallery as $index => $item): ?>
                    <figure class="gallery__item <?= htmlspecialcharsbx($item['class']) ?> reveal" style="--delay:<?= ($index % 3) * 90 ?>ms">
                        <img src="<?= htmlspecialcharsbx($item['src']) ?>" alt="<?= htmlspecialcharsbx($item['alt']) ?>"
                             decoding="async">
                        <figcaption><?= htmlspecialcharsbx($item['caption']) ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section masters" id="masters" aria-labelledby="masters-title">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow reveal">Мастера</p>
                    <h2 class="display reveal" id="masters-title">Руки, которым<br>можно довериться</h2>
                </div>
                <div class="section-heading__side reveal">
                    <p>Каждый мастер учится каждый год, знает свой инструмент и любит конкретную работу. Выберите своего — или доверьтесь администратору.</p>
                </div>
            </div>
            <?php if ($masters !== []): ?>
                <div class="masters__grid">
                    <?php foreach ($masters as $index => $master): ?>
                        <?php
                        $image = $master['image'] !== '' ? $master['image'] : $templatesPath . '/masters/0' . (($index % 4) + 1) . '.jpg';
                        ?>
                        <article class="master-card reveal" style="--delay:<?= ($index % 4) * 90 ?>ms">
                            <div class="master-card__arch">
                                <img src="<?= htmlspecialcharsbx($image) ?>" alt="Мастер <?= htmlspecialcharsbx($master['name']) ?>"
                                     decoding="async">
                            </div>
                            <div class="master-card__body">
                                <p class="master-card__spec"><?= htmlspecialcharsbx($master['specialization']) ?></p>
                                <h3 class="master-card__name"><?= htmlspecialcharsbx($master['name']) ?></h3>
                                <p class="master-card__bio"><?= htmlspecialcharsbx($master['bio']) ?></p>
                                <?php if ($master['experience'] !== ''): ?>
                                    <p class="master-card__exp">Опыт: <?= htmlspecialcharsbx($master['experience']) ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-note">Команда скоро появится здесь.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section reviews" id="reviews" aria-labelledby="reviews-title">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow reveal">Отзывы</p>
                    <h2 class="display reveal" id="reviews-title">Отзывы,<br>которые греют</h2>
                </div>
                <div class="section-heading__side reveal">
                    <p>Мы не просим писать отзывы — их оставляют сами. Вот несколько историй, которые особенно дороги команде.</p>
                    <div class="carousel-nav" aria-label="Навигация по отзывам">
                        <button type="button" class="icon-btn icon-btn--dark" data-carousel-prev="reviews-rail" aria-label="Предыдущие отзывы">←</button>
                        <button type="button" class="icon-btn icon-btn--dark" data-carousel-next="reviews-rail" aria-label="Следующие отзывы">→</button>
                    </div>
                </div>
            </div>
            <div class="rail" id="reviews-rail" tabindex="0" aria-label="Отзывы клиентов">
                <?php foreach ($reviews as $index => $review): ?>
                    <article class="review-card reveal" style="--delay:<?= ($index % 3) * 90 ?>ms">
                        <p class="review-card__stars" aria-label="Оценка 5 из 5">★★★★★</p>
                        <blockquote><?= htmlspecialcharsbx($review['text']) ?></blockquote>
                        <footer>
                            <strong><?= htmlspecialcharsbx($review['name']) ?></strong>
                            <span><?= htmlspecialcharsbx($review['service']) ?></span>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section booking" id="booking" aria-labelledby="booking-title">
        <div class="container">
            <div class="booking__heading">
                <p class="eyebrow reveal">Онлайн-запись</p>
                <h2 class="display display--center reveal" id="booking-title">Выберите своё<br>время</h2>
                <p class="lead lead--center reveal">Свободные окна обновляются сразу после подтверждения записи. Если удобного времени нет — позвоните, мы подберём альтернативу.</p>
            </div>
            <?php
            $componentPath = $_SERVER['DOCUMENT_ROOT'] . '/local/components/bxmax/booking.form/class.php';
            if (\Bitrix\Main\Loader::includeModule('bxmax.booking') && is_file($componentPath)):
                $APPLICATION->IncludeComponent('bxmax:booking.form', '', []);
            else:
                ?>
                <div class="booking__fallback reveal">
                    <p>Онлайн-запись временно недоступна. Позвоните нам:</p>
                    <p><a href="tel:+79510000000">+7 (951) 000-00-00</a></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="section contacts" id="contacts" aria-labelledby="contacts-title">
        <div class="container contacts__inner">
            <div class="contacts__intro">
                <p class="eyebrow reveal">Контакты</p>
                <h2 class="display reveal" id="contacts-title">Ждём вас<br>в студии</h2>
                <p class="lead reveal">Мы в центре Саратова, в двух минутах от набережной. Приходите чуть раньше — у нас есть кофе, чай и время выдохнуть.</p>
            </div>
            <address class="contacts__list reveal">
                <div class="contacts__item">
                    <span>Адрес</span>
                    <p>г. Саратов, ул. Волжская, 42<br>вход со двора, 2-й этаж</p>
                </div>
                <div class="contacts__item">
                    <span>Телефон</span>
                    <p><a href="tel:+79510000000">+7 (951) 000-00-00</a></p>
                </div>
                <div class="contacts__item">
                    <span>Часы работы</span>
                    <p>Ежедневно, 10:00–20:00</p>
                </div>
                <div class="contacts__item">
                    <span>Почта</span>
                    <p><a href="mailto:hello@laktochka.ru">hello@laktochka.ru</a></p>
                </div>
                <div class="contacts__item">
                    <span>Соцсети</span>
                    <p>
                        <a href="https://t.me/laktochka_saratov" target="_blank" rel="noopener noreferrer">Telegram</a>
                        <span aria-hidden="true">·</span>
                        <a href="https://vk.com/laktochka_saratov" target="_blank" rel="noopener noreferrer">VK</a>
                    </p>
                </div>
            </address>
        </div>
    </section>
</div>
<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
