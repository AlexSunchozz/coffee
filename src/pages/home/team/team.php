<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 3:6345, 3:6296, 3:6516, 3:6550, 3:6822, 3:6992.
?>
<section class="coffee-section coffee-team" id="team" aria-labelledby="team-title">
    <div class="container coffee-team__inner d-flex flex-column">
        <?php coffee_render('ui/section-heading/section-heading', [
            'id' => 'team-title',
            'title' => 'Кто будет чинить',
            'accent' => 'вашу кофемашину',
            'lead' => 'Диагностируем и ремонтируем технику на профильных стендах в собственном сервисном центре.',
            'plain' => true,
        ]); ?>
        <ul class="coffee-team__list list-unstyled mb-0" tabindex="0" aria-label="Мастера сервиса">
            <?php foreach ($props['team'] as $person): ?>
                <li class="coffee-team__card">
                    <img src="<?= e(coffee_asset('img/home/' . $person['image'])) ?>" width="960" height="720" alt="" loading="lazy">
                    <div class="coffee-team__body d-flex flex-column">
                        <div class="coffee-team__identity d-flex flex-column">
                            <h3 class="coffee-card-title"><?= e($person['name']) ?></h3>
                            <p class="coffee-role-caption"><?= e($person['role']) ?></p>
                        </div>
                        <blockquote class="coffee-card-copy mb-0"><?= e($person['quote']) ?></blockquote>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
