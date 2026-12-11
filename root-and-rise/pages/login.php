<?php
// Login page. Owner: Member 1.
$base   = '../';
$access = 'guest';
require __DIR__ . '/../includes/bootstrap.php';

$email = '';
$errors = [];

if (is_post()) {
    csrf_check();
    $email = strtolower(post_str('email'));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'اكتبي بريدًا إلكترونيًا صحيحًا.';
    }
    if ($password === '') {
        $errors['password'] = 'اكتبي كلمة المرور.';
    }
    if (!$errors) {
        $user = user_find_by_email($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            login_user((int) $user['id']);
            redirect('dashboard.php');
        }
        $errors['form'] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
    }
}

$page_title = 'تسجيل الدخول';
$page_css   = ['auth.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container auth">
    <div class="auth__card">
      <div class="auth__head">
        <img class="auth__logo" src="../img/logo-mark.png" alt="" width="60" height="56">
        <h1>مرحبًا بعودتك</h1>
        <p class="text-muted">سجّلي الدخول لمتابعة أطفالك من حيث توقفتِ.</p>
      </div>

      <?php if (isset($errors['form'])): ?>
        <div class="alert alert--danger" role="alert"><?= e($errors['form']) ?></div>
      <?php endif; ?>

      <form class="stack" action="login.php" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label form-label--required" for="login-email">البريد الإلكتروني</label>
          <input class="<?= input_class($errors['email'] ?? null) ?>" id="login-email" name="email" type="email" autocomplete="email" placeholder="name@example.com" value="<?= e($email) ?>"<?= error_attrs('login-email', $errors['email'] ?? null) ?> required>
          <?= field_error('login-email', $errors['email'] ?? null) ?>
        </div>
        <div class="form-group">
          <label class="form-label form-label--required" for="login-password">كلمة المرور</label>
          <input class="<?= input_class($errors['password'] ?? null) ?>" id="login-password" name="password" type="password" autocomplete="current-password"<?= error_attrs('login-password', $errors['password'] ?? null) ?> required>
          <?= field_error('login-password', $errors['password'] ?? null) ?>
        </div>
        <button class="btn btn--primary btn--block" type="submit">تسجيل الدخول</button>
      </form>

      <p class="auth__foot">ليس لديك حساب؟ <a class="link-block" href="register.php">إنشاء حساب</a></p>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
