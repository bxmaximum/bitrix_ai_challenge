<?php
declare(strict_types=1);
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
\Bitrix\Main\Page\Asset::getInstance()->disableOptimizeJs();
\Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/studio.js');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?=SITE_TEMPLATE_PATH?>/mark.svg" type="image/svg+xml">
    <link rel="preload" href="<?=SITE_TEMPLATE_PATH?>/assets/24.webp" as="image">
    <?php $APPLICATION->ShowHead(); ?>
    <title><?php $APPLICATION->ShowTitle(); ?></title>
</head>
<body id="top">
<?php $APPLICATION->ShowPanel(); ?>
<div class="notice">Москва · Чистые пруды · ежедневно с 10 до 20 <button aria-label="Закрыть объявление">×</button></div>
<header class="mast">
    <a class="word" href="#top" aria-label="Лак и Точка, наверх">ЛАК<span>&amp;</span>ТОЧКА</a>
    <nav id="menu" aria-label="По странице">
        <a href="#services">услуги</a><a href="#work">работы</a><a href="#team">мастера</a><a href="#reviews">отзывы</a>
    </nav>
    <div><a href="#about">о студии</a><a href="#contacts">контакты</a><a href="#booking">записаться</a>
    <button class="hamb" aria-label="Меню" aria-controls="menu" aria-expanded="false"><i></i></button></div>
</header>
<main>
