<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if (($_SESSION['role'] ?? '') === 'admin') redirect('/RecipeSharing/admin/dashboard.php');

$recipeCount = $pdo->prepare('SELECT COUNT(*) FROM recipes WHERE user_id = ?');
$recipeCount->execute([$_SESSION['user_id']]);
$favCount = $pdo->prepare('SELECT COUNT(*) FROM favourites WHERE user_id = ?');
$favCount->execute([$_SESSION['user_id']]);
$ratingCount = $pdo->prepare('SELECT COUNT(*) FROM ratings rt JOIN recipes r ON r.recipe_id = rt.recipe_id WHERE r.user_id = ?');
$ratingCount->execute([$_SESSION['user_id']]);
$recentStmt = $pdo->prepare('SELECT r.*, COALESCE(AVG(rt.stars), 0) average_rating FROM recipes r LEFT JOIN ratings rt ON rt.recipe_id = r.recipe_id WHERE r.user_id = ? GROUP BY r.recipe_id ORDER BY r.recipe_id DESC LIMIT 5');
$recentStmt->execute([$_SESSION['user_id']]);
$recent = $recentStmt->fetchAll();

$pageTitle = 'User Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div><p class="text-success fw-semibold mb-1">My kitchen</p><h1 class="h2 fw-bold">Welcome, <?= e($_SESSION['username']) ?></h1></div>
    <a class="btn btn-success" href="/RecipeSharing/user/add_recipe.php"><i class="bi bi-plus-lg me-2"></i>Add recipe</a>
  </div>
  <div class="row g-4 mb-4">
    <div class="col-md-4"><div class="stat-card p-4 d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-journal-text"></i></div><div><small class="text-secondary">Recipes shared</small><h2 class="h3 mb-0 fw-bold"><?= (int) $recipeCount->fetchColumn() ?></h2></div></div></div>
    <div class="col-md-4"><div class="stat-card p-4 d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-heart"></i></div><div><small class="text-secondary">Favourite recipes</small><h2 class="h3 mb-0 fw-bold"><?= (int) $favCount->fetchColumn() ?></h2></div></div></div>
    <div class="col-md-4"><div class="stat-card p-4 d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-star"></i></div><div><small class="text-secondary">Ratings received</small><h2 class="h3 mb-0 fw-bold"><?= (int) $ratingCount->fetchColumn() ?></h2></div></div></div>
  </div>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card soft-card p-4 h-100">
        <h2 class="h5 fw-bold mb-3">Recently added</h2>
        <?php if (!$recent): ?><p class="text-secondary mb-0">No recipes shared yet.</p><?php else: ?>
          <div class="list-group list-group-flush">
            <?php foreach ($recent as $recipe): ?>
              <a class="list-group-item list-group-item-action px-0" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>">
                <div class="d-flex justify-content-between"><strong><?= e($recipe['title']) ?></strong><span class="rating-stars"><i class="bi bi-star-fill"></i> <?= number_format((float) $recipe['average_rating'], 1) ?></span></div>
                <small class="text-secondary"><?= e($recipe['prep_time']) ?></small>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card soft-card p-4">
        <h2 class="h5 fw-bold mb-3">Quick links</h2>
        <div class="d-grid gap-2">
          <a class="btn btn-outline-success" href="/RecipeSharing/user/add_recipe.php">Add Recipe</a>
          <a class="btn btn-outline-success" href="/RecipeSharing/explore.php">Explore Recipes</a>
          <a class="btn btn-outline-success" href="/RecipeSharing/user/my_recipes.php">My Recipes</a>
          <a class="btn btn-outline-success" href="/RecipeSharing/user/my_favourites.php">My Favourites</a>
        </div>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
