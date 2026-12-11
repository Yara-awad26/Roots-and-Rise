<?php
// Register page. Owner: Member 1.
$base   = '../';
$access = 'guest';
require __DIR__ . '/../includes/bootstrap.php';

$values = ['full_name' => '', 'email' => ''];
$errors = [];

if (is_post()) {
    csrf_check();
    $values['full_name'] = post_str('full_name');
    $values['email'] = strtolower(post_str('email'));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if ($values['full_name'] === '' || mb_strlen($values['full_name']) > 100) {
        $errors['full_name'] = 'اكتبي اسمك (حتى 100 حرف).';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email']) > 190) {
        $errors['email'] = 'اكتبي بريدًا إلكترونيًا صحيحًا.';
    } elseif (user_find_by_email($values['email'])) {
        $errors['email'] = 'هذا البريد مسجّل من قبل. جرّبي تسجيل الدخول.';
    }
    if (mb_strlen($password) < 8) {
        $errors['password'] = 'يجب ألا تقل كلمة المرور عن 8 أحرف.';
    }
    if ($confirm !== $password) {
        $errors['password_confirm'] = 'كلمتا المرور غير متطابقتين.';
    }

    if (!$errors) {
        try {
            $userId = user_create($values['full_name'], $values['email'], $password);
        } catch (PDOException $error) {
            // two people registering the same email at the same moment
            $userId = 0;
            $errors['email'] = 'هذا البريد مسجّل من قبل. جرّبي تسجيل الدخول.';
        }
        if ($userId > 0) {
            login_user($userId);
            redirect('dashboard.php');
        }
    }
}

$page_title = 'إنشاء حساب';
$page_css   = ['auth.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container auth">
    <div class="auth__card">
      <div class="auth__head">
        <img class="auth__logo" src="../img/logo-mark.png" alt="" width="60" height="56">
        <h1>إنشاء حساب</h1>
        <p class="text-muted">نطلب أقل قدر ممكن من البيانات.</p>
      </div>

      <form class="stack" action="register.php" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label form-label--required" for="reg-name">الاسم</label>
          <input class="<?= input_class($errors['full_name'] ?? null) ?>" id="reg-name" name="full_name" type="text" maxlength="100" autocomplete="name" value="<?= e($values['full_name']) ?>"<?= error_attrs('reg-name', $errors['full_name'] ?? null) ?> required>
          <?= field_error('reg-name', $errors['full_name'] ?? null) ?>
        </div>
        <div class="form-group">
          <label class="form-label form-label--required" for="reg-email">البريد الإلكتروني</label>
          <input class="<?= input_class($errors['email'] ?? null) ?>" id="reg-email" name="email" type="email" maxlength="190" autocomplete="email" placeholder="name@example.com" value="<?= e($values['email']) ?>"<?= error_attrs('reg-email', $errors['email'] ?? null) ?> required>
          <?= field_error('reg-email', $errors['email'] ?? null) ?>
        </div>
        <div class="form-group">
          <label class="form-label form-label--required" for="reg-password">كلمة المرور</label>
          <input class="<?= input_class($errors['password'] ?? null) ?>" id="reg-password" name="password" type="password" autocomplete="new-password" aria-describedby="reg-password-hint<?= isset($errors['password']) ? ' reg-password-error' : '' ?>" required>
          <p class="form-hint" id="reg-password-hint">8 أحرف على الأقل.</p>
          <?= field_error('reg-password', $errors['password'] ?? null) ?>
        </div>
        <div class="form-group">
          <label class="form-label form-label--required" for="reg-confirm">تأكيد كلمة المرور</label>
          <input class="<?= input_class($errors['password_confirm'] ?? null) ?>" id="reg-confirm" name="password_confirm" type="password" autocomplete="new-password"<?= error_attrs('reg-confirm', $errors['password_confirm'] ?? null) ?> required>
          <?= field_error('reg-confirm', $errors['password_confirm'] ?? null) ?>
        </div>
        <button class="btn btn--primary btn--block" type="submit">إنشاء الحساب</button>
      </form>

      <p class="auth__foot">لديك حساب بالفعل؟ <a class="link-block" href="login.php">تسجيل الدخول</a></p>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
