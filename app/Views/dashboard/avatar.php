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
      <?= $this->include('dashboard/partials/sidebar', ['active' => 'avatar', 'user' => $user]) ?>
      <div class="dashboard-main">
        <div class="dashboard-page-header">
          <div>
            <h2>Upload Avatar</h2>
            <p>Personalize your profile with a fresh look.</p>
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
              <p class="dashboard-muted">Recommended size 400x400, JPG/PNG/WebP.</p>
            </div>
          </div>
          <form method="post" action="<?= site_url('avatar') ?>" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label">Choose Avatar</label>
              <input type="file" name="avatar" class="form-control" accept="image/*" />
              <?php if (isset($errors['avatar'])): ?>
                <div class="text-danger small mt-1"><?= esc($errors['avatar']) ?></div>
              <?php endif; ?>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-primary" type="submit">Upload</button>
              <a class="btn btn-outline-light" href="<?= site_url('profile') ?>">Edit Profile</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
