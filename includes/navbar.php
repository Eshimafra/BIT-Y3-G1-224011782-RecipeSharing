<nav class="navbar navbar-expand-lg sticky-top navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/RecipeSharing/index.php">
      <span class="brand-mark"><i class="bi bi-egg-fried"></i></span> FlavorShare
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/RecipeSharing/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/RecipeSharing/explore.php">Explore Recipes</a></li>
        <li class="nav-item"><a class="nav-link" href="/RecipeSharing/index.php#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/RecipeSharing/index.php#contact">Contact</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <?php if (is_logged_in()): ?>
          <?php if ($_SESSION['role'] === 'admin'): ?>
            <a class="btn btn-sm btn-outline-success" href="/RecipeSharing/admin/dashboard.php">Admin Dashboard</a>
          <?php else: ?>
            <a class="btn btn-sm btn-outline-success" href="/RecipeSharing/user/dashboard.php">Dashboard</a>
          <?php endif; ?>
          <a class="btn btn-sm btn-success" href="/RecipeSharing/logout.php">Logout</a>
        <?php else: ?>
          <button class="btn btn-sm btn-outline-success" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
          <button class="btn btn-sm btn-success" type="button" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
