<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="auth-section auth-section--split">
  <div class="container">
    <div class="auth-split">
      <div class="auth-info-panel">
        <span class="auth-badge"><i class="bi bi-shield-check"></i> Secure learner portal</span>
        <h1>Student Login</h1>
        <p>Sign in with your email and password to access courses, learning progress, and your dashboard.</p>
        <div class="auth-points">
          <div class="auth-point">Track enrolled courses, assignments, and mentor notes in one place.</div>
          <div class="auth-point">Monitor your progress and completion milestones with clear insights.</div>
          <div class="auth-point">Get updates on schedules, live sessions, and important announcements.</div>
          <div class="auth-point">Reach support quickly for account, training, or access issues.</div>
        </div>
      </div>

      <div class="auth-form-card">
        <p class="auth-form-eyebrow">Welcome back</p>
        <h2 class="auth-form-title">Sign in</h2>
        <form method="post" action="<?= site_url('login') ?>" novalidate>
          <?= csrf_field() ?>
          <div class="mb-3">
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="Email" />
            </div>
            <?php if (isset($errors['email'])): ?>
              <div class="text-danger small mt-1"><?= esc($errors['email']) ?></div>
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <div class="input-group auth-input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Password" />
              <button
                type="button"
                class="input-group-text password-toggle-btn"
                data-password-toggle
                data-target="#loginPassword"
                aria-label="Show password"
                aria-pressed="false"
              >
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
            <?php if (isset($errors['password'])): ?>
              <div class="text-danger small mt-1"><?= esc($errors['password']) ?></div>
            <?php endif; ?>
          </div>
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember_me" value="1" id="rememberMe" <?= old('remember_me') ? 'checked' : '' ?> />
              <label class="form-check-label" for="rememberMe">Remember me</label>
            </div>
            <a class="auth-inline-link" href="<?= site_url('forgot-password') ?>">Forgot Password?</a>
          </div>
          <div class="d-grid">
            <button class="btn btn-primary btn-lg" type="submit">Log in</button>
          </div>
          <div class="auth-form-footer text-center">
            <span>Don&apos;t have an account?</span>
            <a href="<?= site_url('register') ?>">Register here</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
