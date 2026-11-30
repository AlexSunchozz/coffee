<?php
defined('COFFEE_PRIVATE') || exit;
// Figma: 1:978.
?>
<aside class="coffee-cookie-notice" aria-label="Файлы cookie" data-coffee-cookie-notice hidden>
    <p class="coffee-cookie-notice__text coffee-body">Продолжая пользоваться сайтом, вы&nbsp;принимаете политику в&nbsp;отношении&nbsp;<a href="<?= e(coffee_url('cookie')) ?>">файлов куки (cookies).</a></p>
    <?php coffee_render('ui/action/action', ['label' => 'Хорошо', 'variant' => 'accent', 'type' => 'button']); ?>
</aside>
