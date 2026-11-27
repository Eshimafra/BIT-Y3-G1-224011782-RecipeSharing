<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $recipeId = filter_input(INPUT_POST, 'recipe_id', FILTER_VALIDATE_INT);
    $imageStmt = $pdo->prepare('SELECT image_path FROM recipes WHERE recipe_id = ?');
    $imageStmt->execute([$recipeId]);
    $imagePath = $imageStmt->fetchColumn();
    $delete = $pdo->prepare('DELETE FROM recipes WHERE recipe_id = ?');
    $delete->execute([$recipeId]);
    if ($delete->rowCount() > 0) {
        delete_recipe_image($imagePath === false ? null : $imagePath);
    }
    redirect('/RecipeSharing/admin/recipes.php');
}
$q = trim((string) ($_GET['q'] ?? ''));
$sql = 'SELECT r.*, u.username, COALESCE(AVG(rt.stars),0) average_rating, COUNT(DISTINCT rt.rating_id) rating_count
        FROM recipes r JOIN users u ON u.user_id=r.user_id LEFT JOIN ratings rt ON rt.recipe_id=r.recipe_id';
$params = [];
if ($q !== '') { $sql .= ' WHERE r.title LIKE ? OR r.ingredients LIKE ?'; $params = ['%'.$q.'%', '%'.$q.'%']; }
$sql .= ' GROUP BY r.recipe_id ORDER BY r.recipe_id DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $recipes = $stmt->fetchAll();
$pageTitle = 'Manage Recipes';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 fw-bold section-title">Manage recipes</h1><a class="btn btn-outline-success" href="/RecipeSharing/admin/dashboard.php">Dashboard</a></div>
  <form class="card soft-card p-3 mb-4 d-flex gap-2" method="get"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search recipes"><button class="btn btn-success">Search</button></form>
  <div class="table-wrap table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Title</th><th>Author</th><th>Time</th><th>Rating</th><th></th></tr></thead><tbody>
    <?php foreach ($recipes as $recipe): ?><tr><td><div class="d-flex align-items-center gap-3"><img class="recipe-thumb" src="<?= e(recipe_image_url($recipe)) ?>" alt=""><strong><?= e($recipe['title']) ?></strong></div></td><td><?= e($recipe['username']) ?></td><td><?= e($recipe['prep_time']) ?></td><td><span class="rating-stars"><i class="bi bi-star-fill"></i> <?= number_format((float) $recipe['average_rating'],1) ?></span> (<?= (int) $recipe['rating_count'] ?>)</td><td class="text-end"><a class="btn btn-sm btn-outline-success" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>">View</a><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="recipe_id" value="<?= (int) $recipe['recipe_id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Delete this recipe?" type="submit">Delete</button></form></td></tr><?php endforeach; ?>
  </tbody></table></div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
