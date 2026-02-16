<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$courses = $courses ?? [];
$homeCourses = array_slice($courses, 0, 6);
?>
    <header class="hero">
      <div class="container">
        <div class="row align-items-center gy-5">
          <div class="col-lg-6">
            <p class="eyebrow"><i class="bi bi-stars"></i> Skill up with industry-ready training</p>
            <h1 class="display-4 fw-bold">
              Build career-ready <span class="gradient-text">web & mobile</span> skills fast.
            </h1>
            <p class="lead text-muted">
              GoPHP delivers hands-on training, job support, and modern development services for
              startups and enterprises. Learn by building real products with mentors.
            </p>
            <div class="d-flex flex-wrap gap-3 mt-4">
              <a class="btn btn-primary btn-lg" href="<?= site_url('courses') ?>">Explore Courses</a>
              <a class="btn btn-outline-light btn-lg" href="<?= site_url('contact') ?>">Talk to an Advisor</a>
            </div>
            <div class="hero-metrics mt-5">
              <div>
                <h5>10K+</h5>
                <p>Successful learners</p>
              </div>
              <div>
                <h5>350+</h5>
                <p>Sessions</p>
              </div>
              <div>
                <h5>75%</h5>
                <p>Got Placed</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-card shadow-lg">
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Upcoming Cohort</h6>
                <span class="badge text-bg-warning">Limited seats</span>
              </div>
              <h3 class="mt-3">Full Stack + Job Support</h3>
              <p class="text-muted">
                12-week mentor-led program with resume reviews, mock interviews, and live capstones.
              </p>
              <div class="row g-3">
                <div class="col-6">
                  <div class="mini-card">
                    <i class="bi bi-laptop"></i>
                    <span>Daily live coding</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="mini-card">
                    <i class="bi bi-rocket"></i>
                    <span>Career acceleration</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="mini-card">
                    <i class="bi bi-phone"></i>
                    <span>Mobile app labs</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="mini-card">
                    <i class="bi bi-globe"></i>
                    <span>Deploy to cloud</span>
                  </div>
                </div>
              </div>
              <div class="d-flex gap-2 mt-4">
                <span class="chip">Python</span>
                <span class="chip">Data Science</span>
                <span class="chip">React</span>
                <span class="chip">Next.js</span>
                <span class="chip">Node.js</span>
                <span class="chip">MongoDB</span>
                <span class="chip">Laravel</span>
              </div>
            </div>
            <div class="floating-tag">
              <i class="bi bi-award"></i> 92% placement assistance success
            </div>
          </div>
        </div>
      </div>
      <div class="hero-blur"></div>
    </header>

    <section class="trusted">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-lg-4">
            <h6 class="text-uppercase text-muted">Trusted by teams and learners</h6>
            <p class="mb-0">Product teams, startups, and freelance talent rely on GoPHP for modern delivery.</p>
          </div>
          <div class="col-lg-8">
            <div class="logo-strip">
              <span>FinTech Lab</span>
              <span>HealthStack</span>
              <span>CloudNova</span>
              <span>EduFlow</span>
              <span>RetailOps</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="services" class="section">
      <div class="container">
        <div class="section-heading">
          <h2>What we do</h2>
          <p>Training, job support, and digital product development under one roof.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3 reveal">
            <div class="service-card">
              <i class="bi bi-mortarboard"></i>
              <h5>Trainings</h5>
              <p>Bootcamps, weekend batches, and corporate upskilling tailored to roles.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 reveal">
            <div class="service-card">
              <i class="bi bi-briefcase"></i>
              <h5>Job Support</h5>
              <p>Resume polishing, mock interviews, real project exposure, and referrals.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 reveal">
            <div class="service-card">
              <i class="bi bi-code-slash"></i>
              <h5>Web Development</h5>
              <p>Landing pages, SaaS dashboards, and full-stack web apps with clean UX.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 reveal">
            <div class="service-card">
              <i class="bi bi-phone"></i>
              <h5>Mobile Apps</h5>
              <p>Cross-platform apps with analytics, push notifications, and API integrations.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="courses" class="section section-alt">
      <div class="container">
        <div class="section-heading">
          <h2>Courses we provide</h2>
          <p>Pick a single skill or follow a full learning path. Designed for 2026 market needs.</p>
        </div>
        <div class="row g-4">
          <?php if ($homeCourses === []): ?>
            <div class="col-12">
              <div class="course-card">
                <h5>No published courses yet</h5>
                <p class="mb-0">Set visibility to <strong>Show</strong> from admin to list courses here.</p>
              </div>
            </div>
          <?php else: ?>
            <?php foreach ($homeCourses as $course): ?>
              <?php
              $courseSlug = trim((string) ($course['slug'] ?? ''));
              $courseUrl = $courseSlug !== '' ? site_url('courses/' . $courseSlug) : site_url('courses');
              $thumbnailPath = trim((string) ($course['thumbnail_image'] ?? ''));
              $courseThumb = $thumbnailPath !== '' ? base_url('uploads/courses/' . ltrim(str_replace('\\', '/', $thumbnailPath), '/')) : null;

              $cardSummary = trim((string) ($course['tagline'] ?? ''));
              if ($cardSummary === '') {
                  $cardSummary = trim((string) ($course['hero_description'] ?? ''));
              }
              if ($cardSummary === '') {
                  $cardSummary = 'Explore this program in detail.';
              } elseif (strlen($cardSummary) > 130) {
                  $cardSummary = substr($cardSummary, 0, 130) . '...';
              }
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

    <section id="paths" class="section">
      <div class="container">
        <div class="section-heading">
          <h2>Trending learning paths</h2>
          <p>Role-based tracks that map to today’s most in-demand tech stacks.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3 reveal">
            <div class="path-card">
              <h6>Full Stack Web</h6>
              <p>React + Node + MongoDB + Cloud</p>
              <span class="tag">12 weeks</span>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 reveal">
            <div class="path-card">
              <h6>PHP Backend Pro</h6>
              <p>Laravel + MySQL + API design</p>
              <span class="tag">8 weeks</span>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 reveal">
            <div class="path-card">
              <h6>Data & AI Starter</h6>
              <p>Python + ML + dashboards</p>
              <span class="tag">10 weeks</span>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 reveal">
            <div class="path-card">
              <h6>Mobile Builder</h6>
              <p>React Native + APIs + Deploy</p>
              <span class="tag">9 weeks</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section-alt">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-6 reveal">
            <div class="feature-grid">
              <div>
                <h5>Live mentor rooms</h5>
                <p>Weekly guidance with industry experts and structured feedback loops.</p>
              </div>
              <div>
                <h5>Capstone delivery</h5>
                <p>Ship a real product with CI/CD, cloud hosting, and analytics.</p>
              </div>
              <div>
                <h5>Placement sprints</h5>
                <p>Job support sprints focused on interviews, coding tests, and portfolio polish.</p>
              </div>
              <div>
                <h5>Community access</h5>
                <p>Lifetime access to alumni groups, hiring alerts, and technical masterclasses.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6 reveal">
            <div class="stats-panel">
              <h3>Outcome-focused learning</h3>
              <p>We combine trending tech, live projects, and career coaching to accelerate outcomes.</p>
              <div class="stats-row">
                <div>
                  <h4>4.9/5</h4>
                  <span>Avg. rating</span>
                </div>
                <div>
                  <h4>70%</h4>
                  <span>Hire-ready</span>
                </div>
                <div>
                  <h4>24 hrs</h4>
                  <span>Support SLA</span>
                </div>
              </div>
              <a class="btn btn-primary mt-3" href="<?= site_url('contact') ?>">Get Program Guide</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="projects" class="section">
      <div class="container">
        <div class="section-heading">
          <h2>Recent projects & builds</h2>
          <p>Teams we build and applications we ship for training and client delivery.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-4 reveal">
            <div class="project-card">
              <div class="project-tag">Web App</div>
              <h5>Recruitment ATS Dashboard</h5>
              <p>Role-based access, analytics, and candidate pipelines.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal">
            <div class="project-card">
              <div class="project-tag">Mobile</div>
              <h5>Fitness Coaching Platform</h5>
              <p>Live classes, nutrition plans, and push reminders.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal">
            <div class="project-card">
              <div class="project-tag">EdTech</div>
              <h5>Skill Tracker Portal</h5>
              <p>Progress dashboards and adaptive learning recommendations.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section-alt">
      <div class="container">
        <div class="section-heading">
          <h2>Student success stories</h2>
          <p>Real learners, real outcomes, real career transformations.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-4 reveal">
            <div class="testimonial-card">
              <p>“I switched from support to full-stack in 4 months. The mock interviews were gold.”</p>
              <div class="d-flex align-items-center gap-3">
                <div class="avatar">AK</div>
                <div>
                  <h6 class="mb-0">Ananya K</h6>
                  <small class="text-muted">Frontend Developer</small>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal">
            <div class="testimonial-card">
              <p>“Capstone delivery gave me confidence. I built a real SaaS product.”</p>
              <div class="d-flex align-items-center gap-3">
                <div class="avatar">RV</div>
                <div>
                  <h6 class="mb-0">Rahul V</h6>
                  <small class="text-muted">Full Stack Engineer</small>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 reveal">
            <div class="testimonial-card">
              <p>“Job support sessions helped me land interviews quickly. Highly recommend.”</p>
              <div class="d-flex align-items-center gap-3">
                <div class="avatar">SP</div>
                <div>
                  <h6 class="mb-0">Sonia P</h6>
                  <small class="text-muted">Data Analyst</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="contact">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-6 reveal">
            <h2>Ready to start?</h2>
            <p class="text-muted">Tell us your goal and we will recommend the right track.</p>
            <ul class="list-unstyled contact-list">
              <li><i class="bi bi-geo-alt"></i> Hyderabad, TS - 500085</li>
              <li><i class="bi bi-envelope"></i> info@gophp.in</li>
              <li><i class="bi bi-telephone"></i> +91 - 8500669933</li>
            </ul>
          </div>
          <div class="col-lg-6 reveal">
            <form class="contact-form">
              <div class="row g-3">
                <div class="col-md-6">
                  <input type="text" class="form-control" placeholder="Full name" />
                </div>
                <div class="col-md-6">
                  <input type="email" class="form-control" placeholder="Email" />
                </div>
                <div class="col-12">
                  <input type="text" class="form-control" placeholder="Interested course" />
                </div>
                <div class="col-12">
                  <textarea class="form-control" rows="4" placeholder="Tell us about your goals"></textarea>
                </div>
                <div class="col-12">
                  <button class="btn btn-primary w-100" type="submit">Request a Callback</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
<?= $this->endSection() ?>
