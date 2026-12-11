<?php
/**
 * includes/flash.php
 * --------------------------------------------------------------------------
 * Prints the one-time message saved with flash_set() (for example "تم الحفظ.").
 * Include it at the top of a page's main content.
 */
$flash_message = flash_get();
if ($flash_message !== ''): ?>
<div class="alert alert--success no-print" role="status"><?= e($flash_message) ?></div>
<?php endif; ?>
