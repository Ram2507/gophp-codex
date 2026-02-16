<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="auth-section">
  <div class="container">
    <div class="auth-card">
      <div class="auth-header">
        <span class="auth-badge">New password</span>
        <h1>Reset Password</h1>
        <p>Create a fresh password to continue.</p>
      </div>
      <form method="post" action="<?= site_url('reset-password') ?>" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= esc($token ?? '') ?>" />
        <div class="mb-3">
          <label class="form-label">New Password</label>
          <input type="password" name="password" class="form-control" />
          <div class="form-text">8-20 chars with upper, lower, number &amp; special.</div>
          <?php if (isset($errors['password'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['password']) ?></div>
          <?php endif; ?>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="confirm_password" class="form-control" />
          <?php if (isset($errors['confirm_password'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['confirm_password']) ?></div>
          <?php endif; ?>
        </div>
        <div class="d-grid">
          <button class="btn btn-primary btn-lg" type="submit">Update Password</button>
        </div>
      </form>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
