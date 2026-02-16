<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="dashboard-shell">
  <div class="container">
    <div class="dashboard-layout">
      <?= $this->include('dashboard/partials/sidebar', ['active' => 'dashboard', 'user' => $user]) ?>
      <div class="dashboard-main">
        <div class="dashboard-grid">
      <div class="dashboard-card">
        <h3>Profile Snapshot</h3>
        <ul class="dashboard-list">
          <li><span>Username</span><strong><?= esc($user['username']) ?></strong></li>
          <li><span>Email</span><strong><?= esc($user['email']) ?></strong></li>
          <li><span>Gender</span><strong><?= esc(ucfirst($user['gender'])) ?></strong></li>
          <li><span>Mobile</span><strong><?= esc($user['mobile']) ?></strong></li>
        </ul>
        <a class="dashboard-link" href="<?= site_url('profile') ?>">Update profile <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="dashboard-card">
        <h3>Security Status</h3>
        <ul class="dashboard-list">
          <li><span>Account</span><strong><?= (int) $user['is_active'] === 1 ? 'Active' : 'Inactive' ?></strong></li>
          <li><span>Email Verified</span><strong><?= $user['email_verified_at'] ? 'Yes' : 'Pending' ?></strong></li>
          <li><span>Last Login</span><strong><?= $user['last_login_at'] ? esc(date('M d, Y H:i', strtotime($user['last_login_at']))) : 'First time' ?></strong></li>
        </ul>
        <a class="dashboard-link" href="<?= site_url('change-password') ?>">Strengthen password <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="dashboard-card">
        <h3>Next Steps</h3>
        <p class="dashboard-muted">Keep your profile updated so we can personalize your learning journey.</p>
        <div class="dashboard-actions">
          <a class="btn btn-primary" href="<?= site_url('courses') ?>">Explore Courses</a>
          <a class="btn btn-outline-light" href="<?= site_url('projects') ?>">View Projects</a>
        </div>
      </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
