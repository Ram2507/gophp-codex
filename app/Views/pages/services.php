<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <header class="inner-hero inner-hero--services">
      <div class="container">
        <div class="row align-items-center gy-5">
          <div class="col-lg-7">
            <p class="eyebrow"><i class="bi bi-award"></i> Services</p>
            <h1 class="display-4 fw-bold">Training, job support, and product delivery under one roof.</h1>
            <p class="lead">
              We design career-ready training programs and deliver full-cycle web and mobile solutions. Our team blends
              mentorship, industry projects, and placement preparation for measurable outcomes.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-primary btn-lg" href="<?= site_url('contact') ?>">Talk to Our Team</a>
              <a class="btn btn-outline-light btn-lg" href="<?= site_url('courses') ?>">Explore Courses</a>
            </div>
            <div class="inner-stats">
              <div class="inner-stat">
                <span>Programs</span>
                <strong>20+ Modules</strong>
              </div>
              <div class="inner-stat">
                <span>Support</span>
                <strong>24/7 Desk</strong>
              </div>
              <div class="inner-stat">
                <span>Delivery</span>
                <strong>Weekly Sprints</strong>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="inner-hero-card">
              <h5>Service Mix</h5>
              <p class="text-muted mb-3">Blended offerings for learners and teams.</p>
              <div class="d-grid gap-2">
                <div class="channel-card">
                  <i class="bi bi-journal-code"></i>
                  <div>
                    <h6 class="mb-1">Training Programs</h6>
                    <p class="mb-0 text-muted">Hands-on live cohorts.</p>
                  </div>
                </div>
                <div class="channel-card">
                  <i class="bi bi-briefcase"></i>
                  <div>
                    <h6 class="mb-1">Job Support</h6>
                    <p class="mb-0 text-muted">Placement-focused guidance.</p>
                  </div>
                </div>
                <div class="channel-card">
                  <i class="bi bi-code-slash"></i>
                  <div>
                    <h6 class="mb-1">Product Delivery</h6>
                    <p class="mb-0 text-muted">Web + mobile builds.</p>
                  </div>
                </div>
              </div>
              <div class="d-grid mt-3">
                <a class="btn btn-primary" href="<?= site_url('contact') ?>">Request a Proposal</a>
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
            <h2>What We Offer</h2>
            <p>Build skills, ship projects, and grow with a support team behind you.</p>
          </div>
          <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal">
              <div class="service-card">
                <i class="bi bi-journal-code"></i>
                <h5>Training Programs</h5>
                <p>Beginner to advanced tracks covering frontend, backend, data, and mobile stacks.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="service-card">
                <i class="bi bi-briefcase"></i>
                <h5>Job Support</h5>
                <p>Mock interviews, resume labs, and real-time project support for placements.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="service-card">
                <i class="bi bi-code-slash"></i>
                <h5>Web Development</h5>
                <p>Full-stack builds with APIs, dashboards, analytics, and deployment pipelines.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal">
              <div class="service-card">
                <i class="bi bi-phone"></i>
                <h5>Mobile Apps</h5>
                <p>Cross-platform apps with modern UX, push notifications, and store launches.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading">
            <h2>Delivery Playbook</h2>
            <p>A clear process that keeps outcomes visible at every milestone.</p>
          </div>
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="timeline">
                <div class="timeline-step">
                  <h6>Discover</h6>
                  <p>We map goals, define roles, and set success metrics.</p>
                </div>
                <div class="timeline-step">
                  <h6>Build</h6>
                  <p>Weekly sprints with live reviews, labs, and checkpoints.</p>
                </div>
                <div class="timeline-step">
                  <h6>Validate</h6>
                  <p>Assessments, feedback loops, and hiring readiness scorecards.</p>
                </div>
                <div class="timeline-step">
                  <h6>Launch</h6>
                  <p>Final demos, portfolio polish, and placement support.</p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="spotlight-card">
                <h5>Why teams choose GoPHP</h5>
                <p class="mb-4">Our delivery blends training, job support, and product execution in one ecosystem.</p>
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>On-time</span>
                      <strong>95%+</strong>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>NPS</span>
                      <strong>4.8/5</strong>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>Job Support</span>
                      <strong>Daily</strong>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="inner-stat">
                      <span>Mentors</span>
                      <strong>Senior Leads</strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>Engagement Models</h2>
            <p>Flexible programs for individuals, teams, and enterprises.</p>
          </div>
          <div class="row g-4">
            <div class="col-md-4 reveal">
              <div class="service-card">
                <h5>Career Bootcamps</h5>
                <p>Live cohorts, capstone projects, and job support to accelerate career switches.</p>
              </div>
            </div>
            <div class="col-md-4 reveal">
              <div class="service-card">
                <h5>Corporate Training</h5>
                <p>Team upskilling programs customized for tech stacks and business goals.</p>
              </div>
            </div>
            <div class="col-md-4 reveal">
              <div class="service-card">
                <h5>Project Delivery</h5>
                <p>Build web and mobile products with our engineering and design experts.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="stats-panel">
            <div class="row g-4">
              <div class="col-md-3">
                <h4>10K+</h4>
                <span>Learners trained</span>
              </div>
              <div class="col-md-3">
                <h4>40+</h4>
                <span>Hiring partners</span>
              </div>
              <div class="col-md-3">
                <h4>90%</h4>
                <span>Project completion</span>
              </div>
              <div class="col-md-3">
                <h4>24/7</h4>
                <span>Support desk</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="course-panel cta-panel">
            <div>
              <h3>Ready to scale your skills or team?</h3>
              <p class="mb-0">Let's design a learning or delivery plan that matches your goals.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-primary" href="<?= site_url('contact') ?>">Schedule a Call</a>
              <a class="btn btn-outline-light" href="<?= site_url('courses') ?>">See Courses</a>
            </div>
          </div>
        </div>
      </section>
    </main>
<?= $this->endSection() ?>
