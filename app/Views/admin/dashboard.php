<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$stats = $stats ?? [];
?>
<section class="admin-content">
  <div class="admin-page-header">
    <h1>Dashboard</h1>
    <p>Overview of your platform and recent activity.</p>
  </div>

  <div class="admin-card admin-welcome-card">
    <div class="admin-welcome-body">
      <div class="admin-welcome-avatar">
        <?= esc(strtoupper(substr(($user['username'] ?? 'A'), 0, 1))) ?>
      </div>
      <div>
        <h2>Welcome</h2>
        <p><?= esc($user['username'] ?? 'Admin') ?></p>
      </div>
    </div>
    <form method="post" action="<?= site_url('logout') ?>">
      <?= csrf_field() ?>
      <button class="btn btn-light" type="submit">
        <i class="bi bi-box-arrow-right"></i>
        Sign out
      </button>
    </form>
  </div>

  <div class="admin-stat-strip">
    <div class="admin-card admin-stat-card">
      <span>Total Accounts</span>
      <strong><?= esc((string) ($stats['totalUsers'] ?? 0)) ?></strong>
    </div>
    <div class="admin-card admin-stat-card">
      <span>Active Users</span>
      <strong><?= esc((string) ($stats['activeUsers'] ?? 0)) ?></strong>
    </div>
    <div class="admin-card admin-stat-card">
      <span>Inactive Users</span>
      <strong><?= esc((string) ($stats['inactiveUsers'] ?? 0)) ?></strong>
    </div>
    <div class="admin-card admin-stat-card">
      <span>Admin Accounts</span>
      <strong><?= esc((string) ($stats['adminUsers'] ?? 0)) ?></strong>
    </div>
  </div>

  <div class="admin-grid">
    <div class="admin-card admin-feature-card">
      <div class="admin-feature-title">
        <span class="admin-feature-icon"><i class="bi bi-people"></i></span>
        <h3>User Management</h3>
      </div>
      <p>Review, edit, and onboard learners directly from the users table.</p>
      <a class="btn btn-primary" href="<?= site_url('admin/users') ?>">Manage users</a>
    </div>
    <div class="admin-card admin-feature-card">
      <div class="admin-feature-title">
        <span class="admin-feature-icon"><i class="bi bi-journal-richtext"></i></span>
        <h3>Content</h3>
      </div>
      <p>Create courses, track modules, and update landing experiences.</p>
      <a class="btn btn-outline-dark" href="<?= site_url('admin/courses') ?>">Manage courses</a>
    </div>
    <div class="admin-card admin-feature-card">
      <div class="admin-feature-title">
        <span class="admin-feature-icon"><i class="bi bi-gear"></i></span>
        <h3>Settings</h3>
      </div>
      <p>Configure platform preferences, notifications, and access rules.</p>
      <button class="btn btn-outline-dark" type="button" disabled>Configure</button>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
