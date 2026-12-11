<?php
// Vaccination tracker for one child. Owner: Member 3.
// It also receives the vaccine form of the child's page (pages/child.php).
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/article-card.php';

$user_id = (int) $current_user['id'];
$vaccine_errors = [];
$vaccine_posted = null;

if (is_post()) {
    csrf_check();
    $child = child_find((int) post_str('child_id'), $user_id);
    if (!$child) {
        redirect('dashboard.php');
    }
    // Nothing is invented: only ticked vaccines are saved, with the date the parent typed (it may stay empty)
    [$records, $vaccine_errors] = vaccine_parse_post($child['birth_date'], false);
    if (!$vaccine_errors) {
        vaccine_record_save((int) $child['id'], $records);
        flash_set('تم حفظ التطعيمات.');
        redirect(safe_return_to(post_str('return_to'), 'vaccinations.php?child=' . (int) $child['id']));
    }
    $vaccine_posted = [];
    foreach ((array) ($_POST['vaccine'] ?? []) as $vid) {
        $vaccine_posted[(int) $vid] = post_str('date_' . (int) $vid);
    }
    $children = children_for_user($user_id);
} else {
    $children = children_for_user($user_id);
    $child = child_selected($children);
}
$return_to = '';

$page_title   = 'متابعة التطعيمات';
$page_css     = ['tracker.css'];
$page_scripts = ['vaccine-tracker.js'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">

    <header class="page-header">
      <h1>متابعة التطعيمات</h1>
      <p class="lead">سجّلي التطعيمات التي حصل عليها طفلك وتواريخها، وتعرّفي على التطعيمات القادمة.</p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>
    <?php if ($vaccine_errors): ?>
      <div class="alert alert--danger" role="alert">لم يُحفظ شيء. راجعي التواريخ المحدّدة بالأحمر ثم أعيدي المحاولة.</div>
    <?php endif; ?>

    <?php if (!$child): ?>
      <div class="empty-state">
        <p class="empty-state__title">لا يوجد أطفال بعد</p>
        <p class="empty-state__text">أضيفي طفلك لتتابعي تطعيماته.</p>
        <a class="btn btn--primary" href="child-form.php">إضافة طفل</a>
      </div>
    <?php else: ?>
      <?php include __DIR__ . '/../includes/child-picker.php'; ?>
      <?php include __DIR__ . '/../includes/vaccine-section.php'; ?>
    <?php endif; ?>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>

    <p class="text-small text-muted">المصدر: <a class="link-block" href="https://www.mohp.gov.eg/" target="_blank" rel="noopener noreferrer">وزارة الصحة والسكان المصرية</a>، ومنظمة الصحة العالمية (إقليم شرق المتوسط).</p>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
