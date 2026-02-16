<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<section class="admin-content">
  <div class="admin-page-header">
    <div>
      <h1>Courses</h1>
      <p>Create, manage, and publish course pages from the admin panel.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/courses/create') ?>">
      <i class="bi bi-plus-circle"></i>
      Create course
    </a>
  </div>

  <div class="admin-card">
    <form class="admin-search" method="get" action="<?= site_url('admin/courses') ?>">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input
          type="text"
          name="q"
          class="form-control"
          placeholder="Search by title, slug, or tagline"
          value="<?= esc($search ?? '') ?>"
        />
        <button class="btn btn-outline-dark" type="submit">Search</button>
        <?php if (! empty($search)): ?>
          <a class="btn btn-light" href="<?= site_url('admin/courses') ?>">Clear</a>
        <?php endif; ?>
      </div>
    </form>

    <?php
    $currentPage = isset($pager) ? $pager->getCurrentPage('courses') : 1;
    $perPage = 10;
    $rowNumber = ($currentPage - 1) * $perPage;
    ?>

    <div class="table-responsive admin-table-wrapper">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Thumbnail</th>
            <th>Title</th>
            <th>Slug</th>
            <th>Visibility</th>
            <th>Updated</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($courses)): ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No courses found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($courses as $index => $course): ?>
              <?php
              $thumbPath = trim((string) ($course['thumbnail_image'] ?? ''));
              $thumbUrl = ! empty($course['thumbnail_image'])
                  ? base_url('uploads/courses/' . ltrim(str_replace('\\', '/', $thumbPath), '/'))
                  : null;
              $visibility = $course['visibility'] ?? 'hidden';
              ?>
              <tr>
                <td><?= esc($rowNumber + $index + 1) ?></td>
                <td>
                  <?php if ($thumbUrl): ?>
                    <img src="<?= esc($thumbUrl) ?>" alt="Thumbnail" class="admin-course-table-thumb" />
                  <?php else: ?>
                    <span class="badge bg-light text-dark border">No image</span>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?= esc($course['title'] ?? '') ?></strong>
                  <?php if (! empty($course['tagline'])): ?>
                    <div class="small text-muted mt-1"><?= esc($course['tagline']) ?></div>
                  <?php endif; ?>
                </td>
                <td><code><?= esc($course['slug'] ?? '') ?></code></td>
                <td>
                  <?php if ($visibility === 'show'): ?>
                    <span class="badge bg-success-subtle text-success">Show</span>
                  <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                  <?php endif; ?>
                </td>
                <td><?= esc($course['updated_at'] ?? $course['created_at'] ?? '') ?></td>
                <td class="text-end">
                  <div class="admin-table-actions">
                    <a class="btn btn-sm btn-outline-dark" href="<?= site_url('admin/courses/' . $course['id'] . '/edit') ?>">
                      Edit
                    </a>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#courseDeleteModal"
                      data-course-delete
                      data-delete-url="<?= site_url('admin/courses/' . $course['id'] . '/delete') ?>"
                      data-course-title="<?= esc($course['title'] ?? 'this course', 'attr') ?>"
                    >
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php if (isset($pager)): ?>
      <div class="admin-pagination">
        <?= $pager->links('courses', 'admin') ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<div class="modal fade" id="courseDeleteModal" tabindex="-1" aria-labelledby="courseDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="courseDeleteModalLabel">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">Do you want to delete this course?</p>
        <p class="mb-0 text-muted">
          <strong data-course-delete-title>This course</strong>
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <form method="post" data-course-delete-form action="">
          <?= csrf_field() ?>
          <button class="btn btn-outline-danger" type="submit" data-course-delete-submit disabled>Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const deleteButtons = document.querySelectorAll('[data-course-delete]');
    const deleteForm = document.querySelector('[data-course-delete-form]');
    const deleteTitle = document.querySelector('[data-course-delete-title]');
    const deleteSubmit = document.querySelector('[data-course-delete-submit]');

    deleteButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const deleteUrl = button.getAttribute('data-delete-url');
        const courseTitle = button.getAttribute('data-course-title') || 'this course';

        if (deleteForm && deleteUrl) {
          deleteForm.setAttribute('action', deleteUrl);
        }

        if (deleteTitle) {
          deleteTitle.textContent = courseTitle;
        }

        if (deleteSubmit) {
          deleteSubmit.disabled = ! deleteUrl;
        }
      });
    });
  });
</script>
<?= $this->endSection() ?>
