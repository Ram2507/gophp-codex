<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Edit User</h1>
      <p>Update account details for <?= esc($user['username'] ?? 'user') ?>.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= site_url('admin/users') ?>">Back to users</a>
  </div>

  <div class="admin-card admin-form-card">
    <?= $this->include('partials/user_form', [
      'formAction' => site_url('admin/users/' . $user['id']),
      'submitLabel' => 'Update User',
      'isAdminForm' => true,
      'showPassword' => false,
      'user' => $user,
    ]) ?>
  </div>
</section>
<?= $this->endSection() ?>
