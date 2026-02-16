<?php
$errors = $errors ?? session()->getFlashdata('errors') ?? [];
$formAction = $formAction ?? site_url('register');
$submitLabel = $submitLabel ?? 'Create Account';
$showAuthFooter = $showAuthFooter ?? true;
$showTerms = $showTerms ?? true;
$showPassword = $showPassword ?? true;
$defaultAcceptTerms = $defaultAcceptTerms ?? false;
$passwordHint = $passwordHint ?? '8-20 chars with upper, lower, number & special.';
$user = $user ?? [];
$isAdminForm = $isAdminForm ?? false;

if ($isAdminForm) {
  $showAuthFooter = false;
  $showTerms = false;
}

$usernameValue = old('username', $user['username'] ?? '');
$emailValue = old('email', $user['email'] ?? '');
$genderValue = old('gender', $user['gender'] ?? '');
$mobileValue = old('mobile', $user['mobile'] ?? '');
$acceptTermsValue = old('accept_terms', $defaultAcceptTerms ? '1' : '');
$passwordIdPrefix = $isAdminForm ? 'admin' : 'register';
$passwordFieldId = $passwordIdPrefix . 'Password';
$confirmPasswordFieldId = $passwordIdPrefix . 'ConfirmPassword';
?>
<form method="post" action="<?= esc($formAction) ?>" novalidate>
  <?= csrf_field() ?>
  <?php if (isset($errors['form'])): ?>
    <div class="alert alert-danger" role="alert">
      <?= esc($errors['form']) ?>
    </div>
  <?php endif; ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" value="<?= esc($usernameValue) ?>" />
      <?php if (isset($errors['username'])): ?>
        <div class="text-danger small mt-1"><?= esc($errors['username']) ?></div>
      <?php endif; ?>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= esc($emailValue) ?>" />
      <?php if (isset($errors['email'])): ?>
        <div class="text-danger small mt-1"><?= esc($errors['email']) ?></div>
      <?php endif; ?>
    </div>
    <?php if ($showPassword): ?>
    <div class="col-md-6">
      <label class="form-label">Password</label>
      <div class="input-group password-input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="password" id="<?= esc($passwordFieldId) ?>" class="form-control" />
        <button
          type="button"
          class="input-group-text password-toggle-btn"
          data-password-toggle
          data-target="#<?= esc($passwordFieldId) ?>"
          aria-label="Show password"
          aria-pressed="false"
        >
          <i class="bi bi-eye-slash"></i>
        </button>
      </div>
      <div class="form-text"><?= esc($passwordHint) ?></div>
      <?php if (isset($errors['password'])): ?>
        <div class="text-danger small mt-1"><?= esc($errors['password']) ?></div>
      <?php endif; ?>
    </div>
    <div class="col-md-6">
      <label class="form-label">Confirm Password</label>
      <div class="input-group password-input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="confirm_password" id="<?= esc($confirmPasswordFieldId) ?>" class="form-control" />
        <button
          type="button"
          class="input-group-text password-toggle-btn"
          data-password-toggle
          data-target="#<?= esc($confirmPasswordFieldId) ?>"
          aria-label="Show password"
          aria-pressed="false"
        >
          <i class="bi bi-eye-slash"></i>
        </button>
      </div>
      <?php if (isset($errors['confirm_password'])): ?>
        <div class="text-danger small mt-1"><?= esc($errors['confirm_password']) ?></div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="col-md-6">
      <label class="form-label">Gender</label>
      <select name="gender" class="form-select">
        <option value="">Select</option>
        <option value="male" <?= $genderValue === 'male' ? 'selected' : '' ?>>Male</option>
        <option value="female" <?= $genderValue === 'female' ? 'selected' : '' ?>>Female</option>
        <option value="other" <?= $genderValue === 'other' ? 'selected' : '' ?>>Other</option>
      </select>
      <?php if (isset($errors['gender'])): ?>
        <div class="text-danger small mt-1"><?= esc($errors['gender']) ?></div>
      <?php endif; ?>
    </div>
    <div class="col-md-6">
      <label class="form-label">Mobile</label>
      <input type="text" name="mobile" class="form-control" value="<?= esc($mobileValue) ?>" />
      <?php if (isset($errors['mobile'])): ?>
        <div class="text-danger small mt-1"><?= esc($errors['mobile']) ?></div>
      <?php endif; ?>
    </div>
    <?php if ($showTerms && ! $isAdminForm): ?>
    <div class="col-12">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="accept_terms" value="1" id="acceptTerms" <?= $acceptTermsValue ? 'checked' : '' ?> />
        <label class="form-check-label" for="acceptTerms">
          I accept the terms and conditions.
        </label>
      </div>
      <?php if (isset($errors['accept_terms'])): ?>
        <div class="text-danger small mt-1"><?= esc($errors['accept_terms']) ?></div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
  <div class="d-grid mt-4">
    <button class="btn btn-primary btn-lg" type="submit"><?= esc($submitLabel) ?></button>
  </div>
  <?php if ($showAuthFooter && ! $isAdminForm): ?>
    <div class="auth-form-footer text-center">
      <span>Already have an account?</span>
      <a href="<?= site_url('login') ?>">Login here</a>
    </div>
  <?php endif; ?>
</form>
