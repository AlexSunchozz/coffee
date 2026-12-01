<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 2:2059, 2:2141, 2:2223, 2:2305, 2:2387, 2:2476.
// Logo rows: 65:393, 65:428, 61:277, 61:296.
$categories = [
    'home' => 'Домашние',
    'office' => 'Для офиса',
    'cafe' => 'Для кофейни',
    'grinders' => 'Кофемолки',
];
$firstCategory = array_key_first($categories);
?>
<section class="coffee-section coffee-brands" id="brands" aria-labelledby="brands-title">
    <div class="container coffee-brands__header d-flex flex-column align-items-center">
        <?php coffee_render('ui/section-heading/section-heading', [
            'id' => 'brands-title',
            'title' => 'Ремонтируем все типы кофемашин',
            'accent' => 'и любые бренды',
        ]); ?>
        <div class="coffee-brands__tabs nav d-flex flex-wrap justify-content-center" role="tablist" aria-label="Категории техники">
            <?php foreach ($categories as $key => $label): ?>
                <button class="coffee-brands__tab<?= $key === $firstCategory ? ' active' : '' ?>" type="button" id="brand-tab-<?= e($key) ?>" role="tab" data-bs-toggle="tab" data-bs-target="#brand-panel-<?= e($key) ?>" aria-controls="brand-panel-<?= e($key) ?>" aria-selected="<?= $key === $firstCategory ? 'true' : 'false' ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="coffee-brands__media">
        <div class="tab-content">
            <?php foreach (array_keys($categories) as $key): ?>
                <?php
                $imagePrefix = "img/home/brands/$key/brand-coffee-machine-1-";
                $rows = array_filter($props['rowsByCategory'][$key] ?? $props['defaultRows']);
                $singleRow = count($rows) === 1;
                ?>
                <div class="tab-pane<?= $key === $firstCategory ? ' active' : '' ?>" role="tabpanel" id="brand-panel-<?= e($key) ?>" aria-labelledby="brand-tab-<?= e($key) ?>" tabindex="0">
                    <div class="coffee-brands__logos<?= $singleRow ? ' coffee-brands__logos--single' : '' ?> d-flex flex-column" aria-hidden="true">
                        <?php foreach ($rows as $row): ?>
                            <?php
                            // Fill short rows before doubling the sequence for the animation.
                            $row = array_merge(...array_fill(0, (int) ceil(8 / count($row)), $row));
                            ?>
                            <div class="coffee-brands__row d-flex align-items-center">
                                <?php foreach ([...$row, ...$row] as $logo): ?>
                                    <span class="coffee-brands__logo d-flex align-items-center justify-content-center" data-brand-logo="<?= e($logo) ?>">
                                        <img src="<?= e(coffee_asset('img/home/' . $logo)) ?>" alt="">
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <picture>
                        <source media="(min-width: 992px)" srcset="<?= e(coffee_asset($imagePrefix . 'desktop.webp')) ?>" width="1880" height="1056">
                        <source media="(min-width: 768px)" srcset="<?= e(coffee_asset($imagePrefix . 'tablet.webp')) ?>" width="1440" height="808">
                        <source media="(min-width: 576px)" srcset="<?= e(coffee_asset($imagePrefix . 'mobile.webp')) ?>" width="1088" height="612">
                        <img class="coffee-brands__machine" src="<?= e(coffee_asset($imagePrefix . 'mobile-small.webp')) ?>" width="656" height="368" alt="Кофейная станция с эспрессо-машиной" loading="lazy">
                    </picture>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
