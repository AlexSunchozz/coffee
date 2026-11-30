<?php
defined('COFFEE_PRIVATE') || exit;
$modal = $props['modal'] ?? null;
$isLink = isset($props['href']);
$type = $modal ? 'button' : ($props['type'] ?? 'submit');
$variant = $props['variant'] ?? 'light';
$class = 'coffee-action coffee-action--' . $variant . ' d-inline-flex align-items-center justify-content-between';
?>
<?php if ($isLink): ?>
    <a class="<?= e($class) ?>" href="<?= e($props['href']) ?>">
<?php else: ?>
    <button class="<?= e($class) ?>" type="<?= e($type) ?>"<?= $modal ? ' data-bs-toggle="modal" data-bs-target="' . e($modal) . '" aria-haspopup="dialog"' : '' ?>>
<?php endif; ?>
    <span<?= !empty($props['nowrap']) ? ' class="text-nowrap"' : '' ?>><?= e($props['label']) ?></span>
    <span class="coffee-action__arrow d-flex align-items-center justify-content-center" aria-hidden="true">
        <span class="coffee-action__arrow-icon"></span>
    </span>
<?php if ($isLink): ?>
    </a>
<?php else: ?>
    </button>
<?php endif; ?>
