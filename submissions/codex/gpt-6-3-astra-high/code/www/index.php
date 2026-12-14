<?php
declare(strict_types=1);

use Bitrix\Main\Loader;
use Bxmax\Booking\Service\Studio;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->SetTitle('Лак&Точка — студия маникюра на Чистых прудах, Москва');
$available = Loader::includeModule('bxmax.booking');
$studio = $available ? Studio::data() : ['services' => [], 'masters' => []];
$assets = SITE_TEMPLATE_PATH . '/assets/';
$reviews = [
    ['Лена', 'Пришла с обломанным ногтем за день до свадьбы. Анна подобрала оттенок под платье, а какой палец чинили, на фото я так и не нашла.'],
    ['Маша', 'Попросила оставить длину, хотя ногти и так короткие. Рита аккуратно прошлась по краю. Наконец у меня френч, с которым удобно печатать.'],
    ['Оля', 'У меня был час между встречами. Успели снять старый лак, сделать красный и даже обсудить, куда идти за кофе на бульваре.'],
    ['Даша', 'Показала Вере рисунок с любимой чашки. Теперь на двух ногтях такие же крошечные синие веточки.'],
];
$works = [16 => 'Длинные алые ногти и серебряные кольца', 19 => 'Вишнёвое покрытие с мягким квадратом',
    2 => 'Чёрный маникюр с золотыми деталями', 12 => 'Короткие ногти с полупрозрачной розовой базой',
    26 => 'Тёмно-зелёный лак на фоне красного трикотажа', 30 => 'Золотистый маникюр в солнечном свете'];
?>
<section class="hero">
    <img src="<?=$assets?>24.webp" fetchpriority="high" alt="Глянцевый красный маникюр миндалевидной формы">
    <div><h1>Маникюр<br>за час.</h1><a class="line" href="#booking">Записаться</a></div>
</section>
<section id="about">
    <h2 class="manifest reveal">мы за <em>короткие</em> встречи и долгую носку. в студии на Чистых прудах за час сделаем <a href="#services">маникюр с покрытием.</a></h2>
    <div class="feature reveal">
        <img src="<?=$assets?>0.webp" alt="Мастер обрабатывает ногти пилкой за рабочим столом" loading="lazy">
        <div><small>о студии</small><h2>Лак&amp;Точка</h2>
        <p>Три стола у окна и целая полка красных лаков. Чтобы выбрать свой, посмотрите на выкраску у окна и под лампой. В разном свете один цвет бывает совсем разным.</p>
        <p>Пилки и бафы у каждой гостьи свои. Пакет с инструментами из сухожара открываем при вас.</p>
        <p>Если хочется провести час в тишине, скажите об этом мастеру. Наушники тоже можно оставить.</p>
        <a class="solid" href="#booking">Записаться</a> <a class="line" href="#contacts">Как найти</a></div>
    </div>
</section>
<section class="duo reveal" aria-label="Выбор студии">
<?php foreach ([17 => ['Цвет', 'services', 'Красный лак на коротких ногтях'], 36 => ['Палитра', 'work', 'Флаконы лаков тёплых оттенков']] as $photo => [$label, $anchor, $alt]): ?>
    <a href="#<?=$anchor?>"><img loading="lazy" src="<?=$assets . $photo?>.webp" alt="<?=$alt?>">
        <div><h2><?=$label?></h2><span class="line"><?=$anchor === 'work' ? 'Наши работы' : 'Услуги и цены'?></span></div></a>
<?php endforeach; ?>
</section>
<?php foreach (['services' => 'Услуги и цены', 'team' => 'Мастера', 'work' => 'Работы', 'reviews' => 'Отзывы'] as $section => $title): ?>
<section class="shelf reveal" id="<?=$section?>">
    <div class="shelf-title"><h2><?=$title?></h2>
        <div class="arrows"><button aria-label="<?=$title?>, назад">←</button><button aria-label="<?=$title?>, вперёд">→</button></div>
    </div>
    <div class="track" tabindex="0" role="region" aria-label="<?=$title?>">
    <?php if ($section === 'reviews'): ?>
        <?php foreach ($reviews as [$guest, $quote]): ?>
        <blockquote><p>«<?=$quote?>»</p><cite><?=$guest?></cite></blockquote>
        <?php endforeach; ?>
    <?php elseif ($section === 'work'): ?>
        <?php foreach ($works as $photo => $alt): ?>
        <button class="zoom" aria-label="Увеличить фото. <?=$alt?>"><img loading="lazy" src="<?=$assets . $photo?>.webp" alt="<?=$alt?>"></button>
        <?php endforeach; ?>
    <?php else: ?>
        <?php $isService = $section === 'services';
        foreach ($studio[$isService ? 'services' : 'masters'] as $item): ?>
        <a class="card" href="#booking" data-field="<?=$isService ? 'serviceId' : 'masterId'?>" data-id="<?=(int)$item['ID']?>">
            <div><img loading="lazy" src="<?=$assets . (int)$item['PHOTO']?>.webp" alt="<?=htmlspecialcharsbx($item['NAME'])?>"></div>
            <h3><?=htmlspecialcharsbx($item['NAME'])?></h3>
            <?php if ($isService): ?><strong><?=number_format((float)$item['COST'], 0, ',', ' ')?> ₽</strong><?php endif; ?>
            <p><?=htmlspecialcharsbx($item['PREVIEW_TEXT'])?></p>
            <span class="line">Записаться</span>
        </a>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</section>
<?php endforeach; ?>
<dialog class="viewer" aria-label="Работа крупным планом"><button aria-label="Закрыть фото" autofocus>×</button><img alt=""></dialog>
<section id="booking" class="reveal">
    <h2>Онлайн-запись</h2>
    <?php if ($available): ?>
        <?php $APPLICATION->IncludeComponent('bxmax:booking', '', [], false); ?>
    <?php else: ?><a class="line" href="#contacts">Запись по телефону</a><?php endif; ?>
</section>
<nav class="tiles reveal" aria-label="Разделы студии">
<?php foreach ([38 => ['services', 'Услуги'], 16 => ['work', 'Работы'], 43 => ['team', 'Мастера'], 19 => ['about', 'О студии']] as $photo => [$link, $name]): ?>
<a href="#<?=$link?>"><img loading="lazy" src="<?=$assets . $photo?>.webp" alt=""><span><?=$name?></span></a>
<?php endforeach; ?>
</nav>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
