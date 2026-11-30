<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 2:2759, 2:3194, 2:3388, 2:3582, 2:3773, 2:4001. Окно подробностей: 1:3. Описания: 2:2.
?>
<section class="coffee-section coffee-repair-prices" id="prices" aria-labelledby="repair-prices-title">
    <div class="container coffee-repair-prices__inner d-flex flex-column align-items-center">
        <?php coffee_render('ui/section-heading/section-heading', [
            'id' => 'repair-prices-title',
            'title' => 'Выберите поломку и посмотрите,',
            'accent' => 'сколько стоит ремонт',
            'lead' => 'Найдите свою поломку в каталоге или оставьте заявку — рассчитаем стоимость и заберем технику курьером. Точную стоимость назовем после бесплатной диагностики.',
            'plain' => true,
        ]); ?>
        <div class="coffee-repair-prices__body d-flex flex-column">
            <ul class="coffee-repair-prices__list list-unstyled mb-0" tabindex="0" aria-label="Поломки и ориентировочные цены">
                <?php foreach ($props['repairs'] as $repair): ?>
                    <li class="coffee-repair-card d-flex flex-column" data-coffee-repair-description="<?= e($repair['details']) ?>">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="coffee-repair-card__icon d-flex align-items-center justify-content-center" aria-hidden="true">
                                <img src="<?= e(coffee_asset('img/home/' . $repair['icon'])) ?>" width="19" height="19" alt="">
                            </span>
                            <p class="coffee-repair-card__price coffee-copy"><?= e($repair['price']) ?></p>
                        </div>
                        <h3 class="coffee-card-title"><?= e($repair['title']) ?></h3>
                        <div class="coffee-repair-card__links d-flex flex-wrap align-items-center">
                            <button class="coffee-copy d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="modal" data-bs-target="#price-form" aria-haspopup="dialog">
                                Узнать точную цену
                                <img src="<?= e(coffee_asset('img/home/repair-arrow.svg')) ?>" width="12" height="12" alt="">
                            </button>
                            <button class="coffee-repair-card__details coffee-card-copy" type="button" data-bs-toggle="modal" data-bs-target="#repair-details" aria-haspopup="dialog">Что&nbsp;входит в&nbsp;ремонт</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="coffee-repair-prices__note coffee-card-copy">*Цена за&nbsp;работу, детали оплачиваются отдельно по&nbsp;прайсу.</p>
        </div>
    </div>
</section>
<div class="modal fade coffee-repair-modal" id="repair-details" tabindex="-1" aria-labelledby="repair-details-title" aria-describedby="repair-details-copy">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content coffee-repair-modal__content">
            <h2 class="modal-title coffee-copy coffee-repair-modal__title" id="repair-details-title">Что&nbsp;входит в&nbsp;ремонт</h2>
            <button class="coffee-repair-modal__close d-flex align-items-center justify-content-center" type="button" data-bs-dismiss="modal" aria-label="Закрыть">
                <img src="<?= e(coffee_asset('img/home/repair-modal-close.svg')) ?>" width="16" height="16" alt="">
            </button>
            <p class="modal-body coffee-card-copy coffee-repair-modal__copy" id="repair-details-copy"></p>
        </div>
    </div>
</div>
