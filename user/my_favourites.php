<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $recipeId = filter_input(INPUT_POST, 'recipe_id', FILTER_VALIDATE_INT);
    $delete = $pdo->prepare('DELETE FROM favourites WHERE user_id = ? AND recipe_id = ?');
    $delete->execute([$_SESSION['user_id'], $recipeId]);
    redirect('/RecipeSharing/user/my_favourites.php');
}
$stmt = $pdo->prepare(
    'SELECT r.*, u.username, f.saved_at,
       COALESCE(AVG(rt.stars), 0) average_rating,
       COUNT(DISTINCT rt.rating_id) rating_count
     FROM favourites f
     JOIN recipes r ON r.recipe_id = f.recipe_id
     JOIN users u ON u.user_id = r.user_id
     LEFT JOIN ratings rt ON rt.recipe_id = r.recipe_id
     WHERE f.user_id = ?
     GROUP BY r.recipe_id
     ORDER BY f.saved_at DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$recipes = $stmt->fetchAll();
$pageTitle = 'My Favourites';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <h1 class="h2 fw-bold section-title mb-4">My favourites</h1>
  <?php if (!$recipes): ?>
    <div class="card soft-card p-5 text-center"><i class="bi bi-heart display-5 text-success"></i><p class="mt-3 mb-3">Your saved recipe collection is empty.</p><a class="btn btn-success" href="/RecipeSharing/explore.php">Explore recipes</a></div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($recipes as $recipe): ?>
        <div class="col-md-6 col-lg-4">
          <article class="card recipe-card h-100">
            <img class="recipe-image w-100" src="<?= e(recipe_image_url($recipe)) ?>" alt="<?= e($recipe['title']) ?>">
            <div class="card-body d-flex flex-column">
              <h2 class="h5 fw-bold"><?= e($recipe['title']) ?></h2>
              <p class="text-secondary small"><?= e($recipe['username']) ?> · <?= e($recipe['prep_time']) ?></p>
              <div class="rating-stars mb-3"><i class="bi bi-star-fill"></i> <?= number_format((float) $recipe['average_rating'], 1) ?> <small class="text-secondary">(<?= (int) $recipe['rating_count'] ?>)</small></div>
              <div class="d-flex gap-2 mt-auto">
                <a class="btn btn-outline-success flex-grow-1" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>">View recipe</a>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="recipe_id" value="<?= (int) $recipe['recipe_id'] ?>"><button class="btn btn-success" type="submit" data-confirm="Remove this favourite?"><i class="bi bi-heart-fill"></i></button></form>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
