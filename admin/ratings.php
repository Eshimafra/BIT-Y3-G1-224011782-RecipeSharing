<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $ratingId = filter_input(INPUT_POST, 'rating_id', FILTER_VALIDATE_INT);
    $delete = $pdo->prepare('DELETE FROM ratings WHERE rating_id = ?');
    $delete->execute([$ratingId]);
    redirect('/RecipeSharing/admin/ratings.php');
}
$ratings = $pdo->query('SELECT rt.*, u.username, r.title FROM ratings rt JOIN users u ON u.user_id=rt.user_id JOIN recipes r ON r.recipe_id=rt.recipe_id ORDER BY rt.rating_id DESC')->fetchAll();
$pageTitle = 'Manage Ratings';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 fw-bold section-title">Manage ratings and comments</h1><a class="btn btn-outline-success" href="/RecipeSharing/admin/dashboard.php">Dashboard</a></div>
  <?php if (!$ratings): ?><div class="card soft-card p-5 text-center text-secondary">No ratings have been submitted.</div><?php else: ?>
  <div class="table-wrap table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Recipe</th><th>User</th><th>Rating</th><th>Comment</th><th></th></tr></thead><tbody>
    <?php foreach ($ratings as $rating): ?><tr><td><strong><?= e($rating['title']) ?></strong></td><td><?= e($rating['username']) ?></td><td><span class="rating-stars"><?= str_repeat('<i class="bi bi-star-fill"></i>', (int) $rating['stars']) ?></span></td><td><?= e($rating['comment'] ?: '-') ?></td><td class="text-end"><form method="post"><?= csrf_field() ?><input type="hidden" name="rating_id" value="<?= (int) $rating['rating_id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Delete this rating and comment?" type="submit">Delete</button></form></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
