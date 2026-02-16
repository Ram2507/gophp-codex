<?php
$active = $active ?? '';
$bodyClass = $bodyClass ?? '';
$title = $title ?? 'GoPHP Training & Development';
$metaDescription = $metaDescription ?? '';
$metaKeywords = $metaKeywords ?? '';
$canonicalUrl = $canonicalUrl ?? '';
$metaRobots = $metaRobots ?? '';
$ogTitle = $ogTitle ?? '';
$ogDescription = $ogDescription ?? '';
$ogImage = $ogImage ?? '';
$ogType = $ogType ?? 'website';
$ogSiteName = $ogSiteName ?? 'GoPHP';
$twitterCard = $twitterCard ?? '';
$twitterTitle = $twitterTitle ?? ($ogTitle !== '' ? $ogTitle : $title);
$twitterDescription = $twitterDescription ?? ($ogDescription !== '' ? $ogDescription : $metaDescription);
$twitterImage = $twitterImage ?? $ogImage;
$structuredData = $structuredData ?? [];
$ctaLabel = $ctaLabel ?? 'Start Learning';
$ctaUrl = $ctaUrl ?? site_url('contact');
$session = session();
$currentUser = $session->get('user');
$isLoggedIn = ! empty($currentUser);
$dashboardUrl = $isLoggedIn && ($currentUser['role'] ?? 'user') === 'admin'
    ? site_url('admin')
    : site_url('dashboard');

if ($twitterCard === '') {
    $twitterCard = $twitterImage !== '' ? 'summary_large_image' : 'summary';
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= esc($title) ?></title>
<?php if ($metaDescription !== ''): ?>
    <meta name="description" content="<?= esc($metaDescription) ?>" />
<?php endif; ?>
<?php if ($metaKeywords !== ''): ?>
    <meta name="keywords" content="<?= esc($metaKeywords) ?>" />
<?php endif; ?>
<?php if ($metaRobots !== ''): ?>
    <meta name="robots" content="<?= esc($metaRobots) ?>" />
<?php endif; ?>
<?php if ($canonicalUrl !== ''): ?>
    <link rel="canonical" href="<?= esc($canonicalUrl) ?>" />
<?php endif; ?>
<?php if ($ogTitle !== ''): ?>
    <meta property="og:title" content="<?= esc($ogTitle) ?>" />
<?php endif; ?>
<?php if ($ogDescription !== ''): ?>
    <meta property="og:description" content="<?= esc($ogDescription) ?>" />
<?php endif; ?>
<?php if ($ogImage !== ''): ?>
    <meta property="og:image" content="<?= esc($ogImage) ?>" />
<?php endif; ?>
<?php if ($ogType !== ''): ?>
    <meta property="og:type" content="<?= esc($ogType) ?>" />
<?php endif; ?>
<?php if ($ogSiteName !== ''): ?>
    <meta property="og:site_name" content="<?= esc($ogSiteName) ?>" />
<?php endif; ?>
<?php if ($canonicalUrl !== ''): ?>
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>" />
<?php endif; ?>
<?php if ($twitterCard !== ''): ?>
    <meta name="twitter:card" content="<?= esc($twitterCard) ?>" />
<?php endif; ?>
<?php if ($twitterTitle !== ''): ?>
    <meta name="twitter:title" content="<?= esc($twitterTitle) ?>" />
<?php endif; ?>
<?php if ($twitterDescription !== ''): ?>
    <meta name="twitter:description" content="<?= esc($twitterDescription) ?>" />
<?php endif; ?>
<?php if ($twitterImage !== ''): ?>
    <meta name="twitter:image" content="<?= esc($twitterImage) ?>" />
<?php endif; ?>
<?php if (is_array($structuredData)): ?>
<?php foreach ($structuredData as $schema): ?>
<?php if (is_array($schema)): ?>
<?php $schemaJson = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
<?php if (is_string($schemaJson)): ?>
    <script type="application/ld+json"><?= $schemaJson ?></script>
<?php endif; ?>
<?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>
    <link rel="icon" type="image/png" href="<?= base_url('assets/favicon/favicon-96x96.png') ?>" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/favicon/favicon.svg') ?>" />
    <link rel="shortcut icon" href="<?= base_url('assets/favicon/favicon.ico') ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/favicon/apple-touch-icon.png') ?>" />
    <link rel="manifest" href="<?= base_url('assets/favicon/site.webmanifest') ?>" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />

    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>" />
  </head>
  <body<?= $bodyClass ? ' class="' . esc($bodyClass) . '"' : '' ?>>
    <div class="topbar">
      <div class="container d-flex justify-content-between align-items-center">
        <span><i class="bi bi-lightning-charge-fill"></i> New batches open for February</span>
        <span class="d-none d-md-inline">Call: +91 - 8500669933</span>
      </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= site_url() ?>">
          <img class="logo-img" src="<?= base_url('assets/images/logo.png') ?>" alt="GoPHP logo" />
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navMenu"
          aria-controls="navMenu"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
            <li class="nav-item">
              <a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= site_url() ?>">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $active === 'services' ? 'active' : '' ?>" href="<?= site_url('services') ?>">Services</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $active === 'courses' ? 'active' : '' ?>" href="<?= site_url('courses') ?>">Courses</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $active === 'learning-paths' ? 'active' : '' ?>" href="<?= site_url('learning-paths') ?>">Learning Paths</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $active === 'projects' ? 'active' : '' ?>" href="<?= site_url('projects') ?>">Projects</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $active === 'contact' ? 'active' : '' ?>" href="<?= site_url('contact') ?>">Contact</a>
            </li>
            <?php if (! $isLoggedIn): ?>
            <li class="nav-item">
              <a class="btn btn-outline-light btn-sm px-3" href="<?= site_url('login') ?>">Login</a>
            </li>
            <?php else: ?>
            <li class="nav-item">
              <a class="btn btn-outline-light btn-sm px-3" href="<?= esc($dashboardUrl) ?>">Dashboard</a>
            </li>
            <li class="nav-item">
              <form class="d-inline" method="post" action="<?= site_url('logout') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-primary btn-sm px-3" type="submit">Logout</button>
              </form>
            </li>
            <?php endif; ?>
            <li class="nav-item">
              <a class="btn btn-primary btn-sm px-3" href="<?= esc($ctaUrl) ?>"><?= esc($ctaLabel) ?></a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
