<?php
// "شنطة المستشفى": a checklist saved per user. Owner: Member 3.
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$user_id = (int) $current_user['id'];

if (is_post()) {
    csrf_check();
    bag_save($user_id, (array) ($_POST['items'] ?? []));
    flash_set('تم حفظ القائمة.');
    redirect('hospital-bag.php');
}

$items = bag_items_all();
$ticked = bag_ticked($user_id);
$categories = bag_categories();

$page_title = 'شنطة المستشفى';
$page_css   = ['mother.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container container--narrow section stack">

    <nav class="breadcrumb" aria-label="مسار الصفحة">
      <ol class="breadcrumb__list">
        <li><a href="health.php">صحتك</a></li>
        <li aria-current="page">شنطة المستشفى</li>
      </ol>
    </nav>

    <header class="page-header">
      <h1>شنطة المستشفى</h1>
      <p class="lead">حدّدي ما جهّزتِه بالفعل، وأضيفي إليه ما يطلبه طبيبك أو المستشفى.</p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <p class="text-muted" aria-live="polite">جهّزتِ <?= count($ticked) ?> من <?= count($items) ?>.</p>

    <form class="stack" action="hospital-bag.php" method="post">
      <?= csrf_field() ?>
      <?php foreach ($categories as $cat => $label): ?>
        <fieldset class="form-fieldset">
          <legend class="form-legend"><?= e($label) ?></legend>
          <?php foreach ($items as $item): if ($item['category'] !== $cat) { continue; } ?>
            <label class="form-check">
              <input type="checkbox" name="items[]" value="<?= (int) $item['id'] ?>"<?= in_array((int) $item['id'], $ticked, true) ? ' checked' : '' ?>>
              <?= e($item['name']) ?>
            </label>
          <?php endforeach; ?>
        </fieldset>
      <?php endforeach; ?>
      <div class="cluster">
        <button class="btn btn--primary" type="submit">حفظ القائمة</button>
        <a class="btn btn--outline" href="health.php">رجوع</a>
      </div>
    </form>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
