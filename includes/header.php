<?php
require_once __DIR__ . '/site_data.php';
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'ROKY Holdings | Engineering Solutions';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="ROKY Holdings provides water treatment, wastewater management and civil construction engineering solutions in Sri Lanka.">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php" aria-label="ROKY Holdings home"><span class="brand-mark">R</span><span><strong>ROKY</strong><small>HOLDINGS (PVT) LTD.</small></span></a>
    <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-navigation">☰</button>
    <nav class="main-nav" id="primary-navigation" aria-label="Main navigation">
      <a class="<?= $current==='index.php'?'active':'' ?>" href="index.php">Home</a>
      <a class="<?= $current==='about.php'?'active':'' ?>" href="about.php">About Us</a>
      <div class="nav-dropdown <?= $current==='services.php'?'active':'' ?>">
        <a class="nav-dropdown-trigger" href="services.php" aria-haspopup="true">Services <span aria-hidden="true">⌄</span></a>
        <div class="dropdown-menu">
          <div><strong>Water Treatment</strong><a href="services.php#water-treatment">Products &amp; Solutions</a><a href="services.php#water-consultancy">Consultancy &amp; Troubleshooting</a></div>
          <div><strong>Wastewater Management</strong><a href="services.php#wastewater-conventional">Conventional Type</a><a href="services.php#wastewater-package">Package Type</a><a href="services.php#wastewater-hybrid">Hybrid Solutions</a></div>
          <div><strong>Civil Construction</strong><a href="services.php#civil-buildings">Small &amp; Medium Scale Buildings</a><a href="services.php#civil-renovations">Renovations &amp; Antique Houses</a><a href="services.php#civil-tanks">Water Tanks</a><a href="services.php#civil-pipes">Pipe Laying</a></div>
        </div>
      </div>
      <div class="nav-dropdown <?= $current==='media.php'?'active':'' ?>">
        <a class="nav-dropdown-trigger" href="media.php" aria-haspopup="true">Media <span aria-hidden="true">⌄</span></a>
        <div class="dropdown-menu dropdown-menu-small">
          <div><strong>Media &amp; Updates</strong><a href="media.php#product-introductions">Product Introductions</a><a href="media.php#awards">Awards</a><a href="media.php#exhibitions">Exhibitions</a><a href="media.php#training-programs">Training Programs</a></div>
        </div>
      </div>
      <a class="<?= $current==='projects.php'?'active':'' ?>" href="projects.php">Projects</a>
      <a class="nav-cta" href="contact.php">Contact <span>↗</span></a>
    </nav>
  </div>
</header>
<main>
