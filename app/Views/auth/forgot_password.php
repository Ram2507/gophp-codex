<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="auth-section">
  <div class="container">
    <div class="auth-card">
      <div class="auth-header">
        <span class="auth-badge">Reset access</span>
        <h1>Forgot Password</h1>
        <p>We will email you a secure link to reset your password.</p>
      </div>
      <form method="post" action="<?= site_url('forgot-password') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= old('email') ?>" />
          <?php if (isset($errors['email'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['email']) ?></div>
          <?php endif; ?>
        </div>
        <div class="d-grid">
          <button class="btn btn-primary btn-lg" type="submit">Send Reset Link</button>
        </div>
        <div class="auth-footer">
          <a href="<?= site_url('login') ?>">Back to login</a>
        </div>
      </form>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
