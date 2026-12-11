<?php
// Situation picker. Owner: Member 3.
// The age band comes from ?age=, or from the age of the user's first child, or defaults to 1-6.
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

$bands = guidance_bands();
$band_ids = array_column($bands, 'id');
$band = get_str('age');
$hint = 'اختاري الفئة الأقرب لعمر طفلك.';
if (!in_array($band, $band_ids, true)) {
    $band = '1-6';
    if ($is_logged_in) {
        $children = children_for_user((int) $current_user['id']);
        if ($children) {
            $months = age_in_months($children[0]['birth_date']);
            $band = guidance_band_of($months);
            $hint = 'اخترنا عمر ' . $children[0]['name'] . ' (' . format_age($months) . ')، ويمكنك تغييره.';
        }
    }
}
$situations = situations_all();

$page_title = 'الإرشاد حسب الموقف';
$page_css   = ['guidance.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">
    <header class="page-header">
      <h1>الإرشاد حسب الموقف</h1>
      <p class="lead">اختاري عمر الطفل ثم الموقف الذي تمرّين به، لتجدي إرشادًا مناسبًا وقوائم بعلامات الطوارئ والعلامات التي تستدعي زيارة الطبيب.</p>
    </header>

    <form class="form-group" action="situations.php" method="get">
      <label class="form-label" for="age-band">عمر الطفل</label>
      <div class="cluster">
        <select class="form-select" id="age-band" name="age" data-autosubmit>
          <?php foreach ($bands as $b): ?>
            <option value="<?= e($b['id']) ?>"<?= $b['id'] === $band ? ' selected' : '' ?>><?= e($b['label']) ?></option>
          <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn--outline" type="submit">تحديث</button></noscript>
      </div>
      <p class="form-hint"><?= e($hint) ?></p>
    </form>

    <div class="grid grid--3">
      <?php foreach ($situations as $s): ?>
        <article class="situation-card">
          <h2 class="situation-card__title"><?= e($s['title']) ?></h2>
          <p class="situation-card__text"><?= e($s['intro']) ?></p>
          <div class="situation-card__footer">
            <a class="btn btn--primary btn--sm" href="guidance.php?situation=<?= e(urlencode($s['slug'])) ?>&amp;age=<?= e(urlencode($band)) ?>">عرض الإرشاد</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
