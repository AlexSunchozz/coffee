<?php
defined('COFFEE_PRIVATE') || exit;

$data = coffee_data('home');
$contact = ['site' => $props['site'], 'csrf' => $props['csrf']];

coffee_render('pages/home/hero/hero');
coffee_render('pages/home/brand-strip/brand-strip', ['logos' => $data['logos']]);
coffee_render('pages/home/service-types/service-types', ['cards' => $data['types']]);
coffee_render('pages/home/brands/brands', $data['brandTabs']);
coffee_render('pages/home/repair-prices/repair-prices', ['repairs' => $data['repairs']]);
coffee_render('pages/home/estimate/estimate', $contact);
coffee_render('pages/home/process/process', [
    'steps' => $data['steps'],
    'statistics' => $data['statistics'],
    'site' => $props['site'],
]);
coffee_render('pages/home/service-benefits/service-benefits', ['cards' => $data['benefits']]);
coffee_render('pages/home/business/business', [
    'cards' => $data['business'],
    'directions' => $data['businessDirections'],
]);
coffee_render('pages/home/team/team', ['team' => $data['team']]);
coffee_render('pages/home/reviews/reviews', ['reviews' => $data['reviews']]);
coffee_render('pages/home/courier/courier', $contact);
