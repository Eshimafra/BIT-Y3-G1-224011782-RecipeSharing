<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';
if (is_logged_in()) {
    redirect($_SESSION['role'] === 'admin'
        ? '/RecipeSharing/admin/dashboard.php'
        : '/RecipeSharing/user/dashboard.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        redirect($user['role'] === 'admin'
            ? '/RecipeSharing/admin/dashboard.php'
            : '/RecipeSharing/user/dashboard.php');
    }
    $error = 'Incorrect email or password.';
}

$pageTitle = 'Login';
$openModal = 'loginModal';
require __DIR__ . '/includes/header.php';
?>
<main class="container flex-grow-1">
  <div class="card auth-card">
    <div class="card-body p-4 p-md-5">
      <h1 class="h3 fw-bold text-center">Welcome back</h1>
      <p class="text-center text-secondary mb-4">Log in to continue cooking with FlavorShare.</p>
      <?php if ($message = flash('success')): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
      <?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input class="form-control" id="email" name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-4">
          <label class="form-label" for="password">Password</label>
          <input class="form-control" id="password" name="password" type="password" required>
        </div>
        <button class="btn btn-success w-100" type="submit">Log in</button>
      </form>
      <div class="demo-credentials mt-4 p-3 rounded">
        <div class="d-flex align-items-center mb-2">
          <i class="bi bi-person-badge text-success me-2"></i>
          <strong>Demo accounts</strong>
        </div>
        <div class="small mb-1"><span class="text-secondary">Administrator:</span> <code>admin@recipes.local</code></div>
        <div class="small mb-1"><span class="text-secondary">User:</span> <code>martha@recipes.local</code></div>
        <div class="small mb-1"><span class="text-secondary">User:</span> <code>daniel@recipes.local</code></div>
        <div class="small"><span class="text-secondary">Password:</span> <code>Password123!</code></div>
      </div>
      <p class="text-center mt-4 mb-0">New here? <a href="/RecipeSharing/register.php">Create an account</a></p>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
