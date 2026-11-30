<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 4:403, 4:443, 4:483, 4:523, 4:562, 4:601.
?>
<section class="coffee-section coffee-courier" id="courier" aria-labelledby="courier-title">
    <div class="container">
        <div class="coffee-courier__panel">
            <div class="coffee-courier__content d-flex flex-column">
                <?php coffee_render('ui/section-heading/section-heading', [
                    'id' => 'courier-title',
                    'title' => 'Починим вашу кофемашину',
                    'accent' => 'за 2‑3 дня',
                    'lead' => 'Перезвоним за 10 минут, ответим на вопросы и организуем выезд курьера.',
                    'left' => true,
                ]); ?>
                <div class="coffee-courier__contacts d-flex flex-wrap align-items-center">
                    <div class="d-flex flex-column">
                        <p><?= empty($props['site']['showMessengers']) ? 'Телефон:' : 'Связаться в&nbsp;мессенджерах:' ?></p>
                        <a href="tel:<?= e($props['site']['phone']) ?>"><?= e($props['site']['phoneLabel']) ?></a>
                    </div>
                    <?php coffee_render('ui/messengers/messengers', ['variant' => 'form']); ?>
                </div>
            </div>
            <?php coffee_render('ui/form/form', [
                'type' => 'courier',
                'csrf' => $props['csrf'],
                'submitLabel' => 'Вызвать курьера',
            ]); ?>
            <img class="coffee-courier__portrait" src="<?= e(coffee_asset('img/home/courier-desktop.webp')) ?>" width="1132" height="1034" alt="" loading="lazy">
        </div>
    </div>
</section>
