<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Users</h1>
      <p>Search, update, and manage registered users.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/users/create') ?>">
      <i class="bi bi-person-plus"></i>
      Create user
    </a>
  </div>

  <div class="admin-card">
    <form class="admin-search" method="get" action="<?= site_url('admin/users') ?>">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input
          type="text"
          name="q"
          class="form-control"
          placeholder="Search by username, email, or mobile"
          value="<?= esc($search ?? '') ?>"
        />
        <button class="btn btn-outline-dark" type="submit">Search</button>
        <?php if (! empty($search)): ?>
          <a class="btn btn-light" href="<?= site_url('admin/users') ?>">Clear</a>
        <?php endif; ?>
      </div>
    </form>

    <?php
    $currentPage = isset($pager) ? $pager->getCurrentPage('users') : 1;
    $perPage = 10;
    $rowNumber = ($currentPage - 1) * $perPage;
    ?>
    <div class="table-responsive admin-table-wrapper">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Username</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Role</th>
            <th>Status</th>
            <th>Joined</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($users)): ?>
            <tr>
              <td colspan="8" class="text-center text-muted py-4">No users found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($users as $index => $user): ?>
              <tr>
                <td><?= esc($rowNumber + $index + 1) ?></td>
                <td><?= esc($user['username'] ?? '') ?></td>
                <td><?= esc($user['email'] ?? '') ?></td>
                <td><?= esc($user['mobile'] ?? '') ?></td>
                <td><span class="badge bg-light text-dark border"><?= esc($user['role'] ?? 'user') ?></span></td>
                <td>
                  <?php if ((int) ($user['is_active'] ?? 0) === 1): ?>
                    <span class="badge bg-success-subtle text-success">Active</span>
                  <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                  <?php endif; ?>
                </td>
                <td><?= esc($user['created_at'] ?? '') ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-dark" href="<?= site_url('admin/users/' . $user['id'] . '/edit') ?>">
                    Edit
                  </a>
                  <form class="d-inline" method="post" action="<?= site_url('admin/users/' . $user['id'] . '/delete') ?>" onsubmit="return confirm('Delete this user?');">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php if (isset($pager)): ?>
      <div class="admin-pagination">
        <?= $pager->links('users', 'admin') ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
