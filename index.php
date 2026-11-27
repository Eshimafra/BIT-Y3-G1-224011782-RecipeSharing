<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$recent = $pdo->query(
    'SELECT r.*, u.username,
       COALESCE(AVG(rt.stars), 0) AS average_rating,
       COUNT(DISTINCT rt.rating_id) AS rating_count
     FROM recipes r JOIN users u ON u.user_id = r.user_id
     LEFT JOIN ratings rt ON rt.recipe_id = r.recipe_id
     GROUP BY r.recipe_id
     ORDER BY r.recipe_id DESC LIMIT 6'
)->fetchAll();

$popular = $pdo->query(
    'SELECT r.*, u.username,
       COALESCE(AVG(rt.stars), 0) AS average_rating,
       COUNT(DISTINCT rt.rating_id) AS rating_count
     FROM recipes r JOIN users u ON u.user_id = r.user_id
     JOIN ratings rt ON rt.recipe_id = r.recipe_id
     GROUP BY r.recipe_id
     HAVING rating_count > 0
     ORDER BY average_rating DESC, rating_count DESC LIMIT 3'
)->fetchAll();

$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero d-flex align-items-center">
    <div class="container py-5">
      <span class="badge rounded-pill text-bg-light mb-3 px-3 py-2">Recipes worth sharing</span>
      <h1 class="fw-bold mb-3">Cook, share and inspire</h1>
      <p class="lead mb-4">Discover trusted home recipes, share your kitchen favorites and keep every delicious idea in one place.</p>
      <form class="search-box d-flex" action="/RecipeSharing/explore.php" method="get">
        <input class="form-control" name="q" placeholder="Search recipes or ingredients..." aria-label="Search recipes">
        <button class="btn btn-success" type="submit"><i class="bi bi-search me-lg-2"></i><span class="d-none d-lg-inline">Search</span></button>
      </form>
    </div>
  </section>

  <section class="container py-5" id="featured">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div><h2 class="fw-bold section-title">Recently shared</h2></div>
      <a class="text-decoration-none fw-semibold" href="/RecipeSharing/explore.php">View all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($recent as $recipe): ?>
        <div class="col-md-6 col-lg-4">
          <article class="card recipe-card h-100">
            <img class="recipe-image w-100" src="<?= e(recipe_image_url($recipe)) ?>" alt="<?= e($recipe['title']) ?>">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between small text-secondary mb-2">
                <span><i class="bi bi-person me-1"></i><?= e($recipe['username']) ?></span>
                <span><i class="bi bi-clock me-1"></i><?= e($recipe['prep_time']) ?></span>
              </div>
              <h3 class="h5 fw-bold"><?= e($recipe['title']) ?></h3>
              <p class="text-secondary small flex-grow-1"><?= e(mb_strimwidth(strip_tags($recipe['instructions']), 0, 110, '...')) ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="rating-stars"><i class="bi bi-star-fill"></i> <?= number_format((float) $recipe['average_rating'], 1) ?> <small class="text-secondary">(<?= (int) $recipe['rating_count'] ?>)</small></span>
                <a class="btn btn-sm btn-outline-success" href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>">View recipe</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if ($popular): ?>
  <section class="container pb-5">
    <h2 class="fw-bold section-title mb-4">Community favorites</h2>
    <div class="row g-4">
      <?php foreach ($popular as $recipe): ?>
        <div class="col-md-4">
          <div class="card soft-card h-100 p-4">
            <div class="rating-stars mb-2"><?= str_repeat('<i class="bi bi-star-fill"></i>', (int) round((float) $recipe['average_rating'])) ?></div>
            <h3 class="h5 fw-bold"><?= e($recipe['title']) ?></h3>
            <p class="text-secondary mb-3">By <?= e($recipe['username']) ?> · <?= e($recipe['prep_time']) ?></p>
            <a href="/RecipeSharing/recipe_details.php?id=<?= (int) $recipe['recipe_id'] ?>" class="stretched-link text-success fw-semibold text-decoration-none">Discover recipe</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <section class="container py-5" id="about">
    <div class="text-center mb-5">
      <h2 class="fw-bold section-title">How FlavorShare works</h2>
    </div>
    <div class="row g-4 text-center">
      <div class="col-md-4"><div class="stat-card p-4 h-100"><i class="bi bi-search display-6 text-success"></i><h3 class="h5 mt-3">Explore</h3><p class="text-secondary mb-0">Search recipes and find meals that fit your kitchen.</p></div></div>
      <div class="col-md-4"><div class="stat-card p-4 h-100"><i class="bi bi-journal-plus display-6 text-success"></i><h3 class="h5 mt-3">Share</h3><p class="text-secondary mb-0">Publish your own recipes with clear ingredients and steps.</p></div></div>
      <div class="col-md-4"><div class="stat-card p-4 h-100"><i class="bi bi-heart display-6 text-success"></i><h3 class="h5 mt-3">Save</h3><p class="text-secondary mb-0">Keep favorites handy and help cooks with ratings.</p></div></div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
