<?php
defined('COFFEE_PRIVATE') || exit;
$card = $props['card'];
?>
<article class="coffee-feature-card<?= !empty($props['light']) ? ' coffee-feature-card--light' : '' ?> d-flex flex-column">
    <span class="coffee-feature-card__icon d-inline-flex align-items-center justify-content-center" aria-hidden="true">
        <img src="<?= e(coffee_asset('img/home/' . $card['icon'])) ?>" width="19" height="19" alt="">
    </span>
    <div class="coffee-feature-card__content d-flex flex-column">
        <h3 class="coffee-card-title"><?= e($card['title']) ?></h3>
        <p class="coffee-card-copy"><?= e($card['copy']) ?></p>
    </div>
</article>
