<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 1:957.
$site = $props['site'];
?>
<aside class="coffee-quick-estimate" aria-label="Быстрая оценка ремонта" data-coffee-quick-estimate hidden>
    <?php coffee_render('ui/action/action', [
        'label' => 'Узнать предварительную стоимость',
        'nowrap' => true,
        'variant' => 'accent',
        'modal' => '#price-form',
    ]); ?>
    <div class="coffee-quick-estimate__contacts d-flex flex-wrap justify-content-center align-items-center">
        <a class="coffee-quick-estimate__phone" href="tel:<?= e($site['phone']) ?>"><?= e($site['phoneLabel']) ?></a>
        <?php coffee_render('ui/messengers/messengers', ['variant' => 'quick-estimate']); ?>
    </div>
</aside>
