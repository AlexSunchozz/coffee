<?php defined('COFFEE_PRIVATE') || exit; ?>
<a class="coffee-contact-link d-inline-flex align-items-center justify-content-center" href="<?= e($props['href'] ?? coffee_url('#contacts')) ?>"<?php if (isset($props['modal'])): ?> data-bs-toggle="modal" data-bs-target="<?= e($props['modal']) ?>" aria-haspopup="dialog"<?php endif; ?>>Связаться</a>
