<?php
defined('COFFEE_PRIVATE') || exit;
$site = coffee_data('site');
$isHome = $props['view'] === 'pages/home';
$legalDocument = $props['legalDocument'] ?? null;
$viewProps = ['site' => $site];
if ($isHome) {
    require_once COFFEE_PRIVATE . '/helpers/forms.php';
    $viewProps['csrf'] = coffee_form_token(true);
    header('Cache-Control: no-store');
}
if ($legalDocument !== null) {
    $viewProps['legalDocument'] = $legalDocument;
    $viewProps['title'] = $props['title'];
}
?>
<?php coffee_render('layout/head', ['title' => $props['title'], 'description' => $props['description'] ?? null]); ?>
<body>
<?php coffee_render('layout/header', ['site' => $site, 'contactModal' => $isHome]); ?>
<?php coffee_render('layout/header', ['site' => $site, 'contactModal' => $isHome, 'floating' => true]); ?>
<main id="main"<?= $isHome ? '' : ' class="container py-5"' ?>>
    <?php if (!$isHome && $legalDocument === null): ?>
        <h1><?= e($props['title']) ?></h1>
    <?php endif; ?>
    <?php coffee_render($props['view'], $viewProps); ?>
</main>
<?php coffee_render('layout/footer', ['site' => $site, 'contactModal' => $isHome]); ?>
<?php coffee_render('layout/menu', ['site' => $site, 'contactModal' => $isHome]); ?>
<div class="coffee-floating-panels is-fixed d-flex flex-wrap-reverse gap-3">
    <?php coffee_render('ui/cookie-notice/cookie-notice'); ?>
    <?php if ($isHome): ?>
        <?php coffee_render('ui/quick-estimate/quick-estimate', ['site' => $site]); ?>
    <?php endif; ?>
</div>
<?php if ($isHome): ?>
    <?php coffee_render('layout/home-forms', ['csrf' => $viewProps['csrf']]); ?>
<?php endif; ?>
<?php coffee_render('layout/scripts'); ?>
</body>
</html>
