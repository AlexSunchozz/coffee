<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

return [
    '/' => [
        'title' => 'Ремонт кофемашин в Москве и МО. Выезд курьера в день заявки',
        'description' => 'Профессиональный ремонт кофемашин в Москве и МО за 2–3 дня. Бесплатный выезд курьера, согласование цены до начала работ и письменная гарантия до 2 лет',
        'view' => 'pages/home',
    ],
    '/privacy' => ['title' => 'Политика в отношении обработки персональных данных', 'view' => 'pages/legal/legal', 'legalDocument' => 'privacy'],
    '/consent' => ['title' => 'Согласие на обработку персональных данных', 'view' => 'pages/legal/legal', 'legalDocument' => 'consent'],
    '/cookie' => ['title' => 'Политика использования файлов cookie ООО «ПРОФИ»', 'view' => 'pages/legal/legal', 'legalDocument' => 'cookies'],
];
