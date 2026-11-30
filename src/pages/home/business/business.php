<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 3:5882, 3:5942, 3:6002, 3:6062, 3:6122, 3:6182. Форма: 1:1019.
?>
<section class="coffee-section coffee-business" id="business" aria-labelledby="business-title">
    <span class="coffee-business__art coffee-business__art--portafilter" aria-hidden="true">
        <img src="<?= e(coffee_asset('img/home/business-portafilter.webp')) ?>" width="780" height="520" alt="" loading="lazy">
    </span>
    <span class="coffee-business__art coffee-business__art--beans" aria-hidden="true">
        <img src="<?= e(coffee_asset('img/home/business-beans.webp')) ?>" width="620" height="930" alt="" loading="lazy">
    </span>
    <div class="container coffee-business__inner d-flex flex-column">
        <?php coffee_render('ui/section-heading/section-heading', [
            'id' => 'business-title',
            'title' => 'Обслуживание кофемашин',
            'accent' => 'для офисов и кафе',
            'light' => true,
        ]); ?>
        <div class="coffee-business__content d-flex flex-column">
            <div class="coffee-business__cards">
                <?php foreach ($props['cards'] as $card): ?>
                    <?php coffee_render('ui/feature-card/feature-card', ['card' => $card, 'light' => true]); ?>
                <?php endforeach; ?>
            </div>
            <div class="coffee-business__cta d-flex flex-column flex-lg-row justify-content-lg-between">
                <div class="coffee-business__directions d-flex flex-column">
                    <h3 class="coffee-card-title">Работаем со&nbsp;всеми направлениями:</h3>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($props['directions'] as $item): ?>
                            <li class="d-flex coffee-card-copy">
                                <span class="coffee-business__direction-icon d-flex align-items-center justify-content-center" aria-hidden="true">
                                    <img src="<?= e(coffee_asset('img/home/' . $item['icon'])) ?>" width="19" height="19" alt="">
                                </span>
                                <?= e($item['title']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="coffee-business__action d-flex flex-column">
                    <?php coffee_render('ui/action/action', [
                        'label' => 'Запросить расчет для компании',
                        'nowrap' => true,
                        'modal' => '#business-form',
                    ]); ?>
                    <p class="coffee-copy">Ответим на&nbsp;вопросы и&nbsp;подготовим КП</p>
                </div>
            </div>
        </div>
    </div>
</section>
