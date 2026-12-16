<?php
$flash_message = flash_get();
if ($flash_message !== ''): ?>
<div class="alert alert--success no-print" role="status"><?= e($flash_message) ?></div>
<?php endif; ?>
