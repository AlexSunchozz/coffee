<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

$callbackFields = [
    'name' => ['type' => 'text', 'max' => 120, 'required' => false, 'label' => 'Имя', 'placeholder' => 'Имя', 'autocomplete' => 'name'],
    'phone' => ['type' => 'tel', 'max' => 32, 'required' => true, 'label' => 'Телефон', 'placeholder' => 'Телефон*', 'autocomplete' => 'tel'],
];

return [
    'estimate' => [
        'subject' => 'Предварительная оценка ремонта',
        'consent' => true,
        'fields' => [
            'setting' => ['type' => 'text', 'max' => 16, 'required' => true, 'label' => 'Где используется кофемашина',
                'options' => ['home' => 'Дома (для себя и семьи)', 'business' => 'В бизнесе (офис или заведение)']],
            'brand' => ['type' => 'text', 'max' => 120, 'required' => true, 'label' => 'Бренд кофемашины', 'placeholder' => 'Бренд кофемашины'],
            'problem' => ['type' => 'text', 'max' => 1000, 'required' => true, 'label' => 'Проблема', 'placeholder' => 'Опишите проблему'],
            'name' => ['type' => 'text', 'max' => 120, 'required' => false, 'label' => 'Имя', 'placeholder' => 'Имя', 'half' => true, 'autocomplete' => 'name'],
            'phone' => ['type' => 'tel', 'max' => 32, 'required' => true, 'label' => 'Телефон', 'placeholder' => 'Телефон*', 'half' => true, 'autocomplete' => 'tel'],
        ],
    ],
    'courier' => [
        'subject' => 'Вызов курьера Coffee',
        'consent' => true,
        'fields' => [
            'name' => ['type' => 'text', 'max' => 120, 'required' => true, 'label' => 'Имя', 'placeholder' => 'Имя', 'autocomplete' => 'name'],
            'phone' => ['type' => 'tel', 'max' => 32, 'required' => true, 'label' => 'Телефон', 'placeholder' => 'Телефон', 'autocomplete' => 'tel'],
        ],
    ],
    'courier_callback' => [
        'subject' => 'Вызов курьера Coffee',
        'consent' => true,
        'fields' => $callbackFields,
    ],
    'price_callback' => [
        'subject' => 'Запрос стоимости ремонта Coffee',
        'consent' => true,
        'fields' => $callbackFields,
    ],
    'business' => [
        'subject' => 'Расчёт ремонта для компании Coffee',
        'consent' => true,
        'fields' => $callbackFields,
    ],
    'contact' => [
        'subject' => 'Сообщение с сайта Coffee',
        'consent' => true,
        'fields' => [
            'name' => ['type' => 'text', 'max' => 120, 'required' => true, 'label' => 'Имя'],
            'email' => ['type' => 'email', 'max' => 254, 'required' => true, 'label' => 'Электронная почта'],
            'message' => ['type' => 'textarea', 'max' => 1000, 'required' => true, 'label' => 'Сообщение'],
        ],
    ],
];
