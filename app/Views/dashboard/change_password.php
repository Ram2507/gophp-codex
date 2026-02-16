<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="dashboard-shell">
  <div class="container">
    <div class="dashboard-layout">
      <?= $this->include('dashboard/partials/sidebar', ['active' => 'change-password', 'user' => $user]) ?>
      <div class="dashboard-main">
        <div class="dashboard-page-header">
          <div>
            <h2>Change Password</h2>
            <p>Keep your account secure with a strong password.</p>
          </div>
          <a class="btn btn-outline-light" href="<?= site_url('dashboard') ?>">Back to Dashboard</a>
        </div>

        <div class="dashboard-form-card">
          <form method="post" action="<?= site_url('change-password') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label">Current Password</label>
              <input type="password" name="current_password" class="form-control" />
              <?php if (isset($errors['current_password'])): ?>
                <div class="text-danger small mt-1"><?= esc($errors['current_password']) ?></div>
              <?php endif; ?>
            </div>
            <div class="mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="new_password" class="form-control" />
              <div class="form-text">8-20 chars with upper, lower, number &amp; special.</div>
              <?php if (isset($errors['new_password'])): ?>
                <div class="text-danger small mt-1"><?= esc($errors['new_password']) ?></div>
              <?php endif; ?>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control" />
              <?php if (isset($errors['confirm_password'])): ?>
                <div class="text-danger small mt-1"><?= esc($errors['confirm_password']) ?></div>
              <?php endif; ?>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-primary" type="submit">Update Password</button>
              <a class="btn btn-outline-light" href="<?= site_url('dashboard') ?>">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
