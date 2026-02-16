<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Edit Course</h1>
      <p>Update content blocks, images, SEO, and visibility for <?= esc($course['title'] ?? 'course') ?>.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= site_url('admin/courses') ?>">Back to courses</a>
  </div>

  <?= $this->include('admin/course_crud/form') ?>
</section>
<?= $this->endSection() ?>
