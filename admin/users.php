<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    if ($userId && (int) $userId !== (int) $_SESSION['user_id']) {
        $imageStmt = $pdo->prepare('SELECT image_path FROM recipes WHERE user_id = ?');
        $imageStmt->execute([$userId]);
        $imagePaths = $imageStmt->fetchAll(PDO::FETCH_COLUMN);
        $delete = $pdo->prepare('DELETE FROM users WHERE user_id = ?');
        $delete->execute([$userId]);
        if ($delete->rowCount() > 0) {
            foreach ($imagePaths as $imagePath) {
                delete_recipe_image($imagePath);
            }
        }
    }
    redirect('/RecipeSharing/admin/users.php');
}
$users = $pdo->query('SELECT u.*, COUNT(DISTINCT r.recipe_id) recipe_count, COUNT(DISTINCT f.fav_id) favourite_count FROM users u LEFT JOIN recipes r ON r.user_id=u.user_id LEFT JOIN favourites f ON f.user_id=u.user_id GROUP BY u.user_id ORDER BY u.user_id DESC')->fetchAll();
$pageTitle = 'Manage Users';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="d-flex justify-content-between mb-4"><h1 class="h2 fw-bold section-title">Manage users</h1><a class="btn btn-outline-success" href="/RecipeSharing/admin/dashboard.php">Dashboard</a></div>
  <div class="table-wrap table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Recipes</th><th>Favourites</th><th>Joined</th><th></th></tr></thead><tbody>
    <?php foreach ($users as $user): ?><tr><td><strong><?= e($user['username']) ?></strong></td><td><?= e($user['email']) ?></td><td><span class="badge text-bg-light"><?= e($user['role']) ?></span></td><td><?= (int) $user['recipe_count'] ?></td><td><?= (int) $user['favourite_count'] ?></td><td><?= e(date('M j, Y', strtotime($user['created_at']))) ?></td><td class="text-end"><?php if ((int) $user['user_id'] !== (int) $_SESSION['user_id']): ?><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="user_id" value="<?= (int) $user['user_id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Delete this user and their content?" type="submit">Delete</button></form><?php endif; ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
