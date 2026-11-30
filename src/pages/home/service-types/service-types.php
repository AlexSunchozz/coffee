<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 2:722, 2:995, 2:1237, 2:1552, 2:2019, 2:758.
?>
<section class="coffee-section coffee-service-types" aria-labelledby="service-types-title">
    <div class="container coffee-service-types__inner d-flex flex-column">
        <?php coffee_render('ui/section-heading/section-heading', [
            'id' => 'service-types-title',
            'title' => 'Ремонтируем кофемашины',
            'accent' => 'для дома, офиса и кофейни',
        ]); ?>
        <ul class="coffee-service-types__list list-unstyled mb-0" tabindex="0" aria-label="Типы кофемашин">
            <?php foreach ($props['cards'] as $card): ?>
                <li class="coffee-service-types__item">
                    <div class="coffee-service-types__photo">
                        <img class="d-block" src="<?= e(coffee_asset('img/home/' . $card['image'])) ?>" width="960" height="<?= e($card['imageHeight']) ?>" alt="" loading="lazy">
                        <span class="coffee-service-types__icon d-inline-flex align-items-center justify-content-center" aria-hidden="true">
                            <img src="<?= e(coffee_asset('img/home/' . $card['icon'])) ?>" width="19" height="19" alt="">
                        </span>
                    </div>
                    <div class="coffee-service-types__body d-flex flex-column">
                        <h3 class="coffee-card-title"><?= e($card['title']) ?></h3>
                        <p class="coffee-card-copy"><?= e($card['copy']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
