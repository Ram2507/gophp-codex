<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="auth-section auth-section--split">
  <div class="container">
    <div class="auth-split">
      <div class="auth-info-panel">
        <span class="auth-badge"><i class="bi bi-person-check"></i> Career-focused onboarding</span>
        <h1>Create Your Account</h1>
        <p>Register once to unlock your learning dashboard, assignments, mentorship, and career support resources.</p>
        <div class="auth-points">
          <div class="auth-point">Personalize your profile and start with the right learning track.</div>
          <div class="auth-point">Join live cohorts and attend mentor-led practical sessions.</div>
          <div class="auth-point">Receive assignment reviews and monitor weekly progress.</div>
          <div class="auth-point">Access interview prep tools, portfolio guidance, and job updates.</div>
        </div>
      </div>

      <div class="auth-form-card">
        <p class="auth-form-eyebrow">Create account</p>
        <h2 class="auth-form-title">Register</h2>
        <?= $this->include('partials/user_form', [
          'formAction' => site_url('register'),
          'submitLabel' => 'Create Account',
          'showAuthFooter' => true,
          'showTerms' => true,
          'showPassword' => true,
          'defaultAcceptTerms' => false,
        ]) ?>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
