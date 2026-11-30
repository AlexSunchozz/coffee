<?php
defined('COFFEE_PRIVATE') || exit;
$id = $props['id'];
$narrow = $props['narrow'] ?? false;
?>
<div class="modal fade coffee-form-dialog<?= $narrow ? ' coffee-form-dialog--narrow' : '' ?>" id="<?= e($id) ?>" tabindex="-1" aria-labelledby="<?= e($id) ?>-title" aria-describedby="<?= e($id) ?>-lead">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content coffee-form-dialog__content">
            <button class="coffee-form-dialog__close d-flex align-items-center justify-content-center" type="button" data-bs-dismiss="modal" aria-label="Закрыть">
                <img src="<?= e(coffee_asset('img/coffee/form-modal-close.svg')) ?>" width="26" height="26" alt="">
            </button>
            <div class="modal-body coffee-form-dialog__body d-flex flex-column">
                <h2 class="coffee-form-dialog__title" id="<?= e($id) ?>-title">
                    <?php if (isset($props['firstLine'])): ?>
                        <?= e($props['firstLine']) ?><br>
                    <?php endif; ?>
                    <?= e($props['title']) ?> <em><?= e($props['accent']) ?></em>
                </h2>
                <p class="coffee-form-dialog__lead" id="<?= e($id) ?>-lead"><?= e($props['lead']) ?></p>
                <?php coffee_render('ui/form/form', [
                    'type' => $props['type'],
                    'csrf' => $props['csrf'],
                    'submitLabel' => $props['submitLabel'],
                    'inDialog' => true,
                    'messengers' => true,
                    'closeModal' => $props['closeModal'] ?? false,
                ]); ?>
            </div>
        </div>
    </div>
</div>
