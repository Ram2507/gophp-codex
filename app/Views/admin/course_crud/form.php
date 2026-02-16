<?php
$errors = session()->getFlashdata('errors') ?? [];
$course = $course ?? [];
$sections = $sections ?? [];
$isEdit = ! empty($course['id']);
$formAction = $isEdit ? site_url('admin/courses/' . (int) $course['id']) : site_url('admin/courses');
$submitLabel = $isEdit ? 'Update Course' : 'Create Course';

$value = static function (string $field, $default = '') use ($course) {
    return old($field, $course[$field] ?? $default);
};

$resolveRows = static function (array $fieldMap, array $existingRows): array {
    $hasOld = false;
    $sources = [];
    $maxRows = 0;

    foreach ($fieldMap as $input => $key) {
        $oldInput = old($input);
        $oldRows = is_array($oldInput) ? $oldInput : [];

        if ($oldRows !== []) {
            $hasOld = true;
        }

        $sources[$key] = $oldRows;
        $maxRows = max($maxRows, count($oldRows));
    }

    if (! $hasOld) {
        return $existingRows;
    }

    $rows = [];

    for ($index = 0; $index < $maxRows; $index++) {
        $row = [];

        foreach ($sources as $key => $values) {
            $row[$key] = trim((string) ($values[$index] ?? ''));
        }

        $rows[] = $row;
    }

    return $rows;
};

$quickInfoRows = $resolveRows(
    ['quick_info_icon' => 'icon_class', 'quick_info_label' => 'label', 'quick_info_value' => 'value'],
    $sections['quick_infos'] ?? []
);
$masteryRows = $resolveRows(
    ['mastery_title' => 'title', 'mastery_description' => 'description'],
    $sections['mastery_items'] ?? []
);
$highlightRows = $resolveRows(
    ['highlight_text' => 'highlight_text'],
    $sections['highlights'] ?? []
);
$curriculumRows = $resolveRows(
    ['curriculum_timeframe' => 'timeframe', 'curriculum_title' => 'title', 'curriculum_description' => 'description'],
    $sections['curriculum_items'] ?? []
);
$capstoneRows = $resolveRows(
    ['capstone_title' => 'title', 'capstone_description' => 'description'],
    $sections['capstone_projects'] ?? []
);
$audienceRows = $resolveRows(
    ['audience_title' => 'title', 'audience_description' => 'description'],
    $sections['audience_items'] ?? []
);

if ($quickInfoRows === []) {
    $quickInfoRows = [['icon_class' => 'bi bi-info-circle', 'label' => '', 'value' => '']];
}
if ($masteryRows === []) {
    $masteryRows = [['title' => '', 'description' => '']];
}
if ($highlightRows === []) {
    $highlightRows = [['highlight_text' => '']];
}
if ($curriculumRows === []) {
    $curriculumRows = [['timeframe' => '', 'title' => '', 'description' => '']];
}
if ($capstoneRows === []) {
    $capstoneRows = [['title' => '', 'description' => '']];
}
if ($audienceRows === []) {
    $audienceRows = [['title' => '', 'description' => '']];
}

$bannerPath = trim((string) ($course['banner_image'] ?? ''));
$thumbnailPath = trim((string) ($course['thumbnail_image'] ?? ''));
$bannerPreview = $bannerPath !== '' ? base_url('uploads/courses/' . ltrim(str_replace('\\', '/', $bannerPath), '/')) : null;
$thumbnailPreview = $thumbnailPath !== '' ? base_url('uploads/courses/' . ltrim(str_replace('\\', '/', $thumbnailPath), '/')) : null;
?>

<div class="admin-course-form">
  <form method="post" action="<?= esc($formAction) ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <?php if (isset($errors['form'])): ?>
      <div class="alert alert-danger mb-3" role="alert">
        <?= esc($errors['form']) ?>
      </div>
    <?php endif; ?>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Basic Information</h3>
        <p>Core details used on listing and detail pages.</p>
      </div>

      <div class="row g-3">
        <div class="col-lg-6">
          <label class="form-label">Course Title</label>
          <input type="text" name="title" class="form-control" value="<?= esc($value('title')) ?>" placeholder="Full Stack Web Development" />
          <?php if (isset($errors['title'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['title']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Slug</label>
          <input type="text" name="slug" class="form-control" value="<?= esc($value('slug')) ?>" placeholder="full-stack-web-development" data-slug-input />
          <div class="form-text">URL: /courses/your-slug</div>
          <?php if (isset($errors['slug'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['slug']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Tagline</label>
          <input type="text" name="tagline" class="form-control" value="<?= esc($value('tagline')) ?>" placeholder="Full Stack Web Development" />
          <?php if (isset($errors['tagline'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['tagline']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Visibility</label>
          <select name="visibility" class="form-select">
            <?php $visibilityValue = (string) $value('visibility', 'hidden'); ?>
            <option value="show" <?= $visibilityValue === 'show' ? 'selected' : '' ?>>Show</option>
            <option value="hidden" <?= $visibilityValue === 'hidden' ? 'selected' : '' ?>>Hidden</option>
          </select>
          <div class="form-text">Only `Show` courses appear on public pages.</div>
          <?php if (isset($errors['visibility'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['visibility']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Duration</label>
          <input type="text" name="duration_text" class="form-control" value="<?= esc($value('duration_text')) ?>" placeholder="14 Weeks" />
          <?php if (isset($errors['duration_text'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['duration_text']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Schedule</label>
          <input type="text" name="schedule_text" class="form-control" value="<?= esc($value('schedule_text')) ?>" placeholder="Weekdays 7:00 PM" />
          <?php if (isset($errors['schedule_text'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['schedule_text']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Mode</label>
          <input type="text" name="mode_text" class="form-control" value="<?= esc($value('mode_text')) ?>" placeholder="Online + Offline" />
          <?php if (isset($errors['mode_text'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['mode_text']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-12">
          <label class="form-label">Hero Heading</label>
          <input type="text" name="hero_heading" class="form-control" value="<?= esc($value('hero_heading')) ?>" placeholder="Become job-ready with modern web stacks." />
          <?php if (isset($errors['hero_heading'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['hero_heading']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-12">
          <label class="form-label">Hero Description</label>
          <textarea name="hero_description" class="form-control" rows="4" placeholder="Describe this course and outcomes."><?= esc($value('hero_description')) ?></textarea>
          <?php if (isset($errors['hero_description'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['hero_description']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Media Assets</h3>
        <p>Upload banner and thumbnail images for this course.</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <label class="form-label">Banner Image</label>
          <input type="file" name="banner_image" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp" />
          <div class="form-text">Allowed formats: JPG, PNG, WebP. Max size 4MB.</div>
          <?php if ($bannerPreview): ?>
            <img class="admin-course-preview-image mt-2" src="<?= esc($bannerPreview) ?>" alt="Banner preview" />
          <?php endif; ?>
          <?php if (isset($errors['banner_image'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['banner_image']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Thumbnail Image</label>
          <input type="file" name="thumbnail_image" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp" />
          <div class="form-text">Allowed formats: JPG, PNG, WebP. Max size 4MB.</div>
          <?php if ($thumbnailPreview): ?>
            <img class="admin-course-preview-image mt-2" src="<?= esc($thumbnailPreview) ?>" alt="Thumbnail preview" />
          <?php endif; ?>
          <?php if (isset($errors['thumbnail_image'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['thumbnail_image']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Quick Info</h3>
        <p>Small metadata cards shown near the hero content.</p>
      </div>
      <?php if (isset($errors['section_quick_info'])): ?>
        <div class="alert alert-danger py-2"><?= esc($errors['section_quick_info']) ?></div>
      <?php endif; ?>

      <div class="course-repeater" data-repeater>
        <div data-repeater-list>
          <?php foreach ($quickInfoRows as $row): ?>
            <div class="course-repeater-row" data-repeater-row>
              <div class="row g-3 align-items-end">
                <div class="col-lg-3">
                  <label class="form-label">Icon Class</label>
                  <input type="text" name="quick_info_icon[]" class="form-control" value="<?= esc($row['icon_class'] ?? '') ?>" placeholder="bi bi-calendar-event" />
                </div>
                <div class="col-lg-4">
                  <label class="form-label">Label</label>
                  <input type="text" name="quick_info_label[]" class="form-control" value="<?= esc($row['label'] ?? '') ?>" placeholder="Next Batch" />
                </div>
                <div class="col-lg-4">
                  <label class="form-label">Value</label>
                  <input type="text" name="quick_info_value[]" class="form-control" value="<?= esc($row['value'] ?? '') ?>" placeholder="Feb 24, 2026" />
                </div>
                <div class="col-lg-1 d-grid">
                  <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <template data-repeater-template>
          <div class="course-repeater-row" data-repeater-row>
            <div class="row g-3 align-items-end">
              <div class="col-lg-3">
                <label class="form-label">Icon Class</label>
                <input type="text" name="quick_info_icon[]" class="form-control" placeholder="bi bi-clock" />
              </div>
              <div class="col-lg-4">
                <label class="form-label">Label</label>
                <input type="text" name="quick_info_label[]" class="form-control" placeholder="Class Time" />
              </div>
              <div class="col-lg-4">
                <label class="form-label">Value</label>
                <input type="text" name="quick_info_value[]" class="form-control" placeholder="7:00 PM - 9:00 PM" />
              </div>
              <div class="col-lg-1 d-grid">
                <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
              </div>
            </div>
          </div>
        </template>

        <button type="button" class="btn btn-outline-dark btn-sm mt-3" data-add-row>
          <i class="bi bi-plus-lg"></i>
          Add quick info
        </button>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>What You Will Master</h3>
        <p>Add the core learning outcomes of this course.</p>
      </div>
      <div class="mb-3">
        <label class="form-label">Section Intro</label>
        <input type="text" name="mastery_intro" class="form-control" value="<?= esc($value('mastery_intro')) ?>" placeholder="Complete curriculum designed to make you production-ready." />
        <?php if (isset($errors['mastery_intro'])): ?>
          <div class="text-danger small mt-1"><?= esc($errors['mastery_intro']) ?></div>
        <?php endif; ?>
      </div>
      <?php if (isset($errors['section_mastery'])): ?>
        <div class="alert alert-danger py-2"><?= esc($errors['section_mastery']) ?></div>
      <?php endif; ?>

      <div class="course-repeater" data-repeater>
        <div data-repeater-list>
          <?php foreach ($masteryRows as $row): ?>
            <div class="course-repeater-row" data-repeater-row>
              <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                  <label class="form-label">Title</label>
                  <input type="text" name="mastery_title[]" class="form-control" value="<?= esc($row['title'] ?? '') ?>" placeholder="Frontend Foundations" />
                </div>
                <div class="col-lg-7">
                  <label class="form-label">Description</label>
                  <textarea name="mastery_description[]" class="form-control" rows="2" placeholder="HTML, CSS, Bootstrap, JavaScript, React, and Next.js."><?= esc($row['description'] ?? '') ?></textarea>
                </div>
                <div class="col-lg-1 d-grid">
                  <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <template data-repeater-template>
          <div class="course-repeater-row" data-repeater-row>
            <div class="row g-3 align-items-end">
              <div class="col-lg-4">
                <label class="form-label">Title</label>
                <input type="text" name="mastery_title[]" class="form-control" />
              </div>
              <div class="col-lg-7">
                <label class="form-label">Description</label>
                <textarea name="mastery_description[]" class="form-control" rows="2"></textarea>
              </div>
              <div class="col-lg-1 d-grid">
                <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
              </div>
            </div>
          </div>
        </template>

        <button type="button" class="btn btn-outline-dark btn-sm mt-3" data-add-row>
          <i class="bi bi-plus-lg"></i>
          Add mastery item
        </button>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Course Highlights</h3>
        <p>Short benefit points shown in checklist style.</p>
      </div>
      <div class="mb-3">
        <label class="form-label">Section Intro</label>
        <input type="text" name="highlights_intro" class="form-control" value="<?= esc($value('highlights_intro')) ?>" placeholder="Key outcomes and differentiators for learners." />
        <?php if (isset($errors['highlights_intro'])): ?>
          <div class="text-danger small mt-1"><?= esc($errors['highlights_intro']) ?></div>
        <?php endif; ?>
      </div>
      <?php if (isset($errors['section_highlights'])): ?>
        <div class="alert alert-danger py-2"><?= esc($errors['section_highlights']) ?></div>
      <?php endif; ?>

      <div class="course-repeater" data-repeater>
        <div data-repeater-list>
          <?php foreach ($highlightRows as $row): ?>
            <div class="course-repeater-row" data-repeater-row>
              <div class="row g-3 align-items-end">
                <div class="col-lg-11">
                  <label class="form-label">Highlight</label>
                  <input type="text" name="highlight_text[]" class="form-control" value="<?= esc($row['highlight_text'] ?? '') ?>" placeholder="120+ hours of live classes" />
                </div>
                <div class="col-lg-1 d-grid">
                  <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <template data-repeater-template>
          <div class="course-repeater-row" data-repeater-row>
            <div class="row g-3 align-items-end">
              <div class="col-lg-11">
                <label class="form-label">Highlight</label>
                <input type="text" name="highlight_text[]" class="form-control" />
              </div>
              <div class="col-lg-1 d-grid">
                <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
              </div>
            </div>
          </div>
        </template>

        <button type="button" class="btn btn-outline-dark btn-sm mt-3" data-add-row>
          <i class="bi bi-plus-lg"></i>
          Add highlight
        </button>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Download Detailed Syllabus</h3>
        <p>Set up CTA text and URL for syllabus download.</p>
      </div>
      <div class="row g-3">
        <div class="col-lg-6">
          <label class="form-label">Button Label</label>
          <input type="text" name="syllabus_button_label" class="form-control" value="<?= esc($value('syllabus_button_label', 'Download Detailed Syllabus')) ?>" placeholder="Download Detailed Syllabus" />
          <?php if (isset($errors['syllabus_button_label'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['syllabus_button_label']) ?></div>
          <?php endif; ?>
        </div>
        <div class="col-lg-6">
          <label class="form-label">Syllabus URL</label>
          <input type="text" name="syllabus_url" class="form-control" value="<?= esc($value('syllabus_url')) ?>" placeholder="https://example.com/syllabus.pdf" />
          <?php if (isset($errors['syllabus_url'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['syllabus_url']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Program Curriculum</h3>
        <p>Break down curriculum by phase or timeframe.</p>
      </div>
      <div class="mb-3">
        <label class="form-label">Section Intro</label>
        <input type="text" name="curriculum_intro" class="form-control" value="<?= esc($value('curriculum_intro')) ?>" placeholder="Structured curriculum divided into weekly modules." />
        <?php if (isset($errors['curriculum_intro'])): ?>
          <div class="text-danger small mt-1"><?= esc($errors['curriculum_intro']) ?></div>
        <?php endif; ?>
      </div>
      <?php if (isset($errors['section_curriculum'])): ?>
        <div class="alert alert-danger py-2"><?= esc($errors['section_curriculum']) ?></div>
      <?php endif; ?>

      <div class="course-repeater" data-repeater>
        <div data-repeater-list>
          <?php foreach ($curriculumRows as $row): ?>
            <div class="course-repeater-row" data-repeater-row>
              <div class="row g-3 align-items-end">
                <div class="col-lg-2">
                  <label class="form-label">Timeframe</label>
                  <input type="text" name="curriculum_timeframe[]" class="form-control" value="<?= esc($row['timeframe'] ?? '') ?>" placeholder="Weeks 1-3" />
                </div>
                <div class="col-lg-3">
                  <label class="form-label">Title</label>
                  <input type="text" name="curriculum_title[]" class="form-control" value="<?= esc($row['title'] ?? '') ?>" placeholder="Frontend Essentials" />
                </div>
                <div class="col-lg-6">
                  <label class="form-label">Description</label>
                  <textarea name="curriculum_description[]" class="form-control" rows="2" placeholder="Topics and outcomes for this phase."><?= esc($row['description'] ?? '') ?></textarea>
                </div>
                <div class="col-lg-1 d-grid">
                  <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <template data-repeater-template>
          <div class="course-repeater-row" data-repeater-row>
            <div class="row g-3 align-items-end">
              <div class="col-lg-2">
                <label class="form-label">Timeframe</label>
                <input type="text" name="curriculum_timeframe[]" class="form-control" />
              </div>
              <div class="col-lg-3">
                <label class="form-label">Title</label>
                <input type="text" name="curriculum_title[]" class="form-control" />
              </div>
              <div class="col-lg-6">
                <label class="form-label">Description</label>
                <textarea name="curriculum_description[]" class="form-control" rows="2"></textarea>
              </div>
              <div class="col-lg-1 d-grid">
                <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
              </div>
            </div>
          </div>
        </template>

        <button type="button" class="btn btn-outline-dark btn-sm mt-3" data-add-row>
          <i class="bi bi-plus-lg"></i>
          Add curriculum item
        </button>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Capstone Projects</h3>
        <p>Showcase project outcomes students build in this program.</p>
      </div>
      <div class="mb-3">
        <label class="form-label">Section Intro</label>
        <input type="text" name="capstone_intro" class="form-control" value="<?= esc($value('capstone_intro')) ?>" placeholder="Work on real-world builds to showcase in your portfolio." />
        <?php if (isset($errors['capstone_intro'])): ?>
          <div class="text-danger small mt-1"><?= esc($errors['capstone_intro']) ?></div>
        <?php endif; ?>
      </div>
      <?php if (isset($errors['section_capstone'])): ?>
        <div class="alert alert-danger py-2"><?= esc($errors['section_capstone']) ?></div>
      <?php endif; ?>

      <div class="course-repeater" data-repeater>
        <div data-repeater-list>
          <?php foreach ($capstoneRows as $row): ?>
            <div class="course-repeater-row" data-repeater-row>
              <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                  <label class="form-label">Title</label>
                  <input type="text" name="capstone_title[]" class="form-control" value="<?= esc($row['title'] ?? '') ?>" placeholder="Multi-vendor Marketplace" />
                </div>
                <div class="col-lg-7">
                  <label class="form-label">Description</label>
                  <textarea name="capstone_description[]" class="form-control" rows="2" placeholder="Project summary and expected outcome."><?= esc($row['description'] ?? '') ?></textarea>
                </div>
                <div class="col-lg-1 d-grid">
                  <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <template data-repeater-template>
          <div class="course-repeater-row" data-repeater-row>
            <div class="row g-3 align-items-end">
              <div class="col-lg-4">
                <label class="form-label">Title</label>
                <input type="text" name="capstone_title[]" class="form-control" />
              </div>
              <div class="col-lg-7">
                <label class="form-label">Description</label>
                <textarea name="capstone_description[]" class="form-control" rows="2"></textarea>
              </div>
              <div class="col-lg-1 d-grid">
                <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
              </div>
            </div>
          </div>
        </template>

        <button type="button" class="btn btn-outline-dark btn-sm mt-3" data-add-row>
          <i class="bi bi-plus-lg"></i>
          Add capstone project
        </button>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Who This Is For</h3>
        <p>Add audience personas relevant for this course.</p>
      </div>
      <div class="mb-3">
        <label class="form-label">Section Intro</label>
        <input type="text" name="audience_intro" class="form-control" value="<?= esc($value('audience_intro')) ?>" placeholder="Whether you are a student or professional, this course fits." />
        <?php if (isset($errors['audience_intro'])): ?>
          <div class="text-danger small mt-1"><?= esc($errors['audience_intro']) ?></div>
        <?php endif; ?>
      </div>
      <?php if (isset($errors['section_audience'])): ?>
        <div class="alert alert-danger py-2"><?= esc($errors['section_audience']) ?></div>
      <?php endif; ?>

      <div class="course-repeater" data-repeater>
        <div data-repeater-list>
          <?php foreach ($audienceRows as $row): ?>
            <div class="course-repeater-row" data-repeater-row>
              <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                  <label class="form-label">Title</label>
                  <input type="text" name="audience_title[]" class="form-control" value="<?= esc($row['title'] ?? '') ?>" placeholder="Final-year students" />
                </div>
                <div class="col-lg-7">
                  <label class="form-label">Description</label>
                  <textarea name="audience_description[]" class="form-control" rows="2" placeholder="Build a strong portfolio and interview confidence."><?= esc($row['description'] ?? '') ?></textarea>
                </div>
                <div class="col-lg-1 d-grid">
                  <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <template data-repeater-template>
          <div class="course-repeater-row" data-repeater-row>
            <div class="row g-3 align-items-end">
              <div class="col-lg-4">
                <label class="form-label">Title</label>
                <input type="text" name="audience_title[]" class="form-control" />
              </div>
              <div class="col-lg-7">
                <label class="form-label">Description</label>
                <textarea name="audience_description[]" class="form-control" rows="2"></textarea>
              </div>
              <div class="col-lg-1 d-grid">
                <button type="button" class="btn btn-outline-danger" data-remove-row title="Remove row"><i class="bi bi-trash"></i></button>
              </div>
            </div>
          </div>
        </template>

        <button type="button" class="btn btn-outline-dark btn-sm mt-3" data-add-row>
          <i class="bi bi-plus-lg"></i>
          Add audience item
        </button>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>Ready to Enroll?</h3>
        <p>Configure CTA content displayed at the bottom of the course page.</p>
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Heading</label>
          <input type="text" name="enroll_heading" class="form-control" value="<?= esc($value('enroll_heading', 'Ready to enroll?')) ?>" />
          <?php if (isset($errors['enroll_heading'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['enroll_heading']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="enroll_description" class="form-control" rows="3" placeholder="Get your seat in the next cohort and start building."><?= esc($value('enroll_description')) ?></textarea>
          <?php if (isset($errors['enroll_description'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['enroll_description']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Primary CTA Label</label>
          <input type="text" name="enroll_primary_label" class="form-control" value="<?= esc($value('enroll_primary_label')) ?>" placeholder="Book a Counseling Call" />
          <?php if (isset($errors['enroll_primary_label'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['enroll_primary_label']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Primary CTA URL</label>
          <input type="text" name="enroll_primary_url" class="form-control" value="<?= esc($value('enroll_primary_url')) ?>" placeholder="/contact" />
          <?php if (isset($errors['enroll_primary_url'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['enroll_primary_url']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Secondary CTA Label</label>
          <input type="text" name="enroll_secondary_label" class="form-control" value="<?= esc($value('enroll_secondary_label')) ?>" placeholder="Request a Callback" />
          <?php if (isset($errors['enroll_secondary_label'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['enroll_secondary_label']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Secondary CTA URL</label>
          <input type="text" name="enroll_secondary_url" class="form-control" value="<?= esc($value('enroll_secondary_url')) ?>" placeholder="/contact" />
          <?php if (isset($errors['enroll_secondary_url'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['enroll_secondary_url']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="admin-card admin-course-card">
      <div class="admin-course-card-header">
        <h3>SEO</h3>
        <p>Optimize title, description, robots, and social preview metadata.</p>
      </div>

      <div class="row g-3">
        <div class="col-lg-6">
          <label class="form-label">Meta Title</label>
          <input type="text" name="seo_meta_title" class="form-control" value="<?= esc($value('seo_meta_title')) ?>" placeholder="Full Stack Web Development Course | GoPHP" />
          <?php if (isset($errors['seo_meta_title'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_meta_title']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Meta Keywords</label>
          <input type="text" name="seo_meta_keywords" class="form-control" value="<?= esc($value('seo_meta_keywords')) ?>" placeholder="full stack, react, nodejs, php, laravel" />
          <?php if (isset($errors['seo_meta_keywords'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_meta_keywords']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-12">
          <label class="form-label">Meta Description</label>
          <textarea name="seo_meta_description" class="form-control" rows="3" placeholder="Learn full stack development with hands-on projects and job support."><?= esc($value('seo_meta_description')) ?></textarea>
          <?php if (isset($errors['seo_meta_description'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_meta_description']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-12">
          <label class="form-label">Canonical URL</label>
          <input type="text" name="seo_canonical_url" class="form-control" value="<?= esc($value('seo_canonical_url')) ?>" placeholder="https://example.com/courses/full-stack-web-development" />
          <?php if (isset($errors['seo_canonical_url'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_canonical_url']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Open Graph Title</label>
          <input type="text" name="seo_og_title" class="form-control" value="<?= esc($value('seo_og_title')) ?>" placeholder="Become Job-ready with Full Stack Development" />
          <?php if (isset($errors['seo_og_title'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_og_title']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Open Graph Description</label>
          <input type="text" name="seo_og_description" class="form-control" value="<?= esc($value('seo_og_description')) ?>" placeholder="Build production apps with mentor support and capstone projects." />
          <?php if (isset($errors['seo_og_description'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_og_description']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Robots - Index</label>
          <?php $robotsIndex = (string) $value('seo_robots_index', 1); ?>
          <select name="seo_robots_index" class="form-select">
            <option value="1" <?= $robotsIndex === '1' ? 'selected' : '' ?>>index</option>
            <option value="0" <?= $robotsIndex === '0' ? 'selected' : '' ?>>noindex</option>
          </select>
          <?php if (isset($errors['seo_robots_index'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_robots_index']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Robots - Follow</label>
          <?php $robotsFollow = (string) $value('seo_robots_follow', 1); ?>
          <select name="seo_robots_follow" class="form-select">
            <option value="1" <?= $robotsFollow === '1' ? 'selected' : '' ?>>follow</option>
            <option value="0" <?= $robotsFollow === '0' ? 'selected' : '' ?>>nofollow</option>
          </select>
          <?php if (isset($errors['seo_robots_follow'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['seo_robots_follow']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="admin-card admin-course-card admin-course-submit-card">
      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-save"></i>
          <?= esc($submitLabel) ?>
        </button>
        <a class="btn btn-outline-dark" href="<?= site_url('admin/courses') ?>">Cancel</a>
      </div>
    </div>
  </form>
</div>

<script>
  (() => {
    const slugify = (text) => text
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/[\s-]+/g, '-')
      .replace(/^-+|-+$/g, '');

    const titleInput = document.querySelector('input[name="title"]');
    const slugInput = document.querySelector('[data-slug-input]');

    if (titleInput && slugInput) {
      const initialSlug = slugInput.value.trim();
      let manualSlug = initialSlug !== '';

      slugInput.addEventListener('input', () => {
        manualSlug = slugInput.value.trim() !== '';
      });

      titleInput.addEventListener('input', () => {
        if (!manualSlug) {
          slugInput.value = slugify(titleInput.value);
        }
      });
    }

    document.querySelectorAll('[data-repeater]').forEach((repeater) => {
      const list = repeater.querySelector('[data-repeater-list]');
      const template = repeater.querySelector('template[data-repeater-template]');
      const addButton = repeater.querySelector('[data-add-row]');

      if (!list || !template || !addButton) {
        return;
      }

      const clearRowInputs = (row) => {
        row.querySelectorAll('input, textarea, select').forEach((input) => {
          if (input.tagName === 'SELECT') {
            input.selectedIndex = 0;
          } else {
            input.value = '';
          }
        });
      };

      repeater.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLElement)) {
          return;
        }

        const removeButton = target.closest('[data-remove-row]');

        if (removeButton) {
          const row = removeButton.closest('[data-repeater-row]');
          if (!row) {
            return;
          }

          const rows = list.querySelectorAll('[data-repeater-row]');

          if (rows.length === 1) {
            clearRowInputs(row);
            return;
          }

          row.remove();
        }
      });

      addButton.addEventListener('click', () => {
        const fragment = template.content.cloneNode(true);
        list.appendChild(fragment);
      });
    });
  })();
</script>
