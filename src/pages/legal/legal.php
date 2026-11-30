<?php
defined('COFFEE_PRIVATE') || exit;

$blocks = coffee_data('legal/' . $props['legalDocument']);
$siteUrl = 'https://profi.kofeservis-msk.ru';
$email = $props['site']['email'];
$references = [
    $siteUrl . '/privacy' => coffee_url('privacy'),
    'profi.kofeservis-msk.ru/cookie' => coffee_url('cookie'),
    $siteUrl => coffee_url(),
    $email => 'mailto:' . $email,
];
$anchors = [];
foreach ($references as $label => $href) {
    $anchors[e($label)] = '<a href="' . e($href) . '">' . e($label) . '</a>';
}
$legalText = static fn (string $text): string => strtr(e($text), $anchors);
?>
<article class="col-lg-10 col-xl-8 mx-auto d-flex flex-column gap-3" aria-labelledby="legal-title">
    <h1 class="coffee-section-title mb-2" id="legal-title"><?= e($props['title']) ?></h1>
    <?php foreach ($blocks as $block): ?>
        <?php if ($block['type'] === 'heading'): ?>
            <h2 class="coffee-card-title mt-2"><?= e($block['text']) ?></h2>
        <?php elseif ($block['type'] === 'paragraph'): ?>
            <p><?= $legalText($block['text']) ?></p>
        <?php elseif ($block['type'] === 'list'): ?>
            <ul class="mb-0">
                <?php foreach ($block['items'] as $item): ?>
                    <li><?= $legalText($item) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php elseif ($block['type'] === 'definitions'): ?>
            <dl class="d-flex flex-column gap-2 mb-0">
                <?php foreach ($block['items'] as $item): ?>
                    <div>
                        <dt><?= e($item['label']) ?></dt>
                        <dd class="mb-0">
                            <?php if (isset($item['items'])): ?>
                                <ul class="mb-0">
                                    <?php foreach ($item['items'] as $value): ?>
                                        <li><?= $legalText($value) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <?= $legalText($item['text']) ?>
                            <?php endif; ?>
                        </dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    <?php endforeach; ?>
</article>
