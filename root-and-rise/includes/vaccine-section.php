<?php
/**
 * includes/vaccine-section.php
 * --------------------------------------------------------------------------
 * The vaccination tracker. Used by pages/vaccinations.php and by the child's
 * page (pages/child.php). Owner: Member 3.
 *
 * Needs: $child (row), $return_to (page to open after saving, or '').
 * Optional (only after a failed save): $vaccine_errors (vaccine_id => message),
 *                                      $vaccine_posted (vaccine_id => date typed).
 * The list adapts to the child's age: for an older child only the vaccines the
 * parent recorded are listed (see vaccine_rows() in models/vaccines.php).
 */
$vaccine_errors = $vaccine_errors ?? [];
$vaccine_posted = $vaccine_posted ?? null;
$return_to      = $return_to ?? '';

$v_months  = age_in_months($child['birth_date']);
$v_rows    = vaccine_rows($child);
$v_summary = vaccine_summary($child);
$v_sections = [
    ['kind' => 'due',      'title' => 'لم يُسجَّل بعد',           'hint' => 'تطعيمات حان موعدها حسب عمر الطفل، ولم تسجّلي أنه حصل عليها. حدّدي ما حصل عليه فعلًا.'],
    ['kind' => 'upcoming', 'title' => 'التطعيمات القادمة',        'hint' => 'تطعيمات لم يحن موعدها بعد.'],
    ['kind' => 'done',     'title' => 'التطعيمات التي حصل عليها', 'hint' => ''],
];
?>
<div class="stack" id="vaccine-tracker">
  <section class="vaccine-summary" aria-labelledby="vacc-summary-title">
    <h3 id="vacc-summary-title">ملخص التطعيمات</h3>
    <p><?= e($child['name']) ?>: سُجّل <?= (int) $v_summary['done'] ?> تطعيمًا<?= $v_summary['applies'] ? ' من ' . (int) $v_summary['total'] . ' في الجدول' : '' ?>.</p>
    <?php if ($v_summary['applies']): ?>
      <progress class="progress" max="<?= max(1, (int) $v_summary['total']) ?>" value="<?= (int) $v_summary['done'] ?>" aria-labelledby="vacc-summary-title"></progress>
    <?php endif; ?>
  </section>

  <?php if ($v_summary['applies']): ?>
    <div class="alert alert--warning" role="note">
      <p class="alert__title">تأكدي من الجدول المعتمد</p>
      <p>هذا الجدول مبني على الجدول القومي لوزارة الصحة والسكان المصرية، وقد يتغيّر. المرجع النهائي هو كارنيه تطعيمات طفلك أو الوحدة الصحية.</p>
    </div>
  <?php else: ?>
    <div class="alert alert--info" role="note">
      <p class="alert__title">لا توجد تطعيمات في الجدول لهذا العمر</p>
    </div>
  <?php endif; ?>

  <?php if (count($v_rows) === 0): ?>
    <div class="empty-state">
      <p class="empty-state__title">لا توجد تطعيمات مسجّلة</p>
      <p class="empty-state__text">لم تُسجَّل أي تطعيمات لهذا الطفل.</p>
    </div>
  <?php else: ?>
  <form class="stack" action="vaccinations.php?child=<?= (int) $child['id'] ?>" method="post" id="vaccine-form">
    <?= csrf_field() ?>
    <input type="hidden" name="child_id" value="<?= (int) $child['id'] ?>">
    <input type="hidden" name="return_to" value="<?= e($return_to) ?>">

    <?php foreach ($v_sections as $sec):
        $items = array_values(array_filter($v_rows, fn($r) => $r['kind'] === $sec['kind']));
    ?>
      <section class="vaccine-group">
        <h3 class="vaccine-group__title"><?= e($sec['title']) ?> (<?= count($items) ?>)</h3>
        <?php if ($sec['hint'] !== '' && $items): ?><p class="text-muted text-small"><?= e($sec['hint']) ?></p><?php endif; ?>
        <?php if (count($items) === 0): ?>
          <p class="text-muted"><?= $sec['kind'] === 'done' ? 'لم تُسجَّل أي تطعيمات بعد.' : 'لا توجد تطعيمات في هذه القائمة.' ?></p>
        <?php else: ?>
          <ul class="vaccine-list">
            <?php foreach ($items as $row):
                $v = $row['vaccine'];
                $vid = (int) $v['id'];
                $checked = $vaccine_posted !== null ? array_key_exists($vid, $vaccine_posted) : $row['kind'] === 'done';
                $date = $vaccine_posted !== null ? ($vaccine_posted[$vid] ?? '') : $row['date'];
                $verr = $vaccine_errors[$vid] ?? null;
            ?>
              <li class="vaccine vaccine--<?= e($row['kind']) ?>">
                <input class="vaccine__check" type="checkbox" id="vacc-<?= $vid ?>" name="vaccine[]" value="<?= $vid ?>"<?= $checked ? ' checked' : '' ?>>
                <div>
                  <label class="vaccine__name" for="vacc-<?= $vid ?>"><?= e($v['name']) ?></label>
                  <div class="vaccine__meta">
                    <span><?= e($v['age_label']) ?></span>
                    <span>يحمي من: <?= e($v['protects']) ?></span>
                    <?php if ($row['kind'] === 'done'): ?><span class="badge badge--sage">تم التطعيم</span>
                    <?php elseif ($row['kind'] === 'due'): ?><span class="badge badge--champagne">لم يُسجَّل بعد</span>
                    <?php else: ?><span class="badge">بعد <?= e(format_age((int) $v['age_months'] - $v_months)) ?></span><?php endif; ?>
                  </div>
                  <div class="vaccine__date" data-date-box>
                    <label class="vaccine__date-label" for="vacc-<?= $vid ?>-date">تاريخ التطعيم</label>
                    <input class="<?= input_class($verr) ?> vaccine__date-input" id="vacc-<?= $vid ?>-date" name="date_<?= $vid ?>" type="date" min="<?= e($child['birth_date']) ?>" max="<?= e(today_iso()) ?>" value="<?= e($date) ?>"<?= error_attrs('vacc-' . $vid . '-date', $verr) ?>>
                    <?= field_error('vacc-' . $vid . '-date', $verr) ?>
                    <?php if ($checked && $date === '' && !$verr): ?><span class="vaccine__hint">أدخلي التاريخ إن كنتِ تتذكرينه.</span><?php endif; ?>
                  </div>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>

    <div class="cluster">
      <button class="btn btn--primary" type="submit">حفظ التطعيمات</button>
    </div>
  </form>
  <?php endif; ?>
</div>
