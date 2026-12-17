<?php
require_once 'config/database.php';
$pageTitle = 'ROKY Holdings | Engineering Solutions';
require 'includes/header.php';
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>
<section class="hero">
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <span class="eyebrow eyebrow-light">ENGINEERING • DESIGN • BUILD</span>
    <h1>Engineering solutions<br><em>that move life forward.</em></h1>
    <p>Reliable, practical engineering services in water treatment, wastewater management and civil construction.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="services.php">Explore our services <span>↗</span></a><a class="text-link light-link" href="about.php">Discover ROKY <span>→</span></a></div>
    <div class="hero-note"><span class="note-line"></span><span>Design &amp; build engineering solutions</span></div>
  </div>
  <div class="hero-side-label">ROKY HOLDINGS · SRI LANKA</div>
</section>
<section class="trust-strip"><div class="container trust-inner"><span>CIDA-REGISTERED COMPANY</span><span>DESIGN &amp; BUILD APPROACH</span><span>PUBLIC &amp; PRIVATE SECTOR</span><span>ENGINEERING CONSULTANCY</span></div></section>
<section class="section intro-section">
  <div class="container intro-grid">
    <div><span class="eyebrow">WHO WE ARE</span><h2>Engineering expertise.<br><em>Solutions you can rely on.</em></h2></div>
    <div class="intro-copy"><p class="lead">ROKY Holdings (PVT) Ltd. is an engineering solutions provider focused on delivering dependable infrastructure and environmental solutions.</p><p>With a design-and-build approach, our team combines technical knowledge, practical experience and responsive consultancy to help clients solve complex engineering challenges.</p><a class="text-link" href="about.php">Learn more about us <span>→</span></a></div>
  </div>
</section>
<section class="section services-section">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">WHAT WE DO</span><h2>Our core <em>capabilities</em></h2></div><a class="text-link" href="services.php">View all services <span>→</span></a></div>
    <div class="service-grid">
      <a class="service-card" href="services.php#water"><span class="service-number">01 / WATER</span><div class="service-icon">≈</div><h3>Water Treatment</h3><p>Water treatment solutions designed around quality, performance and operational needs.</p><span class="card-arrow">↗</span></a>
      <a class="service-card" href="services.php#wastewater"><span class="service-number">02 / ENVIRONMENT</span><div class="service-icon">◉</div><h3>Wastewater Management</h3><p>Practical wastewater solutions that support responsible management and compliance.</p><span class="card-arrow">↗</span></a>
      <a class="service-card" href="services.php#civil"><span class="service-number">03 / INFRASTRUCTURE</span><div class="service-icon">⌂</div><h3>Civil Construction</h3><p>Construction and infrastructure services delivered with a focus on quality and reliability.</p><span class="card-arrow">↗</span></a>
    </div>
  </div>
</section>
<section class="feature-band"><div class="container feature-grid"><div><span class="eyebrow eyebrow-light">THE ROKY APPROACH</span><h2>From concept to completion,<br><em>we engineer with purpose.</em></h2></div><div><p>Our design-and-build approach brings consultancy, engineering design and practical delivery together—helping clients move forward with confidence.</p><a class="btn btn-outline-light" href="contact.php">Discuss your project <span>↗</span></a></div></div></section>
<section class="section projects-section"><div class="container"><div class="section-heading"><div><span class="eyebrow">OUR WORK</span><h2>Projects &amp; <em>experience</em></h2></div><a class="text-link" href="projects.php">Explore projects <span>→</span></a></div>
<div class="project-grid">
<?php if ($projects): foreach ($projects as $project): ?>
<a class="project-card" href="projects.php"><div class="project-image" style="background-image:url('<?= e($project['image'] ?: 'assets/images/project-placeholder.svg') ?>')"></div><div class="project-meta"><span><?= e($project['category']) ?></span><span>↗</span></div><h3><?= e($project['title']) ?></h3><p><?= e($project['location']) ?></p></a>
<?php endforeach; else: ?>
<div class="empty-project"><span class="eyebrow">PROJECT PORTFOLIO</span><h3>Our project stories are coming soon.</h3><p>Contact our team to learn more about our current work and capabilities.</p></div>
<?php endif; ?>
</div></div></section>
<section class="cta-section"><div class="container cta-inner"><div><span class="eyebrow eyebrow-light">HAVE A PROJECT IN MIND?</span><h2>Let's build something<br><em>that makes a difference.</em></h2></div><a class="btn btn-primary" href="contact.php">Start a conversation <span>↗</span></a></div></section>
<?php require 'includes/footer.php'; ?>
