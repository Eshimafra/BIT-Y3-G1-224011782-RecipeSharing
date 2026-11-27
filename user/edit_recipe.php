<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$recipeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM recipes WHERE recipe_id = ?');
$stmt->execute([$recipeId]);
$recipe = $stmt->fetch();
if (!$recipe || (int) $recipe['user_id'] !== (int) $_SESSION['user_id']) {
    http_response_code(403);
    exit('You cannot edit this recipe.');
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim((string) ($_POST['title'] ?? ''));
    $ingredients = trim((string) ($_POST['ingredients'] ?? ''));
    $instructions = trim((string) ($_POST['instructions'] ?? ''));
    $prepTime = trim((string) ($_POST['prep_time'] ?? ''));
    if (strlen($title) < 3 || strlen($title) > 150) $errors[] = 'Title must be 3–150 characters.';
    if (strlen($ingredients) < 3) $errors[] = 'Add the recipe ingredients.';
    if (strlen($instructions) < 3) $errors[] = 'Add preparation instructions.';
    if (strlen($prepTime) < 2 || strlen($prepTime) > 50) $errors[] = 'Enter a valid preparation time.';
    if (!$errors) {
        $update = $pdo->prepare('UPDATE recipes SET title = ?, ingredients = ?, instructions = ?, prep_time = ? WHERE recipe_id = ? AND user_id = ?');
        $update->execute([$title, $ingredients, $instructions, $prepTime, $recipeId, $_SESSION['user_id']]);
        redirect('/RecipeSharing/recipe_details.php?id=' . $recipeId);
    }
} else {
    $_POST = $recipe;
}
$pageTitle = 'Edit Recipe';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="row justify-content-center"><div class="col-lg-8">
    <div class="card soft-card p-4 p-md-5">
      <h1 class="h3 fw-bold">Edit recipe</h1>
      <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="title">Recipe title</label><input class="form-control" id="title" name="title" maxlength="150" required value="<?= e($_POST['title'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label" for="ingredients">Ingredients</label><textarea class="form-control" id="ingredients" name="ingredients" rows="6" required><?= e($_POST['ingredients'] ?? '') ?></textarea></div>
        <div class="mb-3"><label class="form-label" for="instructions">Preparation instructions</label><textarea class="form-control" id="instructions" name="instructions" rows="8" required><?= e($_POST['instructions'] ?? '') ?></textarea></div>
        <div class="mb-4"><label class="form-label" for="prep_time">Preparation time</label><input class="form-control" id="prep_time" name="prep_time" maxlength="50" required value="<?= e($_POST['prep_time'] ?? '') ?>"></div>
        <button class="btn btn-success" type="submit">Save changes</button>
        <a class="btn btn-outline-secondary" href="/RecipeSharing/user/my_recipes.php">Cancel</a>
      </form>
    </div>
  </div></div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
