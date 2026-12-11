<?php
// Guidance details + warning-sign lists for ONE situation and ONE age band,
// from ?situation=sleep&age=1-6. Rule-based: it never says what the child "has". Owner: Member 3.
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/article-card.php';

$situation = situation_find(get_str('situation'));
$bands = guidance_bands();
$band_id = get_str('age');
if (!in_array($band_id, array_column($bands, 'id'), true)) {
    $band_id = '1-6';
}

if ($situation) {
    $band = array_values(array_filter($bands, fn($b) => $b['id'] === $band_id))[0];
    $data = guidance_for((int) $situation['id'], $band_id);
    $related = guidance_articles((int) $situation['id']);
    $sources = guidance_sources();
    $saved_ids = $is_logged_in ? saved_ids((int) $current_user['id']) : [];
    $return_to = 'guidance.php?situation=' . urlencode($situation['slug']) . '&age=' . urlencode($band_id);
} else {
    http_response_code(404);
}

$page_title = $situation ? $situation['title'] : 'الموقف غير موجود';
$page_css   = ['library.css', 'guidance.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';

// A card with a heading and a bullet list
function guidance_list_card(string $modifier, string $title, array $items): void { ?>
  <section class="guidance-card guidance-card--<?= e($modifier) ?>">
    <h3 class="guidance-card__title"><?= e($title) ?></h3>
    <ul class="guidance-card__list"><?php foreach ($items as $text): ?><li><?= e($text) ?></li><?php endforeach; ?></ul>
  </section>
<?php }

function guidance_signs_card(string $modifier, string $title, string $instruction, array $items): void { ?>
  <section class="signs signs--<?= e($modifier) ?>">
    <h3 class="signs__title"><?= e($title) ?></h3>
    <p class="signs__text"><?= e($instruction) ?></p>
    <ul class="signs__list"><?php foreach ($items as $text): ?><li><?= e($text) ?></li><?php endforeach; ?></ul>
  </section>
<?php } ?>

<main id="main">
  <div class="container section stack">
  <?php if (!$situation): ?>
    <div class="empty-state">
      <p class="empty-state__title">الموقف غير موجود</p>
      <p class="empty-state__text">اختاري موقفًا من القائمة.</p>
      <a class="btn btn--primary" href="situations.php">كل المواقف</a>
    </div>
  <?php else: ?>
    <nav class="breadcrumb" aria-label="مسار الصفحة">
      <ol class="breadcrumb__list">
        <li><a href="situations.php?age=<?= e(urlencode($band_id)) ?>">الإرشاد</a></li>
        <li aria-current="page"><?= e($situation['title']) ?></li>
      </ol>
    </nav>

    <header class="page-header">
      <h1><?= e($situation['title']) ?></h1>
      <p class="lead">الإرشاد للعمر: <?= e($band['label']) ?></p>
    </header>

    <form class="form-group" action="guidance.php" method="get">
      <input type="hidden" name="situation" value="<?= e($situation['slug']) ?>">
      <label class="form-label" for="band-select">عمر الطفل</label>
      <div class="cluster">
        <select class="form-select" id="band-select" name="age" data-autosubmit>
          <?php foreach ($bands as $b): ?>
            <option value="<?= e($b['id']) ?>"<?= $b['id'] === $band_id ? ' selected' : '' ?>><?= e($b['label']) ?></option>
          <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn--outline" type="submit">تحديث</button></noscript>
      </div>
    </form>

    <div class="guidance-grid">
      <?php guidance_list_card('normal', 'غالبًا ما يكون طبيعيًا', $data['normal']); ?>
      <?php guidance_list_card('do', 'ما يمكنك فعله', $data['do']); ?>
      <?php guidance_list_card('avoid', 'ما ينبغي تجنّبه', $data['avoid']); ?>
    </div>

    <section class="stack" aria-labelledby="signs-title">
      <h2 id="signs-title">علامات تستدعي الانتباه</h2>
      <div class="signs-grid">
        <?php guidance_signs_card('emergency', 'علامات الطوارئ', 'إذا لاحظتِ أيًّا من هذه العلامات فاتصلي بالإسعاف (123) أو توجهي إلى أقرب طوارئ فورًا.', $data['emergency']); ?>
        <?php guidance_signs_card('doctor', 'علامات تستدعي زيارة الطبيب', 'إذا لاحظتِ أيًّا من هذه العلامات فحدّدي موعدًا مع طبيب الأطفال في أقرب وقت.', $data['see_doctor']); ?>
      </div>
    </section>

    <?php if ($related): ?>
      <section class="stack" aria-labelledby="related-title">
        <h2 id="related-title">مقالات قد تفيدك</h2>
        <div class="grid grid--3">
          <?php foreach ($related as $a): render_article_card($a, $saved_ids, $is_logged_in, $return_to); endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <div class="page-actions">
      <?php if ($is_logged_in): ?><a class="btn btn--secondary" href="medical-report.php">تجهيز التقرير الطبي</a><?php endif; ?>
      <a class="btn btn--outline" href="situations.php?age=<?= e(urlencode($band_id)) ?>">موقف آخر</a>
    </div>

    <section class="stack" aria-labelledby="sources-title">
      <h2 id="sources-title">المصادر</h2>
      <ul class="link-list">
        <?php foreach ($sources as $s): ?>
          <li><a href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($s['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
