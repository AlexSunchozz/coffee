<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 2:444, 2:861, 2:1037, 2:1277, 2:1852, 2:469.
$site = $props['site'];
$floating = $props['floating'] ?? false;
$menuOpen = $props['menuOpen'] ?? false;
?>
<header class="coffee-header<?= $floating ? ' coffee-header--floating is-fixed' : '' ?><?= $menuOpen ? ' flex-shrink-0' : '' ?>"<?php if (!$menuOpen): ?> data-coffee-header="<?= $floating ? 'floating' : 'regular' ?>"<?= $floating ? ' inert' : '' ?><?php endif; ?>>
    <div class="coffee-header__inner container d-flex align-items-center justify-content-between gap-2">
        <div class="coffee-header__brand d-flex align-items-center">
            <a class="coffee-header__logo" href="<?= e(coffee_url()) ?>" aria-label="КофеСервис — главная">
                <picture>
                    <source media="(width < 768px)" srcset="<?= e(coffee_asset('img/coffee/logo-header-mobile.svg')) ?>">
                    <img src="<?= e(coffee_asset('img/coffee/logo-header.svg')) ?>" width="136" height="32" alt="КофеСервис">
                </picture>
            </a>
            <div class="coffee-header__location d-flex flex-column justify-content-center">
                <div class="coffee-header__city-line d-flex align-items-center">
                    <picture>
                        <source media="(width < 768px)" srcset="<?= e(coffee_asset('img/coffee/pin-mobile.svg')) ?>">
                        <img class="coffee-header__pin" src="<?= e(coffee_asset('img/coffee/pin.svg')) ?>" width="10" height="10" alt="">
                    </picture>
                    <p class="coffee-header__city"><?= e($site['city']) ?></p>
                </div>
                <p class="coffee-header__hours">Пн-пт с&nbsp;11:00 до&nbsp;20:00</p>
            </div>
        </div>
        <?php if ($menuOpen): ?>
            <button class="coffee-header__burger d-inline-flex flex-shrink-0 align-items-center justify-content-center" type="button" aria-label="Закрыть меню" data-bs-dismiss="offcanvas" data-bs-target="#site-menu">
                <span class="coffee-header__close-icon btn-close btn-close-white p-0" aria-hidden="true"></span>
            </button>
        <?php else: ?>
            <div class="d-flex align-items-center gap-2 gap-xxl-3">
                <nav class="coffee-header__nav d-none d-xxl-flex align-items-center justify-content-between gap-3" aria-label="Основные разделы">
                    <ul class="coffee-header__links list-unstyled d-flex align-items-center gap-3 mb-0">
                        <?php foreach ($site['sections'] as $section): ?>
                            <li><a href="<?= e(coffee_url('#' . $section['id'])) ?>"><?= e($section['label']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="coffee-header__phone" href="tel:<?= e($site['phone']) ?>"><?= e($site['phoneLabel']) ?></a>
                </nav>
                <?php if (!empty($site['showMessengers'])): ?>
                    <div class="d-none d-md-flex">
                        <?php coffee_render('ui/messengers/messengers', ['variant' => 'header']); ?>
                    </div>
                <?php endif; ?>
                <div class="d-none d-md-flex">
                    <?php coffee_render('ui/contact-link/contact-link', ['modal' => !empty($props['contactModal']) ? '#price-form' : null]); ?>
                </div>
                <button class="coffee-header__burger d-inline-flex d-xxl-none align-items-center justify-content-center" type="button" aria-label="Открыть меню" aria-controls="site-menu" aria-haspopup="dialog" data-bs-toggle="offcanvas" data-bs-target="#site-menu">
                    <img src="<?= e(coffee_asset('img/coffee/burger.svg')) ?>" width="24" height="24" alt="">
                </button>
            </div>
        <?php endif; ?>
    </div>
</header>
