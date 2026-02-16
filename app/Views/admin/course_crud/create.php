<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Create Course</h1>
      <p>Set up all course sections, media assets, SEO, and visibility.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= site_url('admin/courses') ?>">Back to courses</a>
  </div>

  <?= $this->include('admin/course_crud/form') ?>
</section>
<?= $this->endSection() ?>
