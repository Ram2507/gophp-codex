<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <header class="inner-hero inner-hero--paths">
      <div class="container">
        <div class="row align-items-center gy-5">
          <div class="col-lg-7">
            <p class="eyebrow"><i class="bi bi-diagram-3"></i> Learning Paths</p>
            <h1 class="display-4 fw-bold">Role-based tracks designed for today's hiring needs.</h1>
            <p class="lead">
              Choose a pathway that maps directly to real job roles. Each path includes guided projects,
              assessments, and career support to help you move fast.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-primary btn-lg" href="<?= site_url('courses') ?>">Explore Courses</a>
              <a class="btn btn-outline-light btn-lg" href="<?= site_url('contact') ?>">Get a Roadmap</a>
            </div>
            <div class="inner-stats">
              <div class="inner-stat">
                <span>Paths</span>
                <strong>6 Tracks</strong>
              </div>
              <div class="inner-stat">
                <span>Projects</span>
                <strong>3 Capstones</strong>
              </div>
              <div class="inner-stat">
                <span>Mentors</span>
                <strong>Weekly Reviews</strong>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="inner-hero-card">
              <h5>Pathway Snapshot</h5>
              <p class="text-muted mb-3">Structured milestones from fundamentals to hiring readiness.</p>
              <div class="info-grid">
                <div class="info-card">
                  <i class="bi bi-calendar-event"></i>
                  <div>
                    <span>Typical Duration</span>
                    <strong>8-14 Weeks</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-clipboard-check"></i>
                  <div>
                    <span>Assessments</span>
                    <strong>Weekly Sprints</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-people"></i>
                  <div>
                    <span>Support</span>
                    <strong>Mentor + Career</strong>
                  </div>
                </div>
              </div>
              <div class="d-grid mt-3">
                <a class="btn btn-primary" href="<?= site_url('contact') ?>">Build My Path</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main>
      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>Trending Learning Paths</h2>
            <p>Choose a track that matches your career goal and time commitment.</p>
          </div>
          <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal">
              <div class="path-card">
                <h6>Frontend Engineer</h6>
                <p>HTML, CSS, JS, React, Next.js</p>
                <span class="tag">10 weeks</span>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="path-card">
                <h6>Backend Engineer</h6>
                <p>Node.js, PHP, MySQL, APIs</p>
                <span class="tag">12 weeks</span>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="path-card">
                <h6>Full Stack Pro</h6>
                <p>MERN, Laravel, DevOps</p>
                <span class="tag">14 weeks</span>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="path-card">
                <h6>Data Science</h6>
                <p>Python, ML, Analytics</p>
                <span class="tag">12 weeks</span>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="path-card">
                <h6>Mobile Builder</h6>
                <p>React Native, APIs, Deploy</p>
                <span class="tag">9 weeks</span>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="path-card">
                <h6>Career Switch</h6>
                <p>Foundations + Projects</p>
                <span class="tag">8 weeks</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading">
            <h2>Pathway Structure</h2>
            <p>Each path follows a repeatable success framework.</p>
          </div>
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="timeline">
                <div class="timeline-step">
                  <h6>Skill Assessment</h6>
                  <p>We map your starting point and define the shortest path to your target role.</p>
                </div>
                <div class="timeline-step">
                  <h6>Guided Learning</h6>
                  <p>Live sessions, labs, and curated assignments with mentor checkpoints.</p>
                </div>
                <div class="timeline-step">
                  <h6>Project Delivery</h6>
                  <p>Build 2-3 capstone projects with production-level deployment.</p>
                </div>
                <div class="timeline-step">
                  <h6>Career Support</h6>
                  <p>Resume, interview prep, and placement-ready readiness reviews.</p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="spotlight-card">
                <h5>Path Personalization</h5>
                <p class="mb-4">We adjust pacing and focus based on your role goals and experience.</p>
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>Live Hours</span>
                      <strong>120+</strong>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>Mentor Syncs</span>
                      <strong>Weekly</strong>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>Projects</span>
                      <strong>3+</strong>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>Portfolio</span>
                      <strong>Ready</strong>
                    </div>
                  </div>
                </div>
                <div class="d-grid mt-3">
                  <a class="btn btn-outline-primary" href="<?= site_url('contact') ?>">Get a Custom Plan</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>Mentor Support & Community</h2>
            <p>Stay on track with consistent feedback and a strong learning community.</p>
          </div>
          <div class="feature-list">
            <div>
              <i class="bi bi-chat-left-text"></i>
              <h6 class="mt-2">Weekly mentor hours</h6>
              <p>Ask questions, review code, and plan the next sprint.</p>
            </div>
            <div>
              <i class="bi bi-kanban"></i>
              <h6 class="mt-2">Project checkpoints</h6>
              <p>Structured feedback to keep projects production-ready.</p>
            </div>
            <div>
              <i class="bi bi-people"></i>
              <h6 class="mt-2">Peer cohorts</h6>
              <p>Learn with a tight-knit group for accountability and support.</p>
            </div>
            <div>
              <i class="bi bi-briefcase"></i>
              <h6 class="mt-2">Hiring prep</h6>
              <p>Mock interviews, resume polish, and hiring simulations.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="course-panel cta-panel">
            <div>
              <h3>Not sure which path fits you?</h3>
              <p class="mb-0">Book a 1:1 guidance call with our learning advisors.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-primary" href="<?= site_url('contact') ?>">Schedule Consultation</a>
              <a class="btn btn-outline-light" href="<?= site_url('courses') ?>">Browse Courses</a>
            </div>
          </div>
        </div>
      </section>
    </main>
<?= $this->endSection() ?>
