<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <header class="inner-hero inner-hero--projects">
      <div class="container">
        <div class="row align-items-center gy-5">
          <div class="col-lg-7">
            <p class="eyebrow"><i class="bi bi-folder2-open"></i> Projects & Capstones</p>
            <h1 class="display-4 fw-bold">Build real products that hiring teams want to see.</h1>
            <p class="lead">
              Every learner ships portfolio-ready projects with production workflows, documentation, and deployment.
              Explore recent builds across web, mobile, and data science.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-primary btn-lg" href="<?= site_url('courses') ?>">See Courses</a>
              <a class="btn btn-outline-light btn-lg" href="<?= site_url('contact') ?>">Join a Project Cohort</a>
            </div>
            <div class="inner-stats">
              <div class="inner-stat">
                <span>Capstones</span>
                <strong>3+ Builds</strong>
              </div>
              <div class="inner-stat">
                <span>Delivery</span>
                <strong>CI/CD Ready</strong>
              </div>
              <div class="inner-stat">
                <span>Stack</span>
                <strong>Modern Tooling</strong>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="inner-hero-card">
              <h5>Project Outcomes</h5>
              <p class="text-muted mb-3">From scope to demo day with mentor feedback.</p>
              <div class="d-grid gap-2">
                <div class="channel-card">
                  <i class="bi bi-cloud-check"></i>
                  <div>
                    <h6 class="mb-1">Cloud deployments</h6>
                    <p class="mb-0 text-muted">Hosting + monitoring.</p>
                  </div>
                </div>
                <div class="channel-card">
                  <i class="bi bi-shield-check"></i>
                  <div>
                    <h6 class="mb-1">Secure APIs</h6>
                    <p class="mb-0 text-muted">Auth + role management.</p>
                  </div>
                </div>
                <div class="channel-card">
                  <i class="bi bi-bar-chart"></i>
                  <div>
                    <h6 class="mb-1">Analytics dashboards</h6>
                    <p class="mb-0 text-muted">Metrics and insights.</p>
                  </div>
                </div>
              </div>
              <div class="d-grid mt-3">
                <a class="btn btn-primary" href="<?= site_url('contact') ?>">Book a Demo</a>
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
            <h2>Recent Projects</h2>
            <p>Real-world builds crafted by GoPHP cohorts and delivery teams.</p>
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
            <div class="col-md-6 col-lg-4 reveal">
              <div class="project-card">
                <div class="project-tag">SaaS</div>
                <h5>Subscription Billing Suite</h5>
                <p>Multi-tenant billing, invoices, and analytics dashboards.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal">
              <div class="project-card">
                <div class="project-tag">Data</div>
                <h5>Smart Insights Workspace</h5>
                <p>Predictive analytics with KPI dashboards and alerts.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal">
              <div class="project-card">
                <div class="project-tag">Ecommerce</div>
                <h5>Mobile Commerce Launchpad</h5>
                <p>Product catalog, payments, and fulfillment tracking.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="section-heading">
                <h2>Project Pipeline</h2>
                <p>Every build follows a clear, production-ready workflow.</p>
              </div>
              <div class="timeline">
                <div class="timeline-step">
                  <h6>Scope & Research</h6>
                  <p>Define use-cases, personas, and success metrics.</p>
                </div>
                <div class="timeline-step">
                  <h6>Design & Architecture</h6>
                  <p>Wireframes, data models, and API contracts.</p>
                </div>
                <div class="timeline-step">
                  <h6>Build & Deploy</h6>
                  <p>Sprints with CI/CD, monitoring, and documentation.</p>
                </div>
                <div class="timeline-step">
                  <h6>Demo & Iterate</h6>
                  <p>Showcase to mentors, gather feedback, polish.</p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="spotlight-card h-100">
                <h5>Case Study Spotlight</h5>
                <p class="mb-3">A SaaS analytics dashboard built in 6 weeks with API + role-based access.</p>
                <div class="pill-group mb-3">
                  <span>React</span>
                  <span>Node.js</span>
                  <span>MongoDB</span>
                  <span>Charts</span>
                </div>
                <p class="mb-0">Outcome: 12 KPIs, multi-tenant auth, and automated reporting.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>Lab Stack</h2>
            <p>Every project is built with current industry tooling and deployment workflows.</p>
          </div>
          <div class="pill-group">
            <span>React + Next.js</span>
            <span>Node.js + Express</span>
            <span>MongoDB + MySQL</span>
            <span>PHP + Laravel</span>
            <span>Docker + CI/CD</span>
            <span>AWS + Vercel</span>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading">
            <h2>Project Support</h2>
            <p>From idea validation to deployment, we help you ship confidently.</p>
          </div>
          <div class="feature-list">
            <div>
              <i class="bi bi-lightbulb"></i>
              <h6 class="mt-2">Idea workshops</h6>
              <p>Define scope, validate users, and plan MVP milestones.</p>
            </div>
            <div>
              <i class="bi bi-gear"></i>
              <h6 class="mt-2">Architecture planning</h6>
              <p>Database design, API structure, and scalability choices.</p>
            </div>
            <div>
              <i class="bi bi-cloud-check"></i>
              <h6 class="mt-2">Production deployment</h6>
              <p>Hosting, monitoring, and CI/CD pipeline walkthroughs.</p>
            </div>
            <div>
              <i class="bi bi-trophy"></i>
              <h6 class="mt-2">Demo Day prep</h6>
              <p>Pitch decks, product walkthroughs, and portfolio polish.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="course-panel cta-panel">
            <div>
              <h3>Want to build your capstone?</h3>
              <p class="mb-0">Join our next cohort and ship a portfolio-ready product.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-primary" href="<?= site_url('contact') ?>">Start a Project</a>
              <a class="btn btn-outline-light" href="<?= site_url('courses') ?>">View Courses</a>
            </div>
          </div>
        </div>
      </section>
    </main>
<?= $this->endSection() ?>
