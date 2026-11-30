<?php
defined('COFFEE_PRIVATE') || exit;

// Figma: 1:924, 1:986, 1:1019.
$csrf = $props['csrf'];
coffee_render('ui/form-dialog/form-dialog', [
    'id' => 'courier-form',
    'type' => 'courier_callback',
    'csrf' => $csrf,
    'title' => 'Вызов курьера',
    'accent' => 'за наш счет',
    'lead' => 'Перезвоним за 10 минут, обсудим поломку и согласуем удобное время приезда курьера по Москве или МО',
    'submitLabel' => 'Вызвать курьера',
    'narrow' => true,
]);
coffee_render('ui/form-dialog/form-dialog', [
    'id' => 'price-form',
    'type' => 'price_callback',
    'csrf' => $csrf,
    'firstLine' => 'Вернем кофемашину',
    'title' => 'в рабочий строй',
    'accent' => 'за 2–3 дня',
    'lead' => "Перезвоним за 10 минут, обсудим поломку\nи назовем предварительную стоимость ремонта",
    'submitLabel' => 'Узнать стоимость ремонта',
]);
coffee_render('ui/form-dialog/form-dialog', [
    'id' => 'business-form',
    'type' => 'business',
    'csrf' => $csrf,
    'firstLine' => 'Расчет стоимости',
    'title' => 'ремонта',
    'accent' => 'для компаний',
    'lead' => 'Подготовим индивидуальное коммерческое предложение, рассчитаем стоимость ремонта и ответим на вопросы по согласованию договора',
    'submitLabel' => 'Получить расчет',
    'closeModal' => true,
]);
