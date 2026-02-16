<?php
$active = $active ?? '';
$user = $user ?? [];
$avatarUrl = ! empty($user['avatar']) ? base_url('uploads/avatars/' . $user['avatar']) : null;
$initial = isset($user['username']) ? strtoupper(substr($user['username'], 0, 1)) : '?';
?>
<aside class="dashboard-sidebar">
  <div class="sidebar-profile">
    <?php if ($avatarUrl): ?>
      <img class="sidebar-avatar" src="<?= esc($avatarUrl) ?>" alt="Avatar" />
    <?php else: ?>
      <div class="sidebar-avatar sidebar-avatar-fallback"><?= esc($initial) ?></div>
    <?php endif; ?>
    <div>
      <div class="sidebar-name"><?= esc($user['username'] ?? 'User') ?></div>
      <div class="sidebar-email"><?= esc($user['email'] ?? '') ?></div>
    </div>
  </div>
  <div class="sidebar-header">
    <div class="sidebar-title">Account Menu</div>
    <div class="sidebar-subtitle">Manage your profile</div>
  </div>
  <nav class="sidebar-menu">
    <a class="sidebar-link <?= $active === 'profile' ? 'active' : '' ?>" href="<?= site_url('profile') ?>">
      <i class="bi bi-person"></i>
      Edit Profile
    </a>
    <a class="sidebar-link <?= $active === 'change-password' ? 'active' : '' ?>" href="<?= site_url('change-password') ?>">
      <i class="bi bi-shield-lock"></i>
      Change Password
    </a>
    <a class="sidebar-link <?= $active === 'avatar' ? 'active' : '' ?>" href="<?= site_url('avatar') ?>">
      <i class="bi bi-camera"></i>
      Upload Avatar
    </a>
    <form method="post" action="<?= site_url('logout') ?>" class="sidebar-logout">
      <?= csrf_field() ?>
      <button class="sidebar-link logout" type="submit">
        <i class="bi bi-box-arrow-right"></i>
        Logout
      </button>
    </form>
  </nav>
</aside>
