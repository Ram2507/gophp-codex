    <footer class="footer">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-4">
            <div class="d-flex align-items-center gap-2 mb-3">
              <img class="logo-img footer-logo" src="<?= base_url('assets/images/logo.png') ?>" alt="GoPHP logo" />
              <strong>GoPHP</strong>
            </div>
            <p>Training, job support, and product development for the modern web.</p>
          </div>
          <div class="col-md-4">
            <h6>Quick Links</h6>
            <ul class="list-unstyled footer-links">
              <li><a href="<?= site_url('services') ?>">Services</a></li>
              <li><a href="<?= site_url('courses') ?>">Courses</a></li>
              <li><a href="<?= site_url('learning-paths') ?>">Learning Paths</a></li>
              <li><a href="<?= site_url('projects') ?>">Projects</a></li>
              <li><a href="<?= site_url('contact') ?>">Contact</a></li>
            </ul>
          </div>
          <div class="col-md-4">
            <h6>Contact</h6>
            <p class="mb-1">Hyderabad, TS - 500085</p>
            <p class="mb-1">info@gophp.in</p>
            <p class="mb-0">+91 - 8500669933</p>
          </div>
        </div>
        <div class="footer-bottom">
          <span>(c) <span id="year"></span> GoPHP. All rights reserved.</span>
          <span>Built with Bootstrap 5.</span>
        </div>
      </div>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
      crossorigin="anonymous"
    ></script>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
  </body>
</html>
