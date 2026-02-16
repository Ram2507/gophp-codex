<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$usernameValue = old('username', '');
$emailValue = old('email', '');
$genderValue = old('gender', '');
$mobileValue = old('mobile', '');
?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Create User</h1>
      <p>Create a new user account from the admin panel.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= site_url('admin/users') ?>">Back to users</a>
  </div>

  <div class="admin-card admin-form-card">
    <form method="post" action="<?= site_url('admin/users') ?>" novalidate>
      <?= csrf_field() ?>

      <?php if (isset($errors['form'])): ?>
        <div class="alert alert-danger" role="alert">
          <?= esc($errors['form']) ?>
        </div>
      <?php endif; ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" value="<?= esc($usernameValue) ?>" />
          <?php if (isset($errors['username'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['username']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= esc($emailValue) ?>" />
          <?php if (isset($errors['email'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['email']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" autocomplete="new-password" />
          <div class="form-text">8-20 chars with upper, lower, number & special.</div>
          <?php if (isset($errors['password'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['password']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="confirm_password" class="form-control" autocomplete="new-password" />
          <?php if (isset($errors['confirm_password'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['confirm_password']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-select">
            <option value="">Select</option>
            <option value="male" <?= $genderValue === 'male' ? 'selected' : '' ?>>Male</option>
            <option value="female" <?= $genderValue === 'female' ? 'selected' : '' ?>>Female</option>
            <option value="other" <?= $genderValue === 'other' ? 'selected' : '' ?>>Other</option>
          </select>
          <?php if (isset($errors['gender'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['gender']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label class="form-label">Mobile</label>
          <input type="text" name="mobile" class="form-control" value="<?= esc($mobileValue) ?>" />
          <?php if (isset($errors['mobile'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['mobile']) ?></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="d-grid mt-4">
        <button class="btn btn-primary btn-lg" type="submit">Create User</button>
      </div>
    </form>
  </div>
</section>
<?= $this->endSection() ?>
