<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$stats = [
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'recipes' => (int) $pdo->query('SELECT COUNT(*) FROM recipes')->fetchColumn(),
    'ratings' => (int) $pdo->query('SELECT COUNT(*) FROM ratings')->fetchColumn(),
    'favourites' => (int) $pdo->query('SELECT COUNT(*) FROM favourites')->fetchColumn(),
];
$recentRecipes = $pdo->query('SELECT r.*, u.username FROM recipes r JOIN users u ON u.user_id = r.user_id ORDER BY r.recipe_id DESC LIMIT 5')->fetchAll();
$recentUsers = $pdo->query('SELECT * FROM users ORDER BY user_id DESC LIMIT 5')->fetchAll();
$pageTitle = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="d-flex justify-content-between align-items-center mb-4"><div><p class="text-success fw-semibold mb-1">Control centre</p><h1 class="h2 fw-bold">Administrator dashboard</h1></div></div>
  <div class="row g-4 mb-4">
    <?php
    $cards = [['users','people','Users'],['recipes','journal-text','Recipes'],['ratings','star','Ratings'],['favourites','heart','Favourites']];
    foreach ($cards as [$key,$icon,$label]): ?>
      <div class="col-6 col-lg-3"><div class="stat-card p-4"><div class="stat-icon mb-3"><i class="bi bi-<?= $icon ?>"></i></div><small class="text-secondary"><?= $label ?></small><h2 class="h3 mb-0 fw-bold"><?= $stats[$key] ?></h2></div></div>
    <?php endforeach; ?>
  </div>
  <div class="row g-4">
    <div class="col-lg-7"><div class="card soft-card p-4 h-100"><h2 class="h5 fw-bold mb-3">Recent recipes</h2>
      <?php foreach ($recentRecipes as $recipe): ?><a class="d-block border-bottom py-3 text-decoration-none text-dark" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>"><strong><?= e($recipe['title']) ?></strong><br><small class="text-secondary">by <?= e($recipe['username']) ?></small></a><?php endforeach; ?>
    </div></div>
    <div class="col-lg-5"><div class="card soft-card p-4 h-100"><h2 class="h5 fw-bold mb-3">Recent registrations</h2>
      <?php foreach ($recentUsers as $user): ?><div class="d-flex justify-content-between border-bottom py-3"><div><strong><?= e($user['username']) ?></strong><br><small class="text-secondary"><?= e($user['email']) ?></small></div><span class="badge text-bg-light align-self-start"><?= e($user['role']) ?></span></div><?php endforeach; ?>
    </div></div>
  </div>
  <div class="d-flex gap-2 mt-4 flex-wrap"><a class="btn btn-outline-success" href="/RecipeSharing/admin/users.php">Manage users</a><a class="btn btn-outline-success" href="/RecipeSharing/admin/recipes.php">Manage recipes</a><a class="btn btn-outline-success" href="/RecipeSharing/admin/ratings.php">Manage ratings</a></div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
