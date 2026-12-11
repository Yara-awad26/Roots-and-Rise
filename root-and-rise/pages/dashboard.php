<?php
// Home page of a logged-in user: the list of their children. Owner: Member 1.
// "عرض لوحة الطفل" opens pages/child.php?id=...
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$user_id = (int) $current_user['id'];

// Delete a child (POST + CSRF + the child must belong to this user)
if (is_post()) {
    csrf_check();
    $child = child_find((int) post_str('child_id'), $user_id);
    if ($child && post_str('action') === 'delete') {
        child_delete((int) $child['id'], $user_id);
        flash_set('تم حذف ' . $child['name'] . ' وجميع بياناته.');
    }
    redirect('dashboard.php');
}

$children = children_for_user($user_id);

$page_title = 'الرئيسية';
$page_css   = ['dashboard.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">

    <header class="page-header">
      <h1>مرحبًا بكِ، <?= e($current_user['full_name']) ?></h1>
      <p class="lead">تابعي صحة أطفالك ونموّهم من مكان واحد.</p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <div class="home-bar">
      <h2 class="home-bar__title">أطفالي</h2>
      <a class="btn btn--primary" href="child-form.php">إضافة طفل</a>
    </div>

    <?php if (count($children) === 0): ?>
      <div class="empty-state">
        <p class="empty-state__title">لم تُضيفي أي طفل بعد</p>
        <p class="empty-state__text">أضيفي طفلك الأول لتبدئي المتابعة. وإن كنتِ حاملًا فتجدين ما يفيدك في قسم «صحتك».</p>
        <a class="btn btn--primary" href="child-form.php">إضافة طفل</a>
      </div>
    <?php else: ?>
    <div class="grid grid--3">
      <?php foreach ($children as $child):
          $months = age_in_months($child['birth_date']);
          $vacc = vaccine_summary($child);
          $growth = growth_latest((int) $child['id']);
      ?>
        <article class="child-card">
          <h3 class="child-card__name"><?= e($child['name']) ?></h3>
          <dl class="child-card__meta">
            <div><dt>العمر:</dt><dd><?= e(format_age($months)) ?></dd></div>
            <div><dt>فصيلة الدم:</dt><dd><?= e($child['blood_type'] ?: 'غير معروفة') ?></dd></div>
            <?php if ($vacc['applies']): ?>
              <div><dt>التطعيم القادم:</dt><dd><?= $vacc['next']
                  ? e($vacc['next']['name'] . ' (بعد ' . format_age($vacc['next_in']) . ')')
                  : 'لا توجد تطعيمات قادمة في الجدول' ?></dd></div>
            <?php endif; ?>
            <div><dt>آخر قياس:</dt><dd><?= $growth ? e(num($growth['height_cm']) . ' سم · ' . num($growth['weight_kg']) . ' كجم') : 'لا توجد قياسات' ?></dd></div>
          </dl>
          <div class="child-card__actions">
            <a class="btn btn--primary btn--sm" href="child.php?id=<?= (int) $child['id'] ?>" aria-label="عرض لوحة الطفل <?= e($child['name']) ?>">عرض لوحة الطفل</a>
            <form class="inline-form" action="dashboard.php" method="post" data-confirm="هل تريدين حذف <?= e($child['name']) ?>؟ ستُحذف جميع بياناته.">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="child_id" value="<?= (int) $child['id'] ?>">
              <button class="btn btn--outline btn--sm" type="submit" aria-label="حذف <?= e($child['name']) ?>">حذف</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
