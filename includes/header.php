<?php
require_once __DIR__ . '/config.php';
$current = basename($_SERVER['PHP_SELF']);
$logoPath = site_logo_path();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . ' | SAAOL Heart Center Bangladesh' : 'SAAOL Heart Center Bangladesh'; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body class="intro-active">

<!-- INTRO LOADER -->
<div class="intro-loader" id="introLoader">
  <div class="intro-mark">
    <?php if ($logoPath): ?>
      <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="<?php echo htmlspecialchars(SITE_LOGO_ALT); ?>" class="intro-logo">
    <?php else: ?>
      <svg viewBox="0 0 44 44" fill="none" class="intro-logo-fallback">
        <circle cx="22" cy="22" r="21" fill="#0A2E36"/>
        <path d="M22 32s-9-5.6-9-12.4C13 15.7 16 13 19.4 13c1.6 0 3 .7 4 1.9C24.4 13.7 25.8 13 27.4 13c3.4 0 6.4 2.7 6.4 6.6C33.8 26.4 22 32 22 32z" fill="#E94B3C"/>
        <path d="M14 21h4l1.8-4 2 7 1.8-5h6.4" stroke="#FAF7F0" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <div class="intro-wordmark"><span class="intro-wordmark-inner">SAAOL<em> Bangladesh</em></span></div>
    <?php endif; ?>
    <div class="intro-tagline"><span class="intro-tagline-inner">Science and Art of Living</span></div>
    <div class="intro-bar"><div class="intro-bar-fill"></div></div>
  </div>
</div>

<div class="top-bar">
  <div class="top-bar-inner container">
    <div class="top-bar-left">
      <a href="tel:1800121212121"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg> <span>1800-121-212-121</span></a>
      <a href="mailto:info@saaolbd.com"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z" opacity="0"/><path d="M22 6l-10 7L2 6"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg> <span>info@saaolbd.com</span></a>
    </div>
    <div class="top-bar-right">
      <span>SAAOL Heart Center — Bangladesh Branch</span>
    </div>
  </div>
</div>

<header class="site-header" id="siteHeader">
  <div class="header-inner">
    <a href="index.php" class="brand">
      <?php if ($logoPath): ?>
        <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="<?php echo htmlspecialchars(SITE_LOGO_ALT); ?>" class="brand-logo">
      <?php else: ?>
        <span class="brand-mark">
          <svg viewBox="0 0 44 44" width="40" height="40" fill="none">
            <circle cx="22" cy="22" r="21" fill="#0A2E36"/>
            <path d="M22 32s-9-5.6-9-12.4C13 15.7 16 13 19.4 13c1.6 0 3 .7 4 1.9C24.4 13.7 25.8 13 27.4 13c3.4 0 6.4 2.7 6.4 6.6C33.8 26.4 22 32 22 32z" fill="#E94B3C"/>
            <path d="M14 21h4l1.8-4 2 7 1.8-5h6.4" stroke="#FAF7F0" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
        <span class="brand-text">SAAOL<em>Bangladesh</em></span>
      <?php endif; ?>
    </a>

    <nav class="main-nav" id="mainNav">
      <a href="index.php" class="<?php echo $current=='index.php'?'active':''; ?>">Home</a>
      <a href="about.php" class="<?php echo $current=='about.php'?'active':''; ?>">About Us</a>
      <a href="#treatments">Treatments</a>
      <a href="#doctors">Doctors</a>
      <a href="#contact">Contact</a>
    </nav>

    <a href="#appointment" class="btn btn-primary header-cta">Book Appointment</a>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="action-dock" id="actionDock">
  <a href="#doctors" class="dock-item" data-label="Find a Doctor">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
  </a>
  <a href="#appointment" class="dock-item" data-label="Book Appointment">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
  </a>
  <a href="https://wa.me/8447366000" class="dock-item dock-whatsapp" data-label="WhatsApp">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.5 8.5 0 01-12.36 7.56L3 20l1.06-5.46A8.5 8.5 0 1121 11.5z"/></svg>
  </a>
</div>
