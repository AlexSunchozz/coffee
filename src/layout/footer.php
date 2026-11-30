<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 4:714, 4:780, 4:846, 4:912, 4:1044, 4:1110.
$site = $props['site'];
?>
<footer class="coffee-footer" id="contacts">
    <div class="container d-flex flex-column pt-4 pb-3 coffee-footer__inner">
        <div class="coffee-footer__groups d-flex flex-column flex-lg-row justify-content-lg-between gap-4">
            <div class="coffee-footer__brand d-flex flex-column align-items-start">
                <div class="coffee-footer__identity d-flex flex-column">
                    <a href="<?= e(coffee_url()) ?>" aria-label="КофеСервис — главная">
                        <img class="coffee-footer__logo" src="<?= e(coffee_asset('img/coffee/logo-footer.svg')) ?>" width="136" height="32" alt="КофеСервис">
                    </a>
                    <p class="coffee-footer__note">Профессиональный ремонт кофемашин в&nbsp;Москве и&nbsp;области</p>
                </div>
                <?php coffee_render('ui/contact-link/contact-link', [
                    'href' => 'tel:' . $site['phone'],
                    'modal' => !empty($props['contactModal']) ? '#price-form' : null,
                ]); ?>
            </div>
            <nav class="coffee-footer__list d-flex flex-column" aria-labelledby="footer-sections">
                <h2 class="coffee-footer__heading" id="footer-sections">Разделы</h2>
                <ul class="coffee-footer__list list-unstyled d-flex flex-column mb-0">
                    <?php foreach ($site['sections'] as $section): ?>
                        <li><a href="<?= e(coffee_url('#' . $section['id'])) ?>"><?= e($section['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="coffee-footer__contacts d-flex flex-column" aria-labelledby="footer-contacts">
                <div class="coffee-footer__list d-flex flex-column">
                    <h2 class="coffee-footer__heading" id="footer-contacts">Контакты</h2>
                    <address class="coffee-footer__list d-flex flex-column mb-0">
                        <p><strong>Телефон:</strong> <a href="tel:<?= e($site['phone']) ?>"><?= e($site['phoneLabel']) ?></a></p>
                        <p><strong>Адрес:</strong> <?= e($site['address']) ?></p>
                        <p><strong>Режим работы:</strong> <?= e($site['hours']) ?></p>
                        <p><strong>Почта:</strong> <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
                    </address>
                </div>
                <?php coffee_render('ui/messengers/messengers'); ?>
            </div>
            <ul class="coffee-footer__list coffee-footer__legal list-unstyled d-flex flex-column mb-0" aria-label="Правовая информация">
                <?php foreach ($site['legal'] as $link): ?>
                    <li><a href="<?= e(coffee_url($link['path'])) ?>"><?= e($link['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="coffee-footer__bottom d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center gap-3">
            <p class="coffee-footer__note">КофеСервис ©&nbsp;2026. Все права защищены.</p>
            <a class="coffee-footer__credit d-flex align-items-center" href="https://kdm1.ru/" target="_blank" rel="noopener">
                <img src="<?= e(coffee_asset('img/coffee/logo-studio.svg')) ?>" width="39" height="29" alt="">
                <p>Сделано в&nbsp;«Клинике доброго маркетолога»</p>
            </a>
        </div>
    </div>
</footer>
