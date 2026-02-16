<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Change Password</h1>
      <p>Update your admin password to keep the account secure.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= site_url('admin') ?>">Back to dashboard</a>
  </div>

  <div class="admin-card admin-form-card">
    <form method="post" action="<?= site_url('admin/change-password') ?>" novalidate>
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
        <a class="btn btn-outline-dark" href="<?= site_url('admin') ?>">Cancel</a>
      </div>
    </form>
  </div>
</section>
<?= $this->endSection() ?>
