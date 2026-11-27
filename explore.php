<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$q = trim((string) ($_GET['q'] ?? ''));
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
$perPage = 9;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
if ($q !== '') {
    $where = 'WHERE r.title LIKE ? OR r.ingredients LIKE ?';
    $params = ['%' . $q . '%', '%' . $q . '%'];
}
$order = $sort === 'rating'
    ? 'ORDER BY average_rating DESC, rating_count DESC, r.recipe_id DESC'
    : 'ORDER BY r.recipe_id DESC';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM recipes r $where");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));

$sql = "SELECT r.*, u.username,
          COALESCE(AVG(rt.stars), 0) AS average_rating,
          COUNT(DISTINCT rt.rating_id) AS rating_count
        FROM recipes r JOIN users u ON u.user_id = r.user_id
        LEFT JOIN ratings rt ON rt.recipe_id = r.recipe_id
        $where
        GROUP BY r.recipe_id
        $order LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$recipes = $stmt->fetchAll();

$favourites = [];
if (is_logged_in()) {
    $favStmt = $pdo->prepare('SELECT recipe_id FROM favourites WHERE user_id = ?');
    $favStmt->execute([$_SESSION['user_id']]);
    $favourites = array_column($favStmt->fetchAll(), 'recipe_id');
}

$pageTitle = 'Explore Recipes';
require __DIR__ . '/includes/header.php';
?>
<main class="container py-5 flex-grow-1">
  <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
    <div><h1 class="h2 fw-bold section-title">Explore recipes</h1></div>
  </div>
  <div class="card soft-card p-3 mb-4">
    <form class="row g-2" method="get">
      <div class="col-md-7"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search title or ingredients"></div>
      <div class="col-md-3">
        <select class="form-select" name="sort">
          <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest first</option>
          <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Highest rated</option>
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-success w-100" type="submit">Apply</button></div>
    </form>
  </div>
  <?php if (!$recipes): ?>
    <div class="alert alert-light border text-center py-5">No recipes matched your search.</div>
  <?php else: ?>
  <div class="row g-4">
    <?php foreach ($recipes as $recipe): ?>
      <div class="col-md-6 col-lg-4">
        <article class="card recipe-card h-100">
          <img class="recipe-image w-100" src="<?= e(recipe_image_url($recipe)) ?>" alt="<?= e($recipe['title']) ?>">
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between small text-secondary mb-2">
              <span><?= e($recipe['username']) ?></span><span><?= e($recipe['prep_time']) ?></span>
            </div>
            <h2 class="h5 fw-bold"><?= e($recipe['title']) ?></h2>
            <p class="text-secondary small flex-grow-1"><?= e(mb_strimwidth($recipe['ingredients'], 0, 100, '...')) ?></p>
            <div class="rating-stars mb-3"><i class="bi bi-star-fill"></i> <?= number_format((float) $recipe['average_rating'], 1) ?> <small class="text-secondary">(<?= (int) $recipe['rating_count'] ?> ratings)</small></div>
            <div class="d-flex gap-2">
              <a class="btn btn-outline-success flex-grow-1" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>">View Recipe</a>
              <?php if (is_logged_in()): ?>
                <?php if (in_array((int) $recipe['recipe_id'], array_map('intval', $favourites), true)): ?>
                  <a class="btn btn-success" title="Saved" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>"><i class="bi bi-heart-fill"></i></a>
                <?php else: ?>
                  <a class="btn btn-outline-success" title="Add to favourites" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>#favourite"><i class="bi bi-heart"></i></a>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if ($pages > 1): ?>
    <nav class="mt-4"><ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= http_build_query(['q' => $q, 'sort' => $sort, 'page' => $i]) ?>"><?= $i ?></a></li>
      <?php endfor; ?>
    </ul></nav>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
