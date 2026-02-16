<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$courses = $courses ?? [];
$featuredCourseUrl = ! empty($courses) && ! empty($courses[0]['slug'])
    ? site_url('courses/' . $courses[0]['slug'])
    : site_url('contact');
$courseCount = count($courses);
?>
    <header class="inner-hero inner-hero--courses">
      <div class="container">
        <div class="row align-items-center gy-5">
          <div class="col-lg-7">
            <p class="eyebrow"><i class="bi bi-book"></i> Courses & Tracks</p>
            <h1 class="display-4 fw-bold">Choose a modern path. Build with confidence.</h1>
            <p class="lead">
              Learn in-demand stacks with guided projects, mentor feedback, and job support. Pick a single skill
              or follow a full-stack track designed for 2026 hiring needs.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-primary btn-lg" href="<?= site_url('contact') ?>">Get Course Advice</a>
              <a class="btn btn-outline-light btn-lg" href="<?= esc($featuredCourseUrl) ?>">View Sample Syllabus</a>
            </div>
            <div class="inner-stats">
              <div class="inner-stat">
                <span>Catalog</span>
                <strong><?= $courseCount > 0 ? esc((string) $courseCount . ' Courses') : 'Catalog Updating' ?></strong>
              </div>
              <div class="inner-stat">
                <span>Format</span>
                <strong>Hybrid Labs</strong>
              </div>
              <div class="inner-stat">
                <span>Support</span>
                <strong>Career Coaching</strong>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="inner-hero-card">
              <h5>Course Finder</h5>
              <p class="text-muted mb-3">Quick filters to plan your learning journey.</p>
              <div class="pill-group mb-3">
                <span>Frontend</span>
                <span>Backend</span>
                <span>Full Stack</span>
                <span>Data</span>
                <span>Mobile</span>
              </div>
              <div class="info-grid">
                <div class="info-card">
                  <i class="bi bi-calendar-event"></i>
                  <div>
                    <span>Next Start</span>
                    <strong>Feb 24, 2026</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-clock"></i>
                  <div>
                    <span>Schedule</span>
                    <strong>Weekdays + Weekends</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-people"></i>
                  <div>
                    <span>Batch Size</span>
                    <strong>15 Learners</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-lightning"></i>
                  <div>
                    <span>Focus</span>
                    <strong>Projects + Job Support</strong>
                  </div>
                </div>
              </div>
              <div class="d-grid gap-2 mt-3">
                <a class="btn btn-primary" href="<?= site_url('contact') ?>">Get Personalized Plan</a>
                <a class="btn btn-outline-primary" href="<?= esc($featuredCourseUrl) ?>">Download Syllabus</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <section class="section">
      <div class="container">
        <div class="section-heading">
          <h2>Course Categories</h2>
          <p>Pick the lane that matches your career goal and time commitment.</p>
        </div>
        <div class="row g-3">
          <div class="col-md-6 col-lg-3">
            <div class="channel-card">
              <i class="bi bi-window"></i>
              <div>
                <h6 class="mb-1">UI & Frontend</h6>
                <p class="mb-0 text-muted">HTML, CSS, React, Next.js</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="channel-card">
              <i class="bi bi-hdd-network"></i>
              <div>
                <h6 class="mb-1">Backend & APIs</h6>
                <p class="mb-0 text-muted">Node.js, PHP, Laravel</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="channel-card">
              <i class="bi bi-graph-up"></i>
              <div>
                <h6 class="mb-1">Data & AI</h6>
                <p class="mb-0 text-muted">Python, ML, Analytics</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="channel-card">
              <i class="bi bi-phone"></i>
              <div>
                <h6 class="mb-1">Mobile Apps</h6>
                <p class="mb-0 text-muted">React Native, Flutter</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <main>
      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>All Courses</h2>
            <p>Each course includes projects, assessments, and mentor feedback to keep you job-ready.</p>
          </div>
          <div class="row g-4">
            <?php if (empty($courses)): ?>
              <div class="col-12">
                <div class="course-card">
                  <h5>No published courses yet</h5>
                  <p class="mb-0">Set visibility to <strong>Show</strong> from admin to list courses here.</p>
                </div>
              </div>
            <?php else: ?>
              <?php foreach ($courses as $course): ?>
                <?php
                $courseSlug = trim((string) ($course['slug'] ?? ''));
                $courseUrl = $courseSlug !== '' ? site_url('courses/' . $courseSlug) : site_url('courses');
                $thumbPath = trim((string) ($course['thumbnail_image'] ?? ''));
                $courseThumb = $thumbPath !== '' ? base_url('uploads/courses/' . ltrim(str_replace('\\', '/', $thumbPath), '/')) : null;
                $cardSummary = trim((string) ($course['tagline'] ?? ''));
                if ($cardSummary === '') {
                    $cardSummary = trim((string) ($course['hero_description'] ?? ''));
                }
                $cardSummary = $cardSummary !== '' ? substr($cardSummary, 0, 130) . (strlen($cardSummary) > 130 ? '...' : '') : 'Explore this program in detail.';
                ?>
                <div class="col-md-6 col-lg-4 reveal">
                  <a class="course-card course-card-link" href="<?= esc($courseUrl) ?>" aria-label="View <?= esc($course['title'] ?? 'course') ?> details">
                    <?php if ($courseThumb): ?>
                      <img src="<?= esc($courseThumb) ?>" alt="<?= esc($course['title'] ?? 'Course image') ?>" class="course-list-thumb" />
                    <?php endif; ?>
                    <h5><?= esc($course['title'] ?? '') ?></h5>
                    <p><?= esc($cardSummary) ?></p>
                    <div class="d-flex flex-wrap gap-2">
                      <?php if (! empty($course['duration_text'])): ?>
                        <span class="chip"><?= esc($course['duration_text']) ?></span>
                      <?php endif; ?>
                      <?php if (! empty($course['schedule_text'])): ?>
                        <span class="chip"><?= esc($course['schedule_text']) ?></span>
                      <?php endif; ?>
                      <?php if (! empty($course['mode_text'])): ?>
                        <span class="chip"><?= esc($course['mode_text']) ?></span>
                      <?php endif; ?>
                    </div>
                    <div class="course-link-row">
                      <span>View details</span>
                      <i class="bi bi-arrow-right"></i>
                    </div>
                  </a>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading">
            <h2>Why learners choose GoPHP</h2>
            <p>We combine mentorship, project delivery, and hiring support to accelerate outcomes.</p>
          </div>
          <div class="feature-grid">
            <div class="service-card">
              <i class="bi bi-people"></i>
              <h5>Mentor-led learning</h5>
              <p>Every cohort includes live sessions, code reviews, and real project walkthroughs.</p>
            </div>
            <div class="service-card">
              <i class="bi bi-clipboard-check"></i>
              <h5>Assessment sprints</h5>
              <p>Weekly checkpoints ensure you are ready for production-level interviews.</p>
            </div>
            <div class="service-card">
              <i class="bi bi-briefcase"></i>
              <h5>Job support</h5>
              <p>Resume labs, mock interviews, and placement support built in.</p>
            </div>
            <div class="service-card">
              <i class="bi bi-cloud-arrow-up"></i>
              <h5>Deployment ready</h5>
              <p>Launch projects to the cloud with CI/CD pipelines and best practices.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>Upcoming Batches</h2>
            <p>Multiple schedules designed for students and working professionals.</p>
          </div>
          <div class="row g-3">
            <div class="col-md-6 col-lg-3">
              <div class="batch-card">
                <h6>Weekday Evening</h6>
                <p class="mb-1">Start: Feb 24, 2026</p>
                <p class="mb-0">7:00 PM - 9:00 PM</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="batch-card">
                <h6>Weekend Pro</h6>
                <p class="mb-1">Start: Mar 2, 2026</p>
                <p class="mb-0">Sat & Sun, 10:00 AM</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="batch-card">
                <h6>Fast Track</h6>
                <p class="mb-1">Start: Mar 10, 2026</p>
                <p class="mb-0">Mon-Fri, 6:30 PM</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="batch-card">
                <h6>Offline Lab</h6>
                <p class="mb-1">Start: Mar 16, 2026</p>
                <p class="mb-0">Hyderabad Campus</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="course-panel cta-panel">
            <div>
              <h3>Need help picking the right track?</h3>
              <p class="mb-0">Talk to our advisors and get a personalized roadmap in 24 hours.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-primary" href="<?= site_url('contact') ?>">Book Free Counseling</a>
              <a class="btn btn-outline-light" href="<?= esc($featuredCourseUrl) ?>">View Course Details</a>
            </div>
          </div>
        </div>
      </section>
    </main>
<?= $this->endSection() ?>
