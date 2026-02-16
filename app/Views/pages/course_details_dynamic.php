<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$course = $course ?? [];
$quickInfos = $quickInfos ?? [];
$masteryItems = $masteryItems ?? [];
$highlightItems = $highlightItems ?? [];
$curriculumItems = $curriculumItems ?? [];
$capstoneProjects = $capstoneProjects ?? [];
$audienceItems = $audienceItems ?? [];

$bannerUrl = ! empty($course['banner_image']) ? base_url('uploads/courses/' . $course['banner_image']) : null;

$resolveHref = static function (?string $url, string $fallback = ''): string {
    $value = trim((string) $url);

    if ($value === '') {
        return $fallback;
    }

    if (preg_match('#^(https?:|mailto:|tel:)#i', $value) === 1) {
        return $value;
    }

    if (strpos($value, '#') === 0) {
        return $value;
    }

    return site_url(ltrim($value, '/'));
};

$syllabusLabel = trim((string) ($course['syllabus_button_label'] ?? 'Download Detailed Syllabus'));
$syllabusUrl = $resolveHref($course['syllabus_url'] ?? '', '');
$enrollPrimaryUrl = $resolveHref($course['enroll_primary_url'] ?? '', site_url('contact'));
$enrollSecondaryUrl = $resolveHref($course['enroll_secondary_url'] ?? '', site_url('contact'));

if ($quickInfos === []) {
    $quickInfos = [
        ['icon_class' => 'bi bi-clock', 'label' => 'Duration', 'value' => (string) ($course['duration_text'] ?? 'N/A')],
        ['icon_class' => 'bi bi-calendar-event', 'label' => 'Schedule', 'value' => (string) ($course['schedule_text'] ?? 'N/A')],
        ['icon_class' => 'bi bi-wifi', 'label' => 'Mode', 'value' => (string) ($course['mode_text'] ?? 'N/A')],
    ];
}
?>

<header class="course-hero"<?= $bannerUrl ? ' style="background-image: linear-gradient(160deg, rgba(6, 22, 46, 0.86), rgba(5, 31, 66, 0.78)), url(\'' . esc($bannerUrl, 'attr') . '\'); background-size: cover; background-position: center;"' : '' ?>>
  <span class="course-hero-glow"></span>
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-7">
        <span class="course-tag"><i class="bi bi-stars"></i> <?= esc($course['tagline'] ?? ($course['title'] ?? 'Course')) ?></span>
        <h1 class="display-5 fw-bold"><?= esc($course['hero_heading'] ?? ($course['title'] ?? 'Course')) ?></h1>
        <p class="lead"><?= esc($course['hero_description'] ?? '') ?></p>

        <div class="course-badges">
          <?php if (! empty($course['duration_text'])): ?>
            <span class="badge-soft"><i class="bi bi-clock"></i> <?= esc($course['duration_text']) ?></span>
          <?php endif; ?>
          <?php if (! empty($course['schedule_text'])): ?>
            <span class="badge-soft"><i class="bi bi-calendar-event"></i> <?= esc($course['schedule_text']) ?></span>
          <?php endif; ?>
          <?php if (! empty($course['mode_text'])): ?>
            <span class="badge-soft"><i class="bi bi-wifi"></i> <?= esc($course['mode_text']) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="course-hero-card">
          <div class="course-panel-header">
            <div>
              <h4>Quick Info</h4>
              <p class="mb-0">Everything you need before you enroll.</p>
            </div>
          </div>

          <div class="info-grid">
            <?php foreach ($quickInfos as $item): ?>
              <div class="info-card">
                <i class="<?= esc($item['icon_class'] ?? 'bi bi-info-circle') ?>"></i>
                <div>
                  <span><?= esc($item['label'] ?? '') ?></span>
                  <strong><?= esc($item['value'] ?? '') ?></strong>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="d-grid gap-2 mt-3">
            <a class="btn btn-primary" href="<?= esc(site_url('contact')) ?>">Talk to Advisor</a>
            <?php if ($syllabusUrl !== ''): ?>
              <a class="btn btn-outline-light" href="<?= esc($syllabusUrl) ?>" target="_blank" rel="noopener">
                <?= esc($syllabusLabel) ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<main>
  <section class="section">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="section-heading">
            <h2>What you will master</h2>
            <p><?= esc($course['mastery_intro'] ?? 'Comprehensive, practical modules built for industry readiness.') ?></p>
          </div>

          <div class="row g-4">
            <?php if ($masteryItems === []): ?>
              <div class="col-12">
                <div class="service-card">
                  <p class="mb-0">Curriculum details will be published soon.</p>
                </div>
              </div>
            <?php else: ?>
              <?php foreach ($masteryItems as $item): ?>
                <div class="col-md-6">
                  <div class="service-card">
                    <h5><?= esc($item['title'] ?? '') ?></h5>
                    <p><?= esc($item['description'] ?? '') ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="course-panel">
            <h5>Course Highlights</h5>
            <p><?= esc($course['highlights_intro'] ?? 'What makes this program outcome-oriented.') ?></p>
            <ul class="list-unstyled check-list">
              <?php if ($highlightItems === []): ?>
                <li><i class="bi bi-check2"></i> Highlights will be updated soon</li>
              <?php else: ?>
                <?php foreach ($highlightItems as $item): ?>
                  <li><i class="bi bi-check2"></i> <?= esc($item['highlight_text'] ?? '') ?></li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>

            <?php if ($syllabusUrl !== ''): ?>
              <div class="d-grid mt-3">
                <a class="btn btn-outline-primary" href="<?= esc($syllabusUrl) ?>" target="_blank" rel="noopener">
                  <?= esc($syllabusLabel) ?>
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-heading">
        <h2>Program curriculum</h2>
        <p><?= esc($course['curriculum_intro'] ?? 'Structured curriculum with milestones and projects.') ?></p>
      </div>

      <div class="row g-4">
        <?php if ($curriculumItems === []): ?>
          <div class="col-12">
            <div class="timeline-card">
              <h6>Curriculum will be announced soon.</h6>
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($curriculumItems as $item): ?>
            <div class="col-md-6 col-lg-3">
              <div class="timeline-card">
                <span><?= esc($item['timeframe'] ?? '') ?></span>
                <h6><?= esc($item['title'] ?? '') ?></h6>
                <p><?= esc($item['description'] ?? '') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-heading">
        <h2>Capstone projects</h2>
        <p><?= esc($course['capstone_intro'] ?? 'Portfolio-focused projects to prove your skills.') ?></p>
      </div>

      <div class="row g-4">
        <?php if ($capstoneProjects === []): ?>
          <div class="col-12">
            <div class="project-card">
              <p class="mb-0">Capstone projects will be listed soon.</p>
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($capstoneProjects as $project): ?>
            <div class="col-md-6 col-lg-4 reveal">
              <div class="project-card">
                <h5><?= esc($project['title'] ?? '') ?></h5>
                <p><?= esc($project['description'] ?? '') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-heading">
        <h2>Who this is for</h2>
        <p><?= esc($course['audience_intro'] ?? 'Designed for learners at multiple career stages.') ?></p>
      </div>

      <div class="row g-4">
        <?php if ($audienceItems === []): ?>
          <div class="col-12">
            <div class="path-card">
              <p class="mb-0">Audience details will be added soon.</p>
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($audienceItems as $item): ?>
            <div class="col-md-6 col-lg-3">
              <div class="path-card">
                <h6><?= esc($item['title'] ?? '') ?></h6>
                <p><?= esc($item['description'] ?? '') ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="course-panel cta-panel">
        <div>
          <h3><?= esc($course['enroll_heading'] ?? 'Ready to enroll?') ?></h3>
          <p class="mb-0"><?= esc($course['enroll_description'] ?? 'Get your seat in the next cohort and start building.') ?></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-primary" href="<?= esc($enrollPrimaryUrl) ?>">
            <?= esc($course['enroll_primary_label'] ?? 'Book a Counseling Call') ?>
          </a>
          <a class="btn btn-outline-light" href="<?= esc($enrollSecondaryUrl) ?>">
            <?= esc($course['enroll_secondary_label'] ?? 'Request a Callback') ?>
          </a>
        </div>
      </div>
    </div>
  </section>
</main>
<?= $this->endSection() ?>
