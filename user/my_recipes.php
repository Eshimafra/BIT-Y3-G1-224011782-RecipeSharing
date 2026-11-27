<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $recipeId = filter_input(INPUT_POST, 'recipe_id', FILTER_VALIDATE_INT);
    $imageStmt = $pdo->prepare('SELECT image_path FROM recipes WHERE recipe_id = ? AND user_id = ?');
    $imageStmt->execute([$recipeId, $_SESSION['user_id']]);
    $imagePath = $imageStmt->fetchColumn();
    $delete = $pdo->prepare('DELETE FROM recipes WHERE recipe_id = ? AND user_id = ?');
    $delete->execute([$recipeId, $_SESSION['user_id']]);
    if ($delete->rowCount() > 0) {
        delete_recipe_image($imagePath === false ? null : $imagePath);
    }
    redirect('/RecipeSharing/user/my_recipes.php');
}
$stmt = $pdo->prepare(
    'SELECT r.*, COALESCE(AVG(rt.stars), 0) average_rating, COUNT(DISTINCT rt.rating_id) rating_count
     FROM recipes r LEFT JOIN ratings rt ON rt.recipe_id = r.recipe_id
     WHERE r.user_id = ? GROUP BY r.recipe_id ORDER BY r.recipe_id DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$recipes = $stmt->fetchAll();
$pageTitle = 'My Recipes';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 fw-bold section-title">My recipes</h1>
    <a class="btn btn-success" href="/RecipeSharing/user/add_recipe.php"><i class="bi bi-plus-lg me-2"></i>Add recipe</a>
  </div>
  <?php if (!$recipes): ?>
    <div class="card soft-card p-5 text-center"><i class="bi bi-journal-plus display-5 text-success"></i><p class="mt-3 mb-3">You have not shared any recipes yet.</p><a class="btn btn-success" href="/RecipeSharing/user/add_recipe.php">Share your first recipe</a></div>
  <?php else: ?>
    <div class="table-wrap table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Recipe</th><th>Preparation</th><th>Rating</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($recipes as $recipe): ?>
          <tr>
            <td><div class="d-flex align-items-center gap-3"><img class="recipe-thumb" src="<?= e(recipe_image_url($recipe)) ?>" alt=""><strong><?= e($recipe['title']) ?></strong></div></td>
            <td><?= e($recipe['prep_time']) ?></td>
            <td><span class="rating-stars"><i class="bi bi-star-fill"></i> <?= number_format((float) $recipe['average_rating'], 1) ?></span> (<?= (int) $recipe['rating_count'] ?>)</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-success" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>">View</a>
              <a class="btn btn-sm btn-outline-secondary" href="/RecipeSharing/user/edit_recipe.php?id=<?= (int) $recipe['recipe_id'] ?>">Edit</a>
              <form class="d-inline" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="recipe_id" value="<?= (int) $recipe['recipe_id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="Delete this recipe?" <?= (($_POST['csrf_token'] ?? '') === '') ? '' : '' ?>>Delete</button></form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
