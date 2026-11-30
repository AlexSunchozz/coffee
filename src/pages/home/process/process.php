<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 3:4562, 3:4652, 3:4711, 3:4829, 3:4890, 3:4951.
$copyBreaks = [
    'always' => '<br>',
    'word' => '<wbr>',
    'xl' => '<br class="d-none d-xl-inline">',
    'xl-only' => '<br class="d-none d-xl-inline d-xxl-none">',
    'xxl' => '<br class="d-none d-xxl-inline">',
];
?>
<section class="coffee-section coffee-process" id="process" aria-labelledby="process-title">
    <div class="container coffee-process__inner d-flex flex-column">
        <?php coffee_render('ui/section-heading/section-heading', [
            'id' => 'process-title',
            'title' => 'Заберем сегодня, согласуем цену ',
            'accent' => 'и вернем через 2-3 дня',
            'left' => true,
        ]); ?>
        <ol class="coffee-process__steps list-unstyled mb-0 pe-xxl-3" tabindex="0" aria-label="Этапы ремонта">
            <?php foreach ($props['steps'] as $step): ?>
                <li class="coffee-process__step d-flex flex-column">
                    <span class="coffee-process__number coffee-card-title d-inline-flex align-items-center justify-content-center" aria-hidden="true"><?= e($step['number']) ?></span>
                    <span class="coffee-process__line" aria-hidden="true">
                        <img src="<?= e(coffee_asset('img/home/' . $step['line'])) ?>" width="240" height="7" alt="">
                    </span>
                    <div class="coffee-process__text d-flex flex-column">
                        <h3 class="coffee-card-title"><?= e($step['title']) ?></h3>
                        <p class="coffee-card-copy coffee-process__copy"><?php
                            foreach ($step['copy'] as $part) {
                                echo $copyBreaks[$part['break'] ?? ''] ?? '';
                                $text = e($part['text']);
                                echo empty($part['strong']) ? $text : '<strong>' . $text . '</strong>';
                            }
                        ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
        <div class="coffee-process__banner d-flex flex-column justify-content-between">
            <picture class="coffee-process__photo">
                <source media="(width < 576px)" srcset="<?= e(coffee_asset('img/home/process-van-mobile.webp')) ?>" width="620" height="761">
                <img src="<?= e(coffee_asset('img/home/process-van.webp')) ?>" width="1920" height="707" alt="" loading="lazy">
            </picture>
            <dl class="coffee-process__statistics d-flex flex-wrap mb-0">
                <?php foreach ($props['statistics'] as [$number, $label]): ?>
                    <div class="d-flex flex-column gap-2">
                        <dt class="coffee-copy"><?= e($label) ?></dt>
                        <dd class="coffee-statistic mb-0 order-first"><?= e($number) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
            <a class="coffee-process__courier d-inline-flex align-items-center" href="#courier" data-bs-toggle="modal" data-bs-target="#courier-form" aria-haspopup="dialog">
                <span class="coffee-process__phone-icon d-inline-flex align-items-center justify-content-center" aria-hidden="true">
                    <img src="<?= e(coffee_asset('img/home/process-phone.svg')) ?>" width="14" height="14" alt="">
                </span>
                <span class="d-flex flex-column">
                    <span class="coffee-process__courier-label coffee-cta">Вызвать курьера</span>
                    <span class="coffee-process__phone"><?= e($props['site']['phoneLabel']) ?></span>
                </span>
            </a>
        </div>
    </div>
</section>
