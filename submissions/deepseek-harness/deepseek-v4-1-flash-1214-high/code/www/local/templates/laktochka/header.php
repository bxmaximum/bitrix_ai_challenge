<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    exit;
}

/** @global CMain $APPLICATION */
global $APPLICATION;
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="theme-color" content="#f7f2e8">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <?php $APPLICATION->ShowHead(); ?>
    <link rel="preload" href="<?= htmlspecialcharsbx(SITE_TEMPLATE_PATH) ?>/assets/fonts/cormorant-garamond-normal-500-cyr.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= htmlspecialcharsbx(SITE_TEMPLATE_PATH) ?>/assets/css/fonts.css">
    <link rel="stylesheet" href="<?= htmlspecialcharsbx(SITE_TEMPLATE_PATH) ?>/assets/css/style.css">
    <script src="<?= htmlspecialcharsbx(SITE_TEMPLATE_PATH) ?>/assets/js/app.js" defer></script>
</head>
<body>
<?php $APPLICATION->ShowPanel(); ?>
<a class="skip-link" href="#main">Перейти к содержанию</a>
<header class="site-header" id="site-header">
    <div class="site-header__inner">
        <a class="logo" href="/" aria-label="Лак&Точка — на главную">
            <span class="logo__word">Лак<span class="logo__amp">&amp;</span>Точка</span>
            <span class="logo__sub">студия маникюра</span>
        </a>
        <nav class="site-nav" id="site-nav" aria-label="Основная навигация">
            <ul class="site-nav__list">
                <li><a href="#services">Услуги</a></li>
                <li><a href="#gallery">Галерея</a></li>
                <li><a href="#masters">Мастера</a></li>
                <li><a href="#reviews">Отзывы</a></li>
                <li><a href="#booking">Запись</a></li>
                <li><a href="#contacts">Контакты</a></li>
            </ul>
            <a class="btn btn--pill btn--header" href="#booking">Записаться</a>
        </nav>
        <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Открыть меню" aria-expanded="false" aria-controls="site-nav">
            <span></span><span></span>
        </button>
    </div>
</header>
<main id="main">
