<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 11:1202.
$site = $props['site'];
?>
<div class="coffee-menu offcanvas-xxl offcanvas-end d-xxl-none" tabindex="-1" id="site-menu" aria-labelledby="site-menu-title">
    <h2 class="visually-hidden" id="site-menu-title">Меню</h2>
    <?php coffee_render('layout/header', ['site' => $site, 'menuOpen' => true]); ?>
    <div class="offcanvas-body coffee-menu__body d-flex flex-column gap-4 pt-0 pb-4">
        <nav class="coffee-menu__nav flex-grow-1" aria-labelledby="site-menu-title">
            <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                <?php foreach ($site['sections'] as $section): ?>
                    <li><a href="<?= e(coffee_url('#' . $section['id'])) ?>" data-coffee-section-link><?= e($section['label']) ?></a></li>
                <?php endforeach; ?>
                <li><a class="coffee-menu__phone" href="tel:<?= e($site['phone']) ?>"><?= e($site['phoneLabel']) ?></a></li>
            </ul>
        </nav>
        <?php if (!empty($site['showMessengers'])): ?>
            <div class="align-self-start flex-shrink-0">
                <?php coffee_render('ui/messengers/messengers', ['variant' => 'header']); ?>
            </div>
        <?php endif; ?>
        <div class="d-flex flex-column flex-shrink-0" data-coffee-menu-contact="<?= !empty($props['contactModal']) ? 'price-form' : '' ?>">
            <?php coffee_render('ui/contact-link/contact-link'); ?>
        </div>
    </div>
</div>
