<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if (($_SESSION['role'] ?? '') === 'admin') redirect('/RecipeSharing/admin/dashboard.php');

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
        try {
            $imagePath = save_recipe_image($_FILES['recipe_image'] ?? []);
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
        if (!$errors) {
            $stmt = $pdo->prepare('INSERT INTO recipes (user_id, title, ingredients, instructions, prep_time, image_path) VALUES (?, ?, ?, ?, ?, ?)');
            try {
                $stmt->execute([$_SESSION['user_id'], $title, $ingredients, $instructions, $prepTime, $imagePath]);
            } catch (PDOException $exception) {
                delete_recipe_image($imagePath);
                throw $exception;
            }
            redirect('/RecipeSharing/recipe_details.php?id=' . $pdo->lastInsertId());
        }
    }
}
$pageTitle = 'Add Recipe';
require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card soft-card p-4 p-md-5">
        <h1 class="h3 fw-bold">Share a new recipe</h1>
        <p class="text-secondary">Tell the community what makes this dish special.</p>
        <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="MAX_FILE_SIZE" value="5242880">
          <div class="mb-3"><label class="form-label" for="title">Recipe title</label><input class="form-control" id="title" name="title" maxlength="150" required value="<?= e($_POST['title'] ?? '') ?>"></div>
          <div class="mb-3">
            <label class="form-label" for="recipe_image">Recipe image <span class="text-danger">*</span></label>
            <input class="form-control" id="recipe_image" name="recipe_image" type="file" accept="image/jpeg,image/png,image/webp" required>
            <div class="form-text">Required. JPEG, PNG or WebP, up to 5 MB.</div>
          </div>
          <div class="mb-3"><label class="form-label" for="ingredients">Ingredients</label><textarea class="form-control" id="ingredients" name="ingredients" rows="6" required><?= e($_POST['ingredients'] ?? '') ?></textarea><div class="form-text">Use one ingredient per line.</div></div>
          <div class="mb-3"><label class="form-label" for="instructions">Preparation instructions</label><textarea class="form-control" id="instructions" name="instructions" rows="8" required><?= e($_POST['instructions'] ?? '') ?></textarea></div>
          <div class="mb-4"><label class="form-label" for="prep_time">Preparation time</label><input class="form-control" id="prep_time" name="prep_time" maxlength="50" placeholder="e.g. 30 minutes" required value="<?= e($_POST['prep_time'] ?? '') ?>"></div>
          <button class="btn btn-success" type="submit"><i class="bi bi-send me-2"></i>Publish recipe</button>
          <a class="btn btn-outline-secondary" href="/RecipeSharing/user/my_recipes.php">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
