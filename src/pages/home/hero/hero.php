<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 2:188, 2:797, 2:1036, 2:1276, 2:1850, 2:368.
$benefitGroups = [
    'terms' => [
        ['price', 'Цена до ремонта', 'Согласуем работы и стоимость до начала'],
        ['warranty', 'Гарантия до 2 лет', 'На работу и детали'],
    ],
    'service' => [
        ['experience', 'Опыт 17+ лет', 'Ремонтируем кофемашины с 2009 года'],
        ['courier', 'Курьер в день заявки', 'Бесплатно заберем в Москве и МО'],
    ],
];
?>
<section class="coffee-section coffee-hero" aria-labelledby="hero-title">
    <div class="coffee-hero__glow" aria-hidden="true"></div>
    <div class="coffee-hero__intro container d-flex flex-column align-items-center text-center">
        <div class="coffee-hero__content d-flex flex-column align-items-center">
            <p class="coffee-hero__location d-none d-md-flex align-items-center justify-content-center">Москва и&nbsp;область</p>
            <h1 class="coffee-hero__title" id="hero-title">
                Починим кофемашину <em class="coffee-hero__accent"><span>л</span>юбой марки:</em><br class="d-none d-sm-block d-md-none">
                доставим<br class="d-sm-none"> в&nbsp;сервис и&nbsp;вернем<br class="d-md-none"> за&nbsp;2-3&nbsp;дня
            </h1>
            <p class="coffee-hero__lead">Доставим кофемашину бесплатно в&nbsp;сервис, отремонтируем и&nbsp;вернем с&nbsp;гарантией до&nbsp;2&nbsp;лет. Ремонт от&nbsp;800&nbsp;₽, цену согласуем до&nbsp;начала работ</p>
        </div>
        <div class="coffee-hero__actions d-flex flex-wrap justify-content-sm-center align-items-center">
            <a class="coffee-hero__cta d-inline-flex align-items-center" href="#courier" data-bs-toggle="modal" data-bs-target="#courier-form" aria-haspopup="dialog">
                <span>Вызвать курьера</span>
                <span class="coffee-hero__arrow d-flex align-items-center justify-content-center" aria-hidden="true">
                    <picture>
                        <source media="(width < 768px)" srcset="<?= e(coffee_asset('img/coffee/arrow-mobile.svg')) ?>">
                        <img src="<?= e(coffee_asset('img/coffee/arrow.svg')) ?>" width="12" height="12" alt="">
                    </picture>
                </span>
            </a>
            <?php coffee_render('ui/messengers/messengers', ['variant' => 'hero']); ?>
        </div>
    </div>
    <div class="coffee-hero__media">
        <div class="coffee-hero__photo" aria-hidden="true">
            <picture>
                <source media="(min-width: 1200px)"
                        srcset="<?= e(coffee_asset('img/coffee/hero-desktop.webp')) ?> 1440w, <?= e(coffee_asset('img/coffee/hero-desktop-large.webp')) ?> 1672w"
                        sizes="100vw" width="1440" height="475">
                <source media="(min-width: 992px)" srcset="<?= e(coffee_asset('img/coffee/hero-tablet-horizont.webp')) ?>" width="1984" height="950">
                <source media="(min-width: 768px)" srcset="<?= e(coffee_asset('img/coffee/hero-tablet.webp')) ?>" width="1536" height="1440">
                <source media="(min-width: 576px)" srcset="<?= e(coffee_asset('img/coffee/hero-mobile.webp')) ?>" width="709" height="941">
                <img src="<?= e(coffee_asset('img/coffee/hero-mobile-360.webp')) ?>" width="1152" height="1528" alt="" fetchpriority="high">
            </picture>
        </div>
        <div class="coffee-hero__shade" aria-hidden="true"></div>
        <div class="coffee-hero__media-inner container d-flex flex-column">
            <div class="coffee-hero__benefits d-flex flex-column flex-lg-row justify-content-lg-between">
                <?php foreach ($benefitGroups as $group => $benefits): ?>
                    <ul class="coffee-hero__benefit-group<?= $group === 'service' ? ' coffee-hero__benefit-group--service' : '' ?> list-unstyled mb-0">
                        <?php foreach ($benefits as [$icon, $title, $copy]): ?>
                            <li class="coffee-hero__benefit<?= $icon === 'courier' ? ' coffee-hero__benefit--courier' : '' ?> d-flex flex-column">
                                <picture>
                                    <source media="(width < 768px)" srcset="<?= e(coffee_asset('img/coffee/benefit-mobile.svg')) ?>">
                                    <img src="<?= e(coffee_asset("img/coffee/$icon.svg")) ?>" width="24" height="24" alt="">
                                </picture>
                                <div class="coffee-hero__benefit-content d-flex flex-column">
                                    <p class="coffee-hero__benefit-title"><?= e($title) ?></p>
                                    <p class="coffee-hero__benefit-copy"><?= e($copy) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
            <p class="coffee-hero__note text-center">Запчасти отдельно не&nbsp;продаем: только ремонт в&nbsp;нашем сервисе.</p>
        </div>
    </div>
</section>
