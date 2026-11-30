<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 3:5103, 3:5178, 3:5253, 3:5403, 3:5555, 3:5786.
$cards = $props['cards'];
$groups = ['left' => array_slice($cards, 0, 2), 'right' => array_slice($cards, 2, 2), 'bottom' => array_slice($cards, 4)];
?>
<section class="coffee-section coffee-service-benefits" aria-label="Преимущества сервиса">
    <div class="container coffee-service-benefits__inner">
        <?php foreach ($groups as $position => $group): ?>
            <div class="coffee-service-benefits__group coffee-service-benefits__group--<?= e($position) ?>">
                <?php foreach ($group as $card): ?>
                    <?php coffee_render('ui/feature-card/feature-card', ['card' => $card]); ?>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <img class="coffee-service-benefits__scene" src="<?= e(coffee_asset('img/home/benefits-scene.webp')) ?>" width="1400" height="847" alt="" loading="lazy">
    </div>
</section>
