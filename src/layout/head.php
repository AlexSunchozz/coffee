<?php defined('COFFEE_PRIVATE') || exit; ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($props['title']) ?></title>
    <?php if (!empty($props['description'])): ?>
        <meta name="description" content="<?= e($props['description']) ?>">
    <?php endif; ?>
    <?php // Figma: 44:9. ?>
    <link rel="icon" type="image/svg+xml" href="<?= e(coffee_asset('img/coffee/favicon.svg')) ?>">
    <link rel="manifest" href="<?= e(coffee_asset('site.webmanifest')) ?>">
    <link rel="stylesheet" href="<?= e(coffee_asset('css/vendor.css')) ?>">
    <link rel="stylesheet" href="<?= e(coffee_asset('css/template_styles.css')) ?>">
</head>
