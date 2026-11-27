<?php if (!is_logged_in()): ?>
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content auth-modal">
      <div class="modal-header border-0 pb-0">
        <div>
          <p class="text-success fw-semibold mb-1">FlavorShare</p>
          <h2 class="modal-title h3 fw-bold" id="loginModalLabel">Welcome back</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4 pb-4">
        <p class="text-secondary">Log in to share, rate and save recipes.</p>
        <form method="post" action="/RecipeSharing/login.php">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label" for="modal_login_email"><i class="bi bi-envelope me-2 text-success"></i>Email</label>
            <input class="form-control" id="modal_login_email" name="email" type="email" required>
          </div>
          <div class="mb-4">
            <label class="form-label" for="modal_login_password"><i class="bi bi-lock me-2 text-success"></i>Password</label>
            <input class="form-control" id="modal_login_password" name="password" type="password" required>
          </div>
          <button class="btn btn-success w-100" type="submit"><i class="bi bi-box-arrow-in-right me-2"></i>Log in</button>
        </form>
        <div class="demo-credentials mt-4 p-3 rounded">
          <div class="d-flex align-items-center mb-2">
            <i class="bi bi-person-badge text-success me-2"></i>
            <strong>Demo accounts</strong>
          </div>
          <div class="small mb-1"><span class="text-secondary">Administrator:</span> <code>admin@recipes.local</code></div>
          <div class="small mb-1"><span class="text-secondary">User:</span> <code>martha@recipes.local</code></div>
          <div class="small mb-1"><span class="text-secondary">User:</span> <code>daniel@recipes.local</code></div>
          <div class="small"><span class="text-secondary">Password:</span> <code>Password123!</code></div>
        </div>
        <p class="text-center mt-3 mb-0">New here? <button class="btn btn-link p-0 align-baseline" type="button" data-bs-target="#registerModal" data-bs-toggle="modal" data-bs-dismiss="modal">Create an account</button></p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content auth-modal">
      <div class="modal-header border-0 pb-0">
        <div>
          <p class="text-success fw-semibold mb-1">Join FlavorShare</p>
          <h2 class="modal-title h3 fw-bold" id="registerModalLabel">Create your account</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4 pb-4">
        <p class="text-secondary">Start sharing your favorite recipes.</p>
        <form method="post" action="/RecipeSharing/register.php">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label" for="modal_register_username"><i class="bi bi-person me-2 text-success"></i>Username</label>
            <input class="form-control" id="modal_register_username" name="username" maxlength="50" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="modal_register_email"><i class="bi bi-envelope me-2 text-success"></i>Email</label>
            <input class="form-control" id="modal_register_email" name="email" type="email" maxlength="191" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="modal_register_password"><i class="bi bi-lock me-2 text-success"></i>Password</label>
            <input class="form-control" id="modal_register_password" name="password" type="password" minlength="8" required>
          </div>
          <div class="mb-4">
            <label class="form-label" for="modal_register_confirm"><i class="bi bi-shield-check me-2 text-success"></i>Confirm password</label>
            <input class="form-control" id="modal_register_confirm" name="confirm_password" type="password" minlength="8" required>
          </div>
          <button class="btn btn-success w-100" type="submit"><i class="bi bi-person-plus me-2"></i>Create account</button>
        </form>
        <p class="text-center mt-3 mb-0">Already a member? <button class="btn btn-link p-0 align-baseline" type="button" data-bs-target="#loginModal" data-bs-toggle="modal" data-bs-dismiss="modal">Log in</button></p>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<footer class="footer mt-auto" id="contact">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-5">
        <h4 class="fw-bold"><i class="bi bi-egg-fried me-2"></i>FlavorShare</h4>
        <p class="mb-0 text-white-50">A welcoming place to discover, share and save recipes from home cooks.</p>
      </div>
      <div class="col-md-3">
        <h6 class="text-uppercase">Explore</h6>
        <a href="/RecipeSharing/explore.php">All recipes</a>
        <a href="/RecipeSharing/register.php">Join the community</a>
      </div>
      <div class="col-md-4">
        <h6 class="text-uppercase">Contact</h6>
        <p class="mb-1 text-white-50">Email: hello@flavorshare.local</p>
        <p class="mb-0 text-white-50">Online Recipe Sharing System</p>
      </div>
    </div>
  </div>
  <div class="footer-bottom py-3 text-center">
    <small>&copy; <?= date('Y') ?> FlavorShare. All rights reserved.</small>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/RecipeSharing/assets/js/script.js"></script>
</body>
</html>
