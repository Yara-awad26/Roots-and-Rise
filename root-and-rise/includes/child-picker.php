<?php
/**
 * includes/child-picker.php
 * --------------------------------------------------------------------------
 * The "which child?" bar used on every page that works on ONE child
 * (vaccinations, growth, medical report). Each child is a link to the same
 * page with ?child=ID.
 * Owner: Member 1.
 *
 * Needs (set by the page): $children (the user's children) and $child (the selected one).
 */
$children = $children ?? [];
$child    = $child ?? null;
$self     = basename($_SERVER['PHP_SELF']);
?>
<nav class="child-picker no-print" aria-label="اختيار الطفل">
  <span class="form-label">الطفل:</span>
  <?php foreach ($children as $c): ?>
    <a class="chip" href="<?= e($self) ?>?child=<?= (int) $c['id'] ?>"<?= $child && (int) $c['id'] === (int) $child['id'] ? ' aria-current="true"' : '' ?>><?= e($c['name']) ?></a>
  <?php endforeach; ?>
  <?php if ($child): ?>
    <span class="child-picker__age">العمر: <?= e(format_age(age_in_months($child['birth_date']))) ?></span>
  <?php endif; ?>
  <a class="btn btn--outline btn--sm" href="<?= e($base) ?>pages/dashboard.php">أطفالي</a>
</nav>
