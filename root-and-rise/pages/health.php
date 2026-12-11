<?php
// "صحتك": the mother section. Three pages: pregnancy, after birth, hospital bag. Owner: Member 3.
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$user_id = (int) $current_user['id'];
$pregnancy = pregnancy_active($user_id);
$info = $pregnancy ? pregnancy_info($pregnancy['due_date']) : null;

$page_title = 'صحتك';
$page_css   = ['dashboard.css', 'mother.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">

    <header class="page-header">
      <h1>صحتك</h1>
      <p class="lead">قسم خاص بكِ: من الحمل حتى ما بعد الولادة. صحتك مهمة لطفلك ولكِ.</p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <ul class="quick-links">
      <li>
        <a class="quick-link" href="pregnancy.php">
          <span class="quick-link__title">حملي</span>
          <span class="quick-link__text"><?= $info
              ? 'أنتِ في الأسبوع ' . (int) $info['week'] . ' من الحمل. تابعي زياراتك وعلامات التنبيه.'
              : 'أدخلي موعد الولادة المتوقع لتعرفي أسبوع حملك ونصائح كل مرحلة.' ?></span>
        </a>
      </li>
      <li>
        <a class="quick-link" href="postpartum.php">
          <span class="quick-link__title">بعد الولادة</span>
          <span class="quick-link__text">التعافي، والرضاعة، والصحة النفسية للأم، ومتى تطلبين المساعدة.</span>
        </a>
      </li>
      <li>
        <a class="quick-link" href="hospital-bag.php">
          <span class="quick-link__title">شنطة المستشفى</span>
          <span class="quick-link__text">قائمة بما تجهّزينه للولادة، وحدّدي ما انتهيتِ منه.</span>
        </a>
      </li>
    </ul>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
