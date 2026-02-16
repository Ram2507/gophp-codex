<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Create User</h1>
      <p>Use the same registration form to onboard a new user.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= site_url('admin/users') ?>">Back to users</a>
  </div>

  <div class="admin-card admin-form-card">
    <?= $this->include('partials/user_form', [
      'formAction' => site_url('admin/users'),
      'submitLabel' => 'Create User',
      'isAdminForm' => true,
      'showPassword' => true,
      'defaultAcceptTerms' => true,
    ]) ?>
  </div>
</section>
<?= $this->endSection() ?>
