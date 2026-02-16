<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <header class="course-hero">
      <span class="course-hero-glow"></span>
      <div class="container">
        <div class="row align-items-center gy-4">
          <div class="col-lg-7">
            <span class="course-tag"><i class="bi bi-stars"></i> Full Stack Web Development</span>
            <h1 class="display-5 fw-bold">Become job-ready with MERN, PHP, and modern web stacks.</h1>
            <p class="lead">
              Build production-ready applications with React, Next.js, Node.js, MongoDB, PHP, and Laravel.
              This program blends hands-on labs, real projects, and dedicated job support.
            </p>
            <div class="course-badges">
              <span class="badge-soft"><i class="bi bi-clock"></i> 14 Weeks</span>
              <span class="badge-soft"><i class="bi bi-camera-video"></i> Live Sessions</span>
              <span class="badge-soft"><i class="bi bi-people"></i> Small Batches</span>
              <span class="badge-soft"><i class="bi bi-award"></i> Certification</span>
            </div>
            <div class="course-meta">
              <div>
                <span>Start Date</span>
                <strong>Feb 24, 2026</strong>
              </div>
              <div>
                <span>Schedule</span>
                <strong>Weekdays 7:00 PM</strong>
              </div>
              <div>
                <span>Mode</span>
                <strong>Online + Offline (Hyderabad)</strong>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="course-hero-card">
              <div class="course-panel-header">
                <div>
                  <h4>Quick Info</h4>
                  <p class="mb-0">Everything you need before you enroll.</p>
                </div>
                <span class="badge-soft"><i class="bi bi-sparkles"></i> New Batch</span>
              </div>
              <div class="info-grid">
                <div class="info-card">
                  <i class="bi bi-calendar-event"></i>
                  <div>
                    <span>Next Batch</span>
                    <strong>Feb 24, 2026</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-clock"></i>
                  <div>
                    <span>Class Time</span>
                    <strong>7:00 PM - 9:00 PM</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-geo-alt"></i>
                  <div>
                    <span>Meetings</span>
                    <strong>Zoom + Hyderabad Lab</strong>
                  </div>
                </div>
                <div class="info-card">
                  <i class="bi bi-wifi"></i>
                  <div>
                    <span>Mode</span>
                    <strong>Hybrid</strong>
                  </div>
                </div>
              </div>
              <div class="highlight-strip">
                <span><i class="bi bi-check2-circle"></i> 1:1 mentor support</span>
                <span><i class="bi bi-check2-circle"></i> Interview prep</span>
                <span><i class="bi bi-check2-circle"></i> Capstone projects</span>
              </div>
              <div class="d-grid gap-2 mt-3">
                <a class="btn btn-primary" href="<?= site_url('contact') ?>">Talk to Advisor</a>
                <a class="btn btn-outline-light" href="<?= base_url('assets/brochure/gophp-course-brochure.pdf') ?>" download>Download Brochure</a>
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
                <p>Complete curriculum designed to make you production-ready.</p>
              </div>
              <div class="row g-4">
                <div class="col-md-6">
                  <div class="service-card">
                    <h5>Frontend Foundations</h5>
                    <p>HTML, CSS, Bootstrap, JavaScript, React, and Next.js fundamentals.</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-card">
                    <h5>Backend Engineering</h5>
                    <p>Node.js, PHP, Laravel, authentication, and API development.</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-card">
                    <h5>Databases & DevOps</h5>
                    <p>MongoDB, MySQL, hosting, CI/CD, and deployment workflows.</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-card">
                    <h5>Career Prep</h5>
                    <p>Resume building, mock interviews, portfolio polish, and job support.</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="course-panel">
                <h5>Course Highlights</h5>
                <ul class="list-unstyled check-list">
                  <li><i class="bi bi-check2"></i> 120+ hours of live classes</li>
                  <li><i class="bi bi-check2"></i> 6 capstone projects</li>
                  <li><i class="bi bi-check2"></i> 1:1 mentor feedback</li>
                  <li><i class="bi bi-check2"></i> Interview prep sessions</li>
                  <li><i class="bi bi-check2"></i> Placement assistance</li>
                </ul>
                <div class="d-grid mt-3">
                  <a class="btn btn-outline-primary" href="<?= base_url('assets/brochure/gophp-course-brochure.pdf') ?>" download>
                    Download Detailed Syllabus
                  </a>
                </div>
              </div>
              <div class="course-panel">
                <h5>Mentor Support</h5>
                <p>Get weekly mentor check-ins and dedicated slack support for clarifying doubts.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>Program curriculum</h2>
            <p>Structured curriculum divided into weekly modules and project milestones.</p>
          </div>
          <div class="row g-4">
            <div class="col-md-6 col-lg-3">
              <div class="timeline-card">
                <span>Weeks 1-3</span>
                <h6>Frontend Essentials</h6>
                <p>HTML, CSS, Bootstrap, JavaScript, responsive UI projects.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="timeline-card">
                <span>Weeks 4-6</span>
                <h6>React & Next.js</h6>
                <p>Components, state management, routing, and production builds.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="timeline-card">
                <span>Weeks 7-9</span>
                <h6>Backend & Databases</h6>
                <p>Node.js, PHP, REST APIs, MongoDB, MySQL, Laravel basics.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="timeline-card">
                <span>Weeks 10-14</span>
                <h6>Capstone Projects</h6>
                <p>Build full-stack products, deploy, and prepare for interviews.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading">
            <h2>Capstone projects</h2>
            <p>Work on real-world builds to showcase in your portfolio.</p>
          </div>
          <div class="row g-4">
            <div class="col-md-6 col-lg-4 reveal">
              <div class="project-card">
                <h5>Multi-vendor Marketplace</h5>
                <p>Build a complete e-commerce platform with payments and vendor dashboards.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal">
              <div class="project-card">
                <h5>EdTech LMS</h5>
                <p>Create a learning management system with video lessons and assessments.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal">
              <div class="project-card">
                <h5>Analytics Dashboard</h5>
                <p>Design a SaaS analytics dashboard with real-time charts.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading">
            <h2>Who this is for</h2>
            <p>Whether you are a student, career switcher, or upskilling professional, this program fits.</p>
          </div>
          <div class="row g-4">
            <div class="col-md-6 col-lg-3">
              <div class="path-card">
                <h6>Final-year students</h6>
                <p>Build a strong portfolio and interview confidence before graduation.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="path-card">
                <h6>Career switchers</h6>
                <p>Move into full-stack roles with structured mentorship.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="path-card">
                <h6>Early-career devs</h6>
                <p>Solidify fundamentals and gain modern tech exposure.</p>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="path-card">
                <h6>Freelancers</h6>
                <p>Upgrade skillset to deliver higher-value projects.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="course-panel cta-panel">
            <div>
              <h3>Ready to enroll?</h3>
              <p class="mb-0">Get your seat in the next cohort and start building.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-primary" href="<?= site_url('contact') ?>">Book a Counseling Call</a>
              <a class="btn btn-outline-light" href="<?= site_url('contact') ?>">Request a Callback</a>
            </div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="course-panel">
                <h4>Upcoming batches</h4>
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="batch-card">
                      <h6>Weekday Evening</h6>
                      <p class="mb-1">Start: Feb 24, 2026</p>
                      <p class="mb-0">7:00 PM - 9:00 PM</p>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="batch-card">
                      <h6>Weekend Pro</h6>
                      <p class="mb-1">Start: Mar 2, 2026</p>
                      <p class="mb-0">Sat & Sun, 10:00 AM</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="course-panel">
                <h4>Related courses</h4>
                <ul class="list-unstyled footer-links">
                  <li><a href="<?= site_url('course-details') ?>">React & Next.js Mastery</a></li>
                  <li><a href="<?= site_url('course-details') ?>">PHP + Laravel Advanced</a></li>
                  <li><a href="<?= site_url('course-details') ?>">Python Full Stack</a></li>
                  <li><a href="<?= site_url('course-details') ?>">Data Science Foundations</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
<?= $this->endSection() ?>
