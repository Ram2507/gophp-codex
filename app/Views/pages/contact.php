<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <header class="inner-hero inner-hero--contact">
      <div class="container">
        <div class="row align-items-center gy-5">
          <div class="col-lg-7">
            <p class="eyebrow"><i class="bi bi-headset"></i> Contact</p>
            <h1 class="display-4 fw-bold">Let's talk about your learning goals.</h1>
            <p class="lead">
              Reach out for training, job support, or project delivery. We respond within 24 hours with
              a personalized plan.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn btn-primary btn-lg" href="mailto:info@gophp.in">Email Us</a>
              <a class="btn btn-outline-light btn-lg" href="tel:+918500669933">Call Now</a>
            </div>
            <div class="inner-stats">
              <div class="inner-stat">
                <span>Response</span>
                <strong>Within 24 hrs</strong>
              </div>
              <div class="inner-stat">
                <span>Office Hours</span>
                <strong>Mon-Sat</strong>
              </div>
              <div class="inner-stat">
                <span>Mode</span>
                <strong>Online + Offline</strong>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="inner-hero-card">
              <h5>Contact Channels</h5>
              <p class="text-muted mb-3">Choose the fastest way to reach us.</p>
              <div class="d-grid gap-2">
                <div class="channel-card">
                  <i class="bi bi-geo-alt"></i>
                  <div>
                    <h6 class="mb-1">Visit Us</h6>
                    <p class="mb-0 text-muted">Hyderabad, TS - 500085</p>
                  </div>
                </div>
                <div class="channel-card">
                  <i class="bi bi-envelope"></i>
                  <div>
                    <h6 class="mb-1">Email</h6>
                    <p class="mb-0 text-muted">info@gophp.in</p>
                  </div>
                </div>
                <div class="channel-card">
                  <i class="bi bi-telephone"></i>
                  <div>
                    <h6 class="mb-1">Phone</h6>
                    <p class="mb-0 text-muted">+91 - 8500669933</p>
                  </div>
                </div>
              </div>
              <div class="d-grid mt-3">
                <a class="btn btn-primary" href="<?= site_url('contact') ?>">Schedule a Visit</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main>
      <section class="section section-alt">
        <div class="container">
          <div class="row g-4 align-items-center">
            <div class="col-lg-6 reveal">
              <h2>Reach Us</h2>
              <p class="text-muted">We are happy to guide you with course selection, demos, and corporate training.</p>
              <ul class="list-unstyled contact-list">
                <li><i class="bi bi-geo-alt"></i> Hyderabad, TS - 500085</li>
                <li><i class="bi bi-envelope"></i> info@gophp.in</li>
                <li><i class="bi bi-telephone"></i> +91 - 8500669933</li>
              </ul>
              <div class="pill-group mt-3">
                <span>Mon - Sat: 9 AM - 8 PM</span>
                <span>Hybrid classrooms</span>
                <span>Free demo sessions</span>
              </div>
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

      <section class="section">
        <div class="container">
          <div class="row g-4">
            <div class="col-lg-7">
              <div class="course-panel">
                <h3>Visit Our Learning Studio</h3>
                <p>Meet mentors, attend labs, and explore our project workspace in Hyderabad.</p>
                <div class="ratio ratio-16x9 demo-frame">
                  <iframe
                    title="GoPHP Location"
                    src="https://maps.google.com/maps?q=Hyderabad%2C%20TS%20500085&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    loading="lazy"
                  ></iframe>
                </div>
              </div>
            </div>
            <div class="col-lg-5">
              <div class="course-panel">
                <h3>Quick FAQs</h3>
                <div class="d-grid gap-3">
                  <div>
                    <h6>Do you offer demo sessions?</h6>
                    <p class="mb-0">Yes, we conduct free demos every week for new batches.</p>
                  </div>
                  <div>
                    <h6>Is job support included?</h6>
                    <p class="mb-0">All career tracks include interview prep, resume labs, and mock sessions.</p>
                  </div>
                  <div>
                    <h6>Can I attend offline?</h6>
                    <p class="mb-0">Hybrid options are available for select batches in Hyderabad.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="course-panel cta-panel">
            <div>
              <h3>Ready to start?</h3>
              <p class="mb-0">We will help you choose the best program for your goals.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-primary" href="<?= site_url('courses') ?>">View Courses</a>
              <a class="btn btn-outline-light" href="<?= site_url('learning-paths') ?>">See Learning Paths</a>
            </div>
          </div>
        </div>
      </section>
    </main>
<?= $this->endSection() ?>
