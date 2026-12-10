<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

$tplPath = SITE_TEMPLATE_PATH;
?>
</main>

<footer id="footer" class="site-footer" role="contentinfo">
    <div class="footer__parallax-wrap">
        <img
            src="<?= $tplPath ?>/assets/img/footer.jpg"
            alt="Палитра оттенков лаков и уходовые средства студии Лак&amp;Точка"
            class="footer__parallax-image"
            loading="lazy"
            data-parallax="0.12"
        >
    </div>

    <div class="container footer__body">
        <div class="footer__columns">
            <div class="footer__col">
                <p class="footer__col-label">Навигация</p>
                <ul class="footer__list">
                    <li><a href="#services" class="text-underline-border">Услуги и цены</a></li>
                    <li><a href="#about" class="text-underline-border">Философия студии</a></li>
                    <li><a href="#gallery" class="text-underline-border">Галерея работ</a></li>
                    <li><a href="#masters" class="text-underline-border">Мастера</a></li>
                    <li><a href="#reviews" class="text-underline-border">Отзывы гостей</a></li>
                </ul>
            </div>
            <div class="footer__col">
                <p class="footer__col-label">Адрес и режим</p>
                <ul class="footer__list">
                    <li>Москва, ул. Малая Бронная, 18</li>
                    <li>м. Пушкинская / Тверская, 5 минут</li>
                    <li>Ежедневно с 10:00 до 20:00</li>
                    <li>Бесплатная парковка во дворе</li>
                </ul>
            </div>
            <div class="footer__col">
                <p class="footer__col-label">Связаться</p>
                <ul class="footer__list">
                    <li><a href="tel:+74957482219" class="text-underline-border">+7 (495) 748-22-19</a></li>
                    <li><a href="mailto:hello@laktochka.ru" class="text-underline-border">hello@laktochka.ru</a></li>
                    <li><a href="#booking" class="text-underline-border">Онлайн-запись 24/7</a></li>
                </ul>
            </div>
        </div>

        <aside class="footer__dark-card" aria-label="Карточка контактов и быстрой записи">
            <h2 class="footer__dark-title">ЖДЁМ ВАС<br>В <em>студии</em></h2>
            <p class="footer__dark-sub">
                Камерное пространство на Патриарших: тихая музыка, спешелти-кофе и безупречная стерильность каждого инструмента.
            </p>
            <div class="footer__dark-meta">
                <span>ул. Малая Бронная, 18</span>
                <span>10:00 — 20:00 без выходных</span>
            </div>
            <a href="#booking" class="footer__circle-cta" aria-label="Перейти к онлайн-записи">
                <span class="footer__circle-btn" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M7 17L17 7M17 7H8M17 7v9"></path>
                    </svg>
                </span>
                <span class="footer__circle-label">Записаться</span>
            </a>
            <hr class="footer__dark-divider">
            <p class="footer__dark-note">
                Подтверждение визита приходит администратору мгновенно. Перенести или отменить запись можно по телефону за 3 часа до визита.
            </p>
        </aside>
    </div>

    <div class="container footer__bottom">
        <div class="footer__brand-block">
            <div class="brand-wordmark brand-wordmark--dark">
                <span class="brand-wordmark__sans">Лак&amp;</span><span class="brand-wordmark__serif">Точка.</span>
            </div>
            <p class="footer__tagline">Чистый маникюр и бережная эстетика рук.<br>Честные составы, которые работают.</p>
            <p class="footer__copy">&copy; <?= date('Y') ?> Лак&amp;Точка. Все права защищены.</p>
        </div>
        <div class="footer__legal">
            <a href="#booking" class="text-underline-border">Обработка ПДн</a>
            <a href="/bitrix/admin/" class="text-underline-border">Для администратора</a>
        </div>
    </div>
</footer>

<script src="<?= $tplPath ?>/assets/js/main.js?v=1" defer></script>
</body>
</html>
