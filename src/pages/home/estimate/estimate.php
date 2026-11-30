<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 3:4193, 3:4252, 3:4301, 3:4350, 3:4403, 3:4474.
?>
<section class="coffee-section coffee-estimate" id="estimate" aria-labelledby="estimate-title">
    <div class="container">
        <div class="coffee-estimate__panel">
            <div class="coffee-estimate__main d-flex flex-column">
                <?php coffee_render('ui/section-heading/section-heading', [
                    'id' => 'estimate-title',
                    'title' => 'Не нашли свою поломку?',
                    'accent' => 'Опишите, что случилось',
                    'lead' => 'Укажите бренд и неисправность. Сориентируем по цене и обсудим, когда курьер сможет забрать кофемашину.',
                    'left' => true,
                ]); ?>
                <?php coffee_render('ui/form/form', [
                    'type' => 'estimate',
                    'csrf' => $props['csrf'],
                    'submitLabel' => 'Узнать предварительную стоимость',
                    'messengers' => true,
                ]); ?>
            </div>
            <picture class="coffee-estimate__art">
                <source media="(min-width: 992px)" srcset="<?= e(coffee_asset('img/home/estimate-desktop.webp')) ?>" width="1320" height="999">
                <img src="<?= e(coffee_asset('img/home/estimate-mobile.webp')) ?>" width="1060" height="701" alt="" loading="lazy">
            </picture>
        </div>
    </div>
</section>
