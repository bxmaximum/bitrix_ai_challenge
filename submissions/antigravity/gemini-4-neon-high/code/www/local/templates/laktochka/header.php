<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}

/** @global CMain $APPLICATION */
/** @global CUser $USER */

$tplPath = SITE_TEMPLATE_PATH;
?><!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <meta name="description" content="Студия маникюра «Лак&amp;Точка» — чистый комбинированный и японский маникюр, тонкое укрепление гелем, смарт-педикюр и бережный уход. Онлайн-запись к мастерам.">
    <?php
    if ($USER->IsAdmin())
    {
        $APPLICATION->ShowHead();
    }
    ?>
    <link rel="stylesheet" href="<?= $tplPath ?>/assets/css/fonts.css?v=1">
    <link rel="stylesheet" href="<?= $tplPath ?>/assets/css/style.css?v=2">
</head>
<body>
<?php if ($USER->IsAdmin()): ?>
    <div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>
<?php endif; ?>

<a class="skip-link" href="#main-content">Перейти к основному содержимому</a>

<header id="header" class="site-header is--white" role="banner">
    <div class="site-header__inner">
        <button
            type="button"
            class="header-burger"
            aria-label="Открыть меню навигации"
            aria-expanded="false"
            aria-controls="mobile-drawer"
            data-menu-toggle
        >
            <span></span>
            <span></span>
        </button>

        <a href="#intro" class="brand-wordmark" aria-label="Лак&amp;Точка — на главную">
            <span class="brand-wordmark__sans">Лак&amp;</span><span class="brand-wordmark__serif">Точка.</span>
        </a>

        <nav class="header-nav" aria-label="Основная навигация">
            <a href="#services" class="text-underline-border">Услуги</a>
            <a href="#about" class="text-underline-border">О студии</a>
            <a href="#gallery" class="text-underline-border">Галерея</a>
            <a href="#masters" class="text-underline-border">Мастера</a>
            <a href="#reviews" class="text-underline-border">Отзывы</a>
        </nav>

        <div class="navbar-cta">
            <a href="#booking" class="navbar-cta__link" aria-label="Записаться онлайн">
                <svg class="icon-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                    <path d="M16 2v4M8 2v4M3 10h18"></path>
                </svg>
                <span class="navbar-cta__text">Запись</span>
            </a>
            <span class="navbar-cta__divider" aria-hidden="true"></span>
            <a href="tel:+74957482219" class="navbar-cta__icon" aria-label="Позвонить в студию +7 (495) 748-22-19">
                <svg class="icon-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
            </a>
        </div>
    </div>
</header>

<div id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer__head">
        <span class="brand-wordmark">
            <span class="brand-wordmark__sans">Лак&amp;</span><span class="brand-wordmark__serif">Точка.</span>
        </span>
        <button type="button" class="mobile-drawer__close icon-close" aria-label="Закрыть меню" data-menu-close>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    <nav class="mobile-drawer__nav" aria-label="Мобильное меню">
        <a href="#services" data-menu-link>Услуги</a>
        <a href="#about" data-menu-link>О студии</a>
        <a href="#gallery" data-menu-link>Галерея</a>
        <a href="#masters" data-menu-link>Мастера</a>
        <a href="#reviews" data-menu-link>Отзывы</a>
        <a href="#booking" data-menu-link>Онлайн-запись</a>
    </nav>
    <div class="mobile-drawer__foot">
        <p class="mobile-drawer__label">Контакты студии</p>
        <a href="tel:+74957482219" class="mobile-drawer__contact">+7 (495) 748-22-19</a>
        <a href="mailto:hello@laktochka.ru" class="mobile-drawer__contact">hello@laktochka.ru</a>
        <p class="mobile-drawer__addr">Москва, ул. Малая Бронная, 18 · Ежедневно 10:00–20:00</p>
    </div>
</div>

<main id="main-content">
