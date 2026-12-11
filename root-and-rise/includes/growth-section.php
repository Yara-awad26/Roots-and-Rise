<?php
/**
 * includes/growth-section.php
 * --------------------------------------------------------------------------
 * The growth tracker. Used by pages/growth.php and by the child's page
 * (pages/child.php). Owner: Member 3.
 * Numbers only: the page never says whether a measurement is good or bad.
 *
 * Needs: $child (row), $return_to.
 * Optional: $g_edit (the measurement being edited, or null), $g_values and
 *           $g_errors (after a failed save).
 * Head circumference is only asked for young children (growth_shows_head()).
 */
$g_edit    = $g_edit ?? null;
$g_values  = $g_values ?? ($g_edit ? [
    'measured_at' => $g_edit['measured_at'], 'weight_kg' => num($g_edit['weight_kg']),
    'height_cm' => num($g_edit['height_cm']), 'head_cm' => $g_edit['head_cm'] === null ? '' : num($g_edit['head_cm']),
] : ['measured_at' => '', 'weight_kg' => '', 'height_cm' => '', 'head_cm' => '']);
$g_errors  = $g_errors ?? [];
$return_to = $return_to ?? '';

$g_rows  = growth_list((int) $child['id']);
$g_last  = $g_rows ? $g_rows[count($g_rows) - 1] : null;
$g_head  = growth_shows_head($child);
$g_stats = ['weight_kg' => ['الوزن', 'كجم'], 'height_cm' => ['الطول', 'سم']];
if ($g_head) {
    $g_stats['head_cm'] = ['محيط الرأس', 'سم'];
}
?>
<div class="growth-layout" id="growth-tracker">

  <form class="growth-form" action="growth.php?child=<?= (int) $child['id'] ?>" method="post" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="child_id" value="<?= (int) $child['id'] ?>">
    <input type="hidden" name="return_to" value="<?= e($return_to) ?>">
    <?php if ($g_edit): ?><input type="hidden" name="record_id" value="<?= (int) $g_edit['id'] ?>"><?php endif; ?>

    <h3><?= $g_edit ? 'تعديل القياس' : 'قياس جديد' ?></h3>
    <div class="form-group">
      <label class="form-label form-label--required" for="g-date">تاريخ القياس</label>
      <input class="<?= input_class($g_errors['measured_at'] ?? null) ?>" id="g-date" name="measured_at" type="date" min="<?= e($child['birth_date']) ?>" max="<?= e(today_iso()) ?>" value="<?= e($g_values['measured_at']) ?>"<?= error_attrs('g-date', $g_errors['measured_at'] ?? null) ?> required>
      <?= field_error('g-date', $g_errors['measured_at'] ?? null) ?>
    </div>
    <div class="form-group">
      <label class="form-label form-label--required" for="g-weight">الوزن (كجم)</label>
      <input class="<?= input_class($g_errors['weight_kg'] ?? null) ?>" id="g-weight" name="weight_kg" type="number" step="0.01" min="0.5" max="150" inputmode="decimal" value="<?= e($g_values['weight_kg']) ?>"<?= error_attrs('g-weight', $g_errors['weight_kg'] ?? null) ?> required>
      <?= field_error('g-weight', $g_errors['weight_kg'] ?? null) ?>
    </div>
    <div class="form-group">
      <label class="form-label form-label--required" for="g-height">الطول (سم)</label>
      <input class="<?= input_class($g_errors['height_cm'] ?? null) ?>" id="g-height" name="height_cm" type="number" step="0.1" min="30" max="220" inputmode="decimal" value="<?= e($g_values['height_cm']) ?>"<?= error_attrs('g-height', $g_errors['height_cm'] ?? null) ?> required>
      <?= field_error('g-height', $g_errors['height_cm'] ?? null) ?>
    </div>
    <?php if ($g_head): ?>
    <div class="form-group">
      <label class="form-label" for="g-head">محيط الرأس (سم) — اختياري</label>
      <input class="<?= input_class($g_errors['head_cm'] ?? null) ?>" id="g-head" name="head_cm" type="number" step="0.1" min="20" max="70" inputmode="decimal" value="<?= e($g_values['head_cm']) ?>"<?= error_attrs('g-head', $g_errors['head_cm'] ?? null) ?>>
      <?= field_error('g-head', $g_errors['head_cm'] ?? null) ?>
    </div>
    <?php endif; ?>
    <div class="cluster">
      <button class="btn btn--primary" type="submit"><?= $g_edit ? 'حفظ التعديل' : 'حفظ القياس' ?></button>
      <?php if ($g_edit): ?><a class="btn btn--outline" href="growth.php?child=<?= (int) $child['id'] ?>">إلغاء التعديل</a><?php endif; ?>
    </div>
  </form>

  <div class="stack">
    <section class="stack" aria-labelledby="latest-title">
      <h3 id="latest-title">آخر قياس</h3>
      <div class="growth-latest">
        <?php if (!$g_last): ?>
          <p class="text-muted">لا توجد قياسات بعد. سجّلي أول قياس.</p>
        <?php else: ?>
          <?php foreach ($g_stats as $key => [$label, $unit]): ?>
            <div class="stat">
              <span class="stat__label"><?= e($label) ?></span>
              <span class="stat__value"><?= $g_last[$key] === null ? '—' : e(num($g_last[$key]) . ' ' . $unit) ?></span>
            </div>
          <?php endforeach; ?>
          <p class="text-small text-muted">بتاريخ <?= e(format_date($g_last['measured_at'])) ?></p>
        <?php endif; ?>
      </div>
    </section>

    <section class="stack" aria-labelledby="table-title">
      <h3 id="table-title">جميع القياسات</h3>
      <?php if (count($g_rows) === 0): ?>
        <div class="empty-state">
          <p class="empty-state__title">لا توجد قياسات بعد</p>
          <p class="empty-state__text">استخدمي النموذج لتسجيل أول قياس.</p>
        </div>
      <?php else: ?>
        <div class="table-wrap" tabindex="0" role="region" aria-label="جدول قياسات النمو">
          <table class="table">
            <thead>
              <tr>
                <th scope="col">التاريخ</th><th scope="col">الوزن</th><th scope="col">الفرق</th>
                <th scope="col">الطول</th><th scope="col">الفرق</th>
                <?php if ($g_head): ?><th scope="col">محيط الرأس</th><?php endif; ?>
                <th scope="col"><span class="sr-only">إجراءات</span></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($g_rows as $i => $r): $prev = $g_rows[$i - 1] ?? null; ?>
                <tr>
                  <td><?= e(format_date($r['measured_at'])) ?></td>
                  <td><?= e(num($r['weight_kg']) . ' كجم') ?></td>
                  <td><?= e($prev ? growth_diff($r['weight_kg'], $prev['weight_kg'], 'كجم') : '—') ?></td>
                  <td><?= e(num($r['height_cm']) . ' سم') ?></td>
                  <td><?= e($prev ? growth_diff($r['height_cm'], $prev['height_cm'], 'سم') : '—') ?></td>
                  <?php if ($g_head): ?><td><?= $r['head_cm'] === null ? '—' : e(num($r['head_cm']) . ' سم') ?></td><?php endif; ?>
                  <td>
                    <div class="table__actions">
                      <a class="btn btn--outline btn--sm" href="growth.php?child=<?= (int) $child['id'] ?>&amp;edit=<?= (int) $r['id'] ?>" aria-label="تعديل قياس <?= e(format_date($r['measured_at'])) ?>">تعديل</a>
                      <form class="inline-form" action="growth.php?child=<?= (int) $child['id'] ?>" method="post" data-confirm="هل تريدين حذف هذا القياس؟">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="child_id" value="<?= (int) $child['id'] ?>">
                        <input type="hidden" name="record_id" value="<?= (int) $r['id'] ?>">
                        <input type="hidden" name="return_to" value="<?= e($return_to) ?>">
                        <button class="btn btn--outline btn--sm" type="submit" aria-label="حذف قياس <?= e(format_date($r['measured_at'])) ?>">حذف</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>
</div>
