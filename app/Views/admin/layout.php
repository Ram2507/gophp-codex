<?php
$active = $active ?? '';
$session = session();
$currentUser = $session->get('user') ?? [];
$username = $currentUser['username'] ?? 'Admin';
$email = $currentUser['email'] ?? '';
$initial = strtoupper(substr($username, 0, 1));
$currentPath = trim(service('request')->getUri()->getPath(), '/');
$isUsersCreate = $currentPath === 'admin/users/create';
$isUsersList = $currentPath === 'admin/users' || preg_match('#^admin/users/\d+/edit$#', $currentPath) === 1;
$isCoursesCreate = $currentPath === 'admin/courses/create';
$isCoursesList = $currentPath === 'admin/courses' || preg_match('#^admin/courses/\d+/edit$#', $currentPath) === 1;
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= esc($title ?? 'Admin') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>" />
  </head>
  <body class="admin-body">
    <div class="admin-shell">
      <aside class="admin-sidebar">
        <div class="admin-brand">
          <span class="brand-mark">GoPHP</span>
          <span class="brand-label">Admin</span>
        </div>
        <nav class="admin-nav">
          <a class="admin-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('admin') ?>">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
          </a>

          <div class="admin-section">
            <button class="admin-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#adminContent" aria-expanded="true">
              <span>Content</span>
              <i class="bi bi-chevron-down"></i>
            </button>
            <div class="collapse show" id="adminContent">
              <div class="admin-subnav">
                <a class="admin-sublink <?= $isCoursesCreate ? 'active' : '' ?>" href="<?= site_url('admin/courses/create') ?>">
                  <span>Courses</span>
                  <small>Create</small>
                </a>
                <a class="admin-sublink <?= $isCoursesList ? 'active' : '' ?>" href="<?= site_url('admin/courses') ?>">
                  <span>Courses</span>
                  <small>View</small>
                </a>
              </div>
            </div>
          </div>

          <div class="admin-section">
            <button class="admin-section-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#adminUsers" aria-expanded="true">
              <span>User Management</span>
              <i class="bi bi-chevron-down"></i>
            </button>
            <div class="collapse show" id="adminUsers">
              <div class="admin-subnav">
                <a class="admin-sublink <?= $isUsersCreate ? 'active' : '' ?>" href="<?= site_url('admin/users/create') ?>">
                  <span>Users</span>
                  <small>Create</small>
                </a>
                <a class="admin-sublink <?= $isUsersList ? 'active' : '' ?>" href="<?= site_url('admin/users') ?>">
                  <span>Users</span>
                  <small>View</small>
                </a>
              </div>
            </div>
          </div>

          <a class="admin-link" href="#">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
          </a>
        </nav>
      </aside>

      <div class="admin-overlay" data-admin-overlay></div>

      <div class="admin-main">
        <header class="admin-topbar">
          <button class="admin-toggle" type="button" data-admin-toggle>
            <i class="bi bi-list"></i>
          </button>
          <div class="admin-topbar-info">
            <span class="admin-greeting">Welcome back</span>
            <strong><?= esc($username) ?></strong>
          </div>
          <div class="admin-topbar-actions">
            <div class="dropdown admin-user-menu">
              <button
                class="admin-user-trigger"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <span class="admin-avatar"><?= esc($initial) ?></span>
              </button>
              <div class="dropdown-menu dropdown-menu-end admin-user-dropdown">
                <div class="admin-user-dropdown-head">
                  <span class="admin-user-icon"><i class="bi bi-person-circle"></i></span>
                  <div>
                    <strong><?= esc($username) ?></strong>
                    <small><?= esc($email) ?></small>
                  </div>
                </div>

                <div class="admin-user-dropdown-themes">
                  <button class="admin-theme-chip" type="button" title="Light mode">
                    <i class="bi bi-brightness-high"></i>
                  </button>
                  <button class="admin-theme-chip" type="button" title="Dark mode">
                    <i class="bi bi-moon-stars"></i>
                  </button>
                  <button class="admin-theme-chip active" type="button" title="System mode">
                    <i class="bi bi-display"></i>
                  </button>
                </div>

                <a class="dropdown-item admin-user-item" href="<?= site_url('admin/change-password') ?>">
                  <i class="bi bi-key"></i>
                  <span>Change Password</span>
                </a>

                <div class="dropdown-divider"></div>

                <form method="post" action="<?= site_url('logout') ?>">
                  <?= csrf_field() ?>
                  <button class="dropdown-item admin-user-item" type="submit">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Sign out</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </header>

        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
      </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
      crossorigin="anonymous"
    ></script>
    <script>
      const adminToggle = document.querySelector('[data-admin-toggle]');
      const adminOverlay = document.querySelector('[data-admin-overlay]');

      const toggleAdminNav = () => {
        document.body.classList.toggle('admin-nav-open');
      };

      if (adminToggle) {
        adminToggle.addEventListener('click', toggleAdminNav);
      }

      if (adminOverlay) {
        adminOverlay.addEventListener('click', toggleAdminNav);
      }
    </script>
  </body>
</html>
