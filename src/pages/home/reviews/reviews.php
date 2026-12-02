<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 4:3, 4:32, 4:85, 4:137, 4:293, 4:345.
?>
<section class="coffee-section coffee-reviews" id="reviews" aria-labelledby="reviews-title" data-coffee-reviews>
    <div class="container coffee-reviews__inner">
        <?php coffee_render('ui/section-heading/section-heading', [
            'id' => 'reviews-title',
            'title' => 'Истории ремонта: как возвращаем к работе',
            'accent' => 'домашние и корпоративные кофемашины',
            'left' => true,
        ]); ?>
        <div class="coffee-reviews__track swiper" tabindex="0" role="group" aria-label="Отзывы о ремонте" data-coffee-reviews-track>
            <ul class="coffee-reviews__list swiper-wrapper list-unstyled mb-0" id="reviews-list" role="list">
                <?php foreach ($props['reviews'] as $review): ?>
                    <li class="coffee-review-card swiper-slide d-flex flex-column">
                        <div class="d-flex flex-wrap">
                            <span class="coffee-review-card__label coffee-review-caption"><?= e($review['name']) ?></span>
                            <?php if (!empty($review['example'])): ?>
                                <span class="coffee-review-card__label coffee-review-caption">Пример отзыва</span>
                            <?php else: ?>
                                <time class="coffee-review-card__label coffee-review-caption" datetime="<?= e($review['iso']) ?>"><?= e($review['date']) ?></time>
                            <?php endif; ?>
                        </div>
                        <blockquote class="coffee-card-copy mb-0"><?= e($review['copy']) ?></blockquote>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="coffee-reviews__controls d-flex">
            <button class="coffee-reviews__arrow d-flex align-items-center justify-content-center" type="button" aria-controls="reviews-list" aria-label="Предыдущий отзыв" aria-disabled="true" data-coffee-reviews-prev>
                <img src="<?= e(coffee_asset('img/home/review-arrow.svg')) ?>" width="19" height="19" alt="">
            </button>
            <button class="coffee-reviews__arrow d-flex align-items-center justify-content-center" type="button" aria-controls="reviews-list" aria-label="Следующий отзыв" data-coffee-reviews-next>
                <img src="<?= e(coffee_asset('img/home/review-arrow.svg')) ?>" width="19" height="19" alt="">
            </button>
        </div>
    </div>
</section>
