<?php
defined('COFFEE_PRIVATE') || exit;
if (empty(coffee_data('site')['showMessengers'])) {
    return;
}

$variant = $props['variant'] ?? 'plain';
$iconSuffix = match ($variant) {
    'form' => '-hover',
    'dialog', 'quick-estimate' => '-accent',
    default => '',
};
// Figma: 2:442 и 2:449. У hover-версий свой цвет отдельных слоёв SVG.
$icons = [
    'MAX' => [['max', 21, 21], ['max-detail', 720, 720]],
    'Telegram' => [['telegram', 24, 24]],
    'WhatsApp' => [['whatsapp', 20, 20]],
];
if (isset($props['channels'])) {
    $icons = array_intersect_key($icons, array_flip($props['channels']));
}
?>
<ul class="coffee-messengers coffee-messengers--<?= e($variant) ?> list-unstyled d-flex align-items-center mb-0" aria-label="Мессенджеры">
    <?php foreach ($icons as $label => $layers): ?>
        <li class="coffee-messengers__icon">
            <?php foreach ($layers as $index => [$name, $width, $height]): ?>
                <img class="coffee-messengers__<?= e($name) ?><?= $iconSuffix === '' ? ' coffee-messengers__default' : '' ?>" src="<?= e(coffee_asset('img/coffee/' . $name . $iconSuffix . '.svg')) ?>" width="<?= e($width) ?>" height="<?= e($height) ?>" alt="<?= e($index === 0 ? $label : '') ?>">
                <?php if ($iconSuffix === ''): ?>
                    <img class="coffee-messengers__<?= e($name) ?> coffee-messengers__hover" src="<?= e(coffee_asset("img/coffee/$name-hover.svg")) ?>" width="<?= e($width) ?>" height="<?= e($height) ?>" alt="">
                <?php endif; ?>
            <?php endforeach; ?>
        </li>
    <?php endforeach; ?>
</ul>
