<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect($_SESSION['role'] === 'admin'
        ? '/RecipeSharing/admin/dashboard.php'
        : '/RecipeSharing/user/dashboard.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
        $errors[] = 'Username must be 3–50 characters and use letters, numbers, dots, underscores or hyphen.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if (!hash_equals($password, $confirm)) {
        $errors[] = 'Password confirmation does not match.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE username = ? OR email = ?');
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $errors[] = 'That username or email is already registered.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, "user")');
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Registration successful. You can now log in.');
            redirect('/RecipeSharing/login.php');
        }
    }
}

$pageTitle = 'Register';
$openModal = 'registerModal';
require __DIR__ . '/includes/header.php';
?>
<main class="container flex-grow-1">
  <div class="card auth-card">
    <div class="card-body p-4 p-md-5">
      <h1 class="h3 fw-bold text-center">Create your account</h1>
      <p class="text-center text-secondary mb-4">Join the FlavorShare cooking community.</p>
      <?php if ($errors): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="username">Username</label>
          <input class="form-control" id="username" name="username" maxlength="50" required value="<?= e($_POST['username'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input class="form-control" id="email" name="email" type="email" maxlength="191" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Password</label>
          <input class="form-control" id="password" name="password" type="password" minlength="8" required>
        </div>
        <div class="mb-4">
          <label class="form-label" for="confirm_password">Confirm password</label>
          <input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="8" required>
        </div>
        <button class="btn btn-success w-100" type="submit">Create account</button>
      </form>
      <p class="text-center mt-4 mb-0">Already a member? <a href="/RecipeSharing/login.php">Log in</a></p>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
