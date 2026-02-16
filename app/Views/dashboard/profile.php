<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$avatarUrl = ! empty($user['avatar']) ? base_url('uploads/avatars/' . $user['avatar']) : null;
$initial = strtoupper(substr($user['username'], 0, 1));
?>
<section class="dashboard-shell">
  <div class="container">
    <div class="dashboard-layout">
      <?= $this->include('dashboard/partials/sidebar', ['active' => 'profile', 'user' => $user]) ?>
      <div class="dashboard-main">
        <div class="dashboard-page-header">
          <div>
            <h2>Edit Profile</h2>
            <p>Keep your information accurate and up to date.</p>
          </div>
          <a class="btn btn-outline-light" href="<?= site_url('dashboard') ?>">Back to Dashboard</a>
        </div>

        <div class="dashboard-form-card">
          <div class="dashboard-profile-preview">
            <?php if ($avatarUrl): ?>
              <img class="dashboard-avatar" src="<?= esc($avatarUrl) ?>" alt="Avatar" />
            <?php else: ?>
              <div class="dashboard-avatar dashboard-avatar-fallback"><?= esc($initial) ?></div>
            <?php endif; ?>
            <div>
              <h4><?= esc($user['username']) ?></h4>
              <p class="dashboard-muted"><?= esc($user['email']) ?></p>
            </div>
          </div>
          <form method="post" action="<?= site_url('profile') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= old('username', $user['username']) ?>" />
                <?php if (isset($errors['username'])): ?>
                  <div class="text-danger small mt-1"><?= esc($errors['username']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="<?= esc($user['email']) ?>" readonly />
              </div>
              <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                  <option value="">Select</option>
                  <option value="male" <?= old('gender', $user['gender']) === 'male' ? 'selected' : '' ?>>Male</option>
                  <option value="female" <?= old('gender', $user['gender']) === 'female' ? 'selected' : '' ?>>Female</option>
                  <option value="other" <?= old('gender', $user['gender']) === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
                <?php if (isset($errors['gender'])): ?>
                  <div class="text-danger small mt-1"><?= esc($errors['gender']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile</label>
                <input type="text" name="mobile" class="form-control" value="<?= old('mobile', $user['mobile']) ?>" />
                <?php if (isset($errors['mobile'])): ?>
                  <div class="text-danger small mt-1"><?= esc($errors['mobile']) ?></div>
                <?php endif; ?>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
              <button class="btn btn-primary" type="submit">Save Changes</button>
              <a class="btn btn-outline-light" href="<?= site_url('avatar') ?>">Update Avatar</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
