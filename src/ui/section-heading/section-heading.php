<?php defined('COFFEE_PRIVATE') || exit; ?>
<div class="coffee-section-heading<?= !empty($props['left']) ? ' coffee-section-heading--left' : '' ?><?= !empty($props['light']) ? ' coffee-section-heading--light' : '' ?> d-flex flex-column">
    <h2 class="coffee-section-heading__title coffee-section-title" id="<?= e($props['id']) ?>">
        <?= e($props['title']) ?> <em><?= e($props['accent']) ?></em>
    </h2>
    <?php if (!empty($props['lead'])): ?>
        <p class="coffee-section-heading__lead <?= !empty($props['plain']) ? 'coffee-lead-plain' : 'coffee-lead' ?>"><?= e($props['lead']) ?></p>
    <?php endif; ?>
</div>
