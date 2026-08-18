<?php
/**
 * Shared page head + header/nav.
 * Expects the including page to set, before requiring this file:
 *   $base            – '' at site root, '../' inside /solutions
 *   $page_title       – e.g. "About"
 *   $meta_description – one sentence for search engines
 *   $active           – nav key: home | about | solutions | identity | water | partners | projects | contact
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}
$base = $base ?? '';
$active = $active ?? '';
$page_title = $page_title ?? SITE_NAME;
$meta_description = $meta_description ?? SITE_TAGLINE;

$nav_items = [
    'home'      => ['label' => 'Home', 'href' => $base . 'index.php'],
    'about'     => ['label' => 'About', 'href' => $base . 'about.php'],
    'solutions' => ['label' => 'Solutions', 'href' => $base . 'solutions.php'],
    'partners'  => ['label' => 'Partners', 'href' => $base . 'partners.php'],
    'projects'  => ['label' => 'Projects', 'href' => $base . 'projects.php'],
    'contact'   => ['label' => 'Contact', 'href' => $base . 'contact.php'],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?> | <?= SITE_NAME ?></title>
<meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
<link rel="icon" type="image/x-icon" href="<?= $base ?>favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="<?= $base ?>assets/img/favicon-32.png">
<link rel="apple-touch-icon" href="<?= $base ?>assets/img/apple-touch-icon.png">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
<noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>
<script>
  // Applied before paint so a saved dark/light choice never flashes the other theme.
  (function () {
    try {
      var saved = localStorage.getItem('dy-theme');
      if (saved) document.documentElement.setAttribute('data-theme', saved);
    } catch (e) {}
  })();
</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
  <div class="container nav-row">
    <a class="brand" href="<?= $base ?>index.php">
      <img src="<?= $base ?>assets/img/dynabyte-mark-white.png" alt="">
      <span>DynaByte</span>
    </a>

    <nav aria-label="Primary">
      <ul class="nav-main">
        <li class="<?= $active === 'home' ? 'active' : '' ?>">
          <a class="nav-link" href="<?= $nav_items['home']['href'] ?>">Home</a>
        </li>
        <li class="<?= $active === 'about' ? 'active' : '' ?>">
          <a class="nav-link" href="<?= $nav_items['about']['href'] ?>">About</a>
        </li>
        <li class="<?= in_array($active, ['solutions','identity','water']) ? 'active' : '' ?> dropdown-parent">
          <a class="nav-link" href="<?= $nav_items['solutions']['href'] ?>" onclick="return dyToggleDropdown(event, this)">
            Solutions <span class="caret">▾</span>
          </a>
          <div class="dropdown">
            <a href="<?= $base ?>solutions.php">
              <b>Overview</b>
              <small>Two pillars, one engineering standard</small>
            </a>
            <a href="<?= $base ?>solutions/secure-identity.php">
              <b>Secure Identity &amp; Critical Infrastructure <span class="tag tag-copper">01</span></b>
              <small>National eID, encryption &amp; authentication devices, biometrics</small>
            </a>
            <a href="<?= $base ?>solutions/smart-water.php">
              <b>Smart Water Management <span class="tag tag-teal">02</span></b>
              <small>Prepaid metering, NRW reduction, meter control centres</small>
            </a>
          </div>
        </li>
        <li class="<?= $active === 'partners' ? 'active' : '' ?>">
          <a class="nav-link" href="<?= $nav_items['partners']['href'] ?>">Partners</a>
        </li>
        <li class="<?= $active === 'projects' ? 'active' : '' ?>">
          <a class="nav-link" href="<?= $nav_items['projects']['href'] ?>">Projects</a>
        </li>
        <li class="<?= $active === 'contact' ? 'active' : '' ?>">
          <a class="nav-link" href="<?= $nav_items['contact']['href'] ?>">Contact</a>
        </li>
      </ul>
    </nav>

    <div class="nav-cta">
      <a class="phone" href="tel:<?= SITE_PHONE_1_HREF ?>">☎ <?= SITE_PHONE_1 ?></a>
      <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
        <svg class="i-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4.5"/><path d="M12 2.5v2.5M12 19v2.5M4.5 12H2M22 12h-2.5M5.6 5.6l1.8 1.8M16.6 16.6l1.8 1.8M18.4 5.6l-1.8 1.8M7.4 16.6l-1.8 1.8"/></svg>
        <svg class="i-moon" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11Z"/></svg>
      </button>
      <a class="btn btn-primary" href="<?= $base ?>contact.php">Request a Consultation</a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
        <svg id="navToggleIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
      </button>
    </div>
  </div>
</header>

<main id="main">
