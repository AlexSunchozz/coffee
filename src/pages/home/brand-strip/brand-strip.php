<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 2:516, 2:903, 2:1145, 2:1385, 2:1927, 2:609.
?>
<section class="coffee-section coffee-brand-strip" aria-label="Бренды кофемашин">
    <div class="coffee-brand-strip__track d-flex">
        <?php for ($copy = 0; $copy < 2; $copy++): ?>
            <ul class="coffee-brand-strip__list d-flex align-items-center list-unstyled mb-0"<?= $copy ? ' aria-hidden="true"' : '' ?>>
                <?php foreach ($props['logos'] as $logo): ?>
                    <?php $slug = pathinfo($logo['image'], PATHINFO_FILENAME); ?>
                    <li class="coffee-brand-strip__item coffee-brand-strip__item--<?= e($slug) ?>">
                        <img src="<?= e(coffee_asset('img/home/' . $logo['image'])) ?>" width="<?= e((int) round($logo['width'])) ?>" height="<?= e((int) round($logo['height'])) ?>" alt="<?= e($copy ? '' : $logo['label']) ?>">
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endfor; ?>
    </div>
</section>
