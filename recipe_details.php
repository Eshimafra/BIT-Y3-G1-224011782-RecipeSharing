<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$recipeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$recipeId) {
    http_response_code(404);
    exit('Recipe not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'favourite') {
        $stmt = $pdo->prepare('INSERT IGNORE INTO favourites (user_id, recipe_id) VALUES (?, ?)');
        $stmt->execute([$_SESSION['user_id'], $recipeId]);
        flash('success', 'Recipe added to your favourites.');
    } elseif ($action === 'unfavourite') {
        $stmt = $pdo->prepare('DELETE FROM favourites WHERE user_id = ? AND recipe_id = ?');
        $stmt->execute([$_SESSION['user_id'], $recipeId]);
        flash('success', 'Recipe removed from your favourites.');
    } elseif ($action === 'rating') {
        $stars = filter_input(INPUT_POST, 'stars', FILTER_VALIDATE_INT);
        $comment = trim((string) ($_POST['comment'] ?? ''));
        $ownerStmt = $pdo->prepare('SELECT user_id FROM recipes WHERE recipe_id = ?');
        $ownerStmt->execute([$recipeId]);
        $ownerId = (int) $ownerStmt->fetchColumn();
        if (!$stars || $stars < 1 || $stars > 5) {
            flash('error', 'Choose a rating from 1 to 5 stars.');
        } elseif ($ownerId === (int) $_SESSION['user_id']) {
            flash('error', 'You cannot rate your own recipe.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO ratings (recipe_id, user_id, stars, comment) VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE stars = VALUES(stars), comment = VALUES(comment)'
            );
            $stmt->execute([$recipeId, $_SESSION['user_id'], $stars, $comment ?: null]);
            flash('success', 'Your rating was saved.');
        }
    }
    redirect('/RecipeSharing/recipe_details.php?id=' . $recipeId);
}

$stmt = $pdo->prepare(
    'SELECT r.*, u.username,
       COALESCE(AVG(rt.stars), 0) AS average_rating,
       COUNT(DISTINCT rt.rating_id) AS rating_count
     FROM recipes r JOIN users u ON u.user_id = r.user_id
     LEFT JOIN ratings rt ON rt.recipe_id = r.recipe_id
     WHERE r.recipe_id = ?
     GROUP BY r.recipe_id'
);
$stmt->execute([$recipeId]);
$recipe = $stmt->fetch();
if (!$recipe) {
    http_response_code(404);
    exit('Recipe not found.');
}

$reviewsStmt = $pdo->prepare(
    'SELECT rt.*, u.username FROM ratings rt
     JOIN users u ON u.user_id = rt.user_id
     WHERE rt.recipe_id = ? ORDER BY rt.rating_id DESC'
);
$reviewsStmt->execute([$recipeId]);
$reviews = $reviewsStmt->fetchAll();

$existing = null;
$isFavourite = false;
if (is_logged_in()) {
    $favStmt = $pdo->prepare('SELECT fav_id FROM favourites WHERE user_id = ? AND recipe_id = ?');
    $favStmt->execute([$_SESSION['user_id'], $recipeId]);
    $isFavourite = (bool) $favStmt->fetch();

    $ratingStmt = $pdo->prepare('SELECT * FROM ratings WHERE recipe_id = ? AND user_id = ?');
    $ratingStmt->execute([$recipeId, $_SESSION['user_id']]);
    $existing = $ratingStmt->fetch();
}

$pageTitle = $recipe['title'];
require __DIR__ . '/includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
  <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <img class="recipe-detail-image mb-4" src="<?= e(recipe_image_url($recipe)) ?>" alt="<?= e($recipe['title']) ?>">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
          <h1 class="fw-bold mb-2"><?= e($recipe['title']) ?></h1>
          <p class="text-secondary mb-0"><i class="bi bi-person me-1"></i>By <?= e($recipe['username']) ?> &nbsp; <i class="bi bi-clock ms-2 me-1"></i><?= e($recipe['prep_time']) ?></p>
        </div>
        <div class="text-end">
          <div class="rating-stars fs-5"><i class="bi bi-star-fill"></i> <?= number_format((float) $recipe['average_rating'], 1) ?></div>
          <small class="text-secondary"><?= (int) $recipe['rating_count'] ?> reviews</small>
        </div>
      </div>
      <section class="card soft-card p-4 mb-4">
        <h2 class="h4 fw-bold">Ingredients</h2>
        <div class="mt-3" style="white-space: pre-line"><?= e($recipe['ingredients']) ?></div>
      </section>
      <section class="card soft-card p-4 mb-4">
        <h2 class="h4 fw-bold">Preparation</h2>
        <div class="mt-3" style="white-space: pre-line"><?= e($recipe['instructions']) ?></div>
      </section>
    </div>
    <aside class="col-lg-4">
      <?php if (is_logged_in()): ?>
        <div class="card soft-card p-4 mb-4" id="favourite">
          <h2 class="h5 fw-bold">My favourites</h2>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $isFavourite ? 'unfavourite' : 'favourite' ?>">
            <button class="btn <?= $isFavourite ? 'btn-success' : 'btn-outline-success' ?> w-100" type="submit">
              <i class="bi bi-heart<?= $isFavourite ? '-fill' : '' ?> me-2"></i><?= $isFavourite ? 'Remove from favourites' : 'Add to favourites' ?>
            </button>
          </form>
        </div>
        <?php if ((int) $recipe['user_id'] !== (int) $_SESSION['user_id']): ?>
        <div class="card soft-card p-4 mb-4">
          <h2 class="h5 fw-bold"><?= $existing ? 'Update your rating' : 'Rate this recipe' ?></h2>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="rating">
            <div class="mb-3">
              <label class="form-label">Stars</label>
              <select class="form-select" name="stars" required>
                <option value="">Choose...</option>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <option value="<?= $i ?>" <?= ($existing['stars'] ?? 0) === $i ? 'selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'star' : 'stars' ?></option>
                <?php endfor; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="comment">Comment</label>
              <textarea class="form-control" id="comment" name="comment" rows="4"><?= e($existing['comment'] ?? '') ?></textarea>
            </div>
            <button class="btn btn-success w-100" type="submit"><?= $existing ? 'Update rating' : 'Submit rating' ?></button>
          </form>
        </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="card soft-card p-4 mb-4">
          <h2 class="h5 fw-bold">Join the conversation</h2>
          <p class="text-secondary">Log in to rate recipes and save favourites.</p>
          <a class="btn btn-success w-100" href="/RecipeSharing/login.php">Log in</a>
        </div>
      <?php endif; ?>
    </aside>
  </div>
  <section class="mt-2">
    <h2 class="h4 fw-bold mb-3">Comments and ratings</h2>
    <?php if (!$reviews): ?>
      <div class="card soft-card p-4 text-secondary">No reviews yet.</div>
    <?php else: ?>
      <?php foreach ($reviews as $review): ?>
        <article class="card soft-card p-4 mb-3">
          <div class="d-flex justify-content-between">
            <strong><?= e($review['username']) ?></strong>
            <span class="rating-stars"><?= str_repeat('<i class="bi bi-star-fill"></i>', (int) $review['stars']) ?></span>
          </div>
          <?php if (!empty($review['comment'])): ?><p class="mt-2 mb-0"><?= e($review['comment']) ?></p><?php endif; ?>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
