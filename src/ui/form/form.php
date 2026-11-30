<?php
defined('COFFEE_PRIVATE') || exit;

require_once COFFEE_PRIVATE . '/helpers/forms.php';
$schemas = require COFFEE_PRIVATE . '/config/forms.php';
$type = $props['type'];
$schema = $schemas[$type] ?? throw new InvalidArgumentException('Unknown form type');
$csrf = $props['csrf'] ?? coffee_form_token(true);
$requestId = bin2hex(random_bytes(16));
$consentId = 'consent-' . $requestId;
$inDialog = $props['inDialog'] ?? false;
?>
<form class="coffee-form coffee-form--<?= e($type) ?><?= $inDialog ? ' coffee-form--dialog' : '' ?>" action="<?= e(coffee_url('api/send.php')) ?>" method="post" data-coffee-form <?= empty($props['closeModal']) ? '' : 'data-coffee-close-modal' ?>>
    <input type="hidden" name="type" value="<?= e($type) ?>">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="request_id" value="<?= e($requestId) ?>">
    <div hidden>
        <label>Оставьте пустым <input name="website" tabindex="-1" autocomplete="off"></label>
    </div>
    <div class="coffee-form__fields">
        <?php foreach ($schema['fields'] as $name => $field): ?>
            <?php if (isset($field['options'])): ?>
                <fieldset class="coffee-form__choice d-flex">
                    <legend class="visually-hidden"><?= e($field['label']) ?></legend>
                    <?php foreach ($field['options'] as $value => $label): ?>
                        <label class="coffee-form__option d-flex align-items-center">
                            <input type="radio" name="<?= e($name) ?>" value="<?= e($value) ?>"<?= $value === array_key_first($field['options']) ? ' checked' : '' ?> required>
                            <span><?= e($label) ?></span>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php else: ?>
                <label class="coffee-form__field<?= empty($field['half']) ? '' : ' coffee-form__field--half' ?>">
                    <span<?= isset($field['placeholder']) ? ' class="visually-hidden"' : '' ?>><?= e($field['label']) ?></span>
                    <?php if ($field['type'] === 'textarea'): ?>
                        <textarea name="<?= e($name) ?>" rows="1" maxlength="<?= e($field['max']) ?>" placeholder="<?= e($field['placeholder'] ?? '') ?>"<?= $field['required'] ? ' required' : '' ?>></textarea>
                    <?php else: ?>
                        <input type="<?= e($field['type']) ?>" name="<?= e($name) ?>" maxlength="<?= e($field['max']) ?>" placeholder="<?= e($field['placeholder'] ?? '') ?>"<?= isset($field['autocomplete']) ? ' autocomplete="' . e($field['autocomplete']) . '"' : '' ?><?= $field['required'] ? ' required' : '' ?>>
                    <?php endif; ?>
                </label>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <div class="coffee-form__actions d-flex">
        <?php coffee_render('ui/action/action', ['label' => $props['submitLabel'], 'variant' => 'accent']); ?>
        <?php if ($schema['consent']): ?>
            <div class="coffee-form__consent">
                <div class="coffee-form__consent-row d-flex align-items-center">
                    <input class="coffee-form__checkbox" id="<?= e($consentId) ?>" type="checkbox" name="consent" value="1" aria-labelledby="<?= e($consentId) ?>-text" required>
                    <span id="<?= e($consentId) ?>-text">
                        <label for="<?= e($consentId) ?>">Даю</label>
                        <a href="<?= e(coffee_url('consent')) ?>" target="_blank" rel="noopener" aria-description="Откроется в новой вкладке">согласие на&nbsp;обработку персональных данных</a>
                        <label for="<?= e($consentId) ?>">в&nbsp;соответствии с&nbsp;</label><a href="<?= e(coffee_url('privacy')) ?>" target="_blank" rel="noopener" aria-description="Откроется в новой вкладке">политикой конфиденциальности</a>
                    </span>
                </div>
            </div>
        <?php endif; ?>
        <?php if (!empty($props['messengers'])) coffee_render('ui/messengers/messengers', [
            'variant' => $inDialog ? 'dialog' : 'form',
            'channels' => $type === 'estimate' ? ['MAX', 'Telegram'] : null,
        ]); ?>
    </div>
    <p class="coffee-form__status" role="status" aria-live="polite" data-coffee-form-status></p>
</form>
