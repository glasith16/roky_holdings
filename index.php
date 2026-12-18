<?php
require_once 'config/database.php';
$pageTitle = 'ROKY Holdings | Engineering Solutions';
require 'includes/header.php';
$projects = $pdo->query("SELECT p.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.id) AS rating_count
  FROM projects p
  LEFT JOIN project_ratings r ON r.project_id = p.id
  GROUP BY p.id
  ORDER BY p.created_at DESC
  LIMIT 3")->fetchAll();
?>

<section class="hero" aria-label="ROKY Holdings industrial water filtration solutions">
  <img class="hero-banner-image" src="assets/images/water-treatment-hero.png"
    alt="ROKY Holdings industrial water filtration systems for a sustainable future">
</section>






<section class="trust-strip">
  <div class="container trust-inner"><span>CIDA-REGISTERED COMPANY</span><span>DESIGN
      &amp; BUILD APPROACH</span><span>
      PUBLIC &amp; PRIVATE SECTOR</s pan><span>ENGINEERING CONSULTANCY</span></div>
</section>


<section class="section intro-section">





  <div class="container intro-grid">
    <div><span class="eyebrow">WHO WE ARE</span>
      <h2>Engineering expertise.<br><em>Solutions you can rely on.</em></h2>
    </div>
    <div class="intro-copy">
      <p class="lead">ROKY Holdings (PVT) Ltd. is an engineering solutions provider focused on delivering dependable
        infrastructure and environmental solutions.</p>
      <p>With a design-and-build approach, our team combines technical knowledge, practical experience and responsive
        consultancy to help clients solve complex engineering challenges.</p><a class="text-link" href="about.php">Learn
        more about us <span>→</span></a>
    </div>
  </div>











</section>






<section class="section services-section">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow">WHAT WE DO
        </span>
        <h2>Our core <em>capabilities</em></h2>
      </div><a class="text-link" href="services.php">View all services
        <span>→</span></a>
    </div>






    <div class="service-grid">
      <a class="service-card" href="services.php#water-treatment">
        <span class="service-number">01 / WATER</span>
        <div class="service-icon">≈</div>
        <h3>Water Treatment</h3>
        <p>Water treatment solutions designed around quality, performance and operational needs.</p>
        <span class="card-arrow">↗</span>
      </a>
      <a class="service-card" href="services.php#wastewater"><span class="service-number">02 / ENVIRONMENT</span>
        <div class="service-icon">◉</div>
        <h3>Wastewater Management</h3>
        <p>Practical wastewater solutions that support responsible management and compliance.</p><span
          class="card-arrow">↗</span>
      </a>

      <a class="service-card" href="services.php#civil"><span class="service-number">03 / INFRASTRUCTURE</span>
        <div class="service-icon">⌂</div>
        <h3>Civil Construction</h3>
        <p>Construction and infrastructure services delivered with a focus on quality and reliability.</p><span
          class="card-arrow">↗</span>
      </a>
    </div>






  </div>
</section>
<section class="feature-band">
  <div class="container feature-grid">
    <div><span class="eyebrow eyebrow-light">THE ROKY APPROACH</span>
      <h2>From concept to completion,<br><em>we engineer with purpose.</em></h2>
    </div>
    <div>
      <p>Our design-and-build approach brings consultancy, engineering design and practical delivery together—helping
        clients move forward with confidence.</p><a class="btn btn-outline-light" href="contact.php">Discuss your
        project <span>↗</span></a>
    </div>
  </div>
</section>
<section class="section projects-section">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow">OUR WORK</span>
        <h2>Projects &amp; <em>experience</em></h2>
      </div><a class="btn btn-dark" href="projects.php">View more projects <span>↗</span></a>
    </div>
    <div class="project-grid">
      <?php if ($projects):
        foreach ($projects as $project):
          $ratingStars = (int) round((float) $project['average_rating']); ?>
          <a class="project-card" href="projects.php">
            <div class="project-image"
              style="background-image:url('<?= e($project['image'] ?: 'assets/images/project-placeholder.svg') ?>')"></div>
            <div class="project-meta"><span><?= e($project['category']) ?></span><span>↗</span></div>
            <h3><?= e($project['title']) ?></h3>
            <p><?= e($project['location']) ?></p>
            <div class="project-rating-summary"><span class="project-rating-stars"
                aria-hidden="true"><?= str_repeat('★', $ratingStars) . str_repeat('☆', 5 - $ratingStars) ?></span><span><?= (int) $project['rating_count'] ? e(number_format((float) $project['average_rating'], 1) . ' (' . (int) $project['rating_count'] . ')') : 'No ratings yet' ?></span>
            </div>
          </a>
        <?php endforeach; else: ?>
        <div class="empty-project"><span class="eyebrow">PROJECT PORTFOLIO</span>
          <h3>Our project stories are coming soon.</h3>
          <p>Contact our team to learn more about our current work and capabilities.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<section class="cta-section">
  <div class="container cta-inner">
    <div><span class="eyebrow eyebrow-light">HAVE A PROJECT IN MIND?</span>
      <h2>Let's build something<br><em>that makes a difference.</em></h2>
    </div><a class="btn btn-primary" href="contact.php">Start a conversation <span>↗</span></a>
  </div>
</section>
<?php require 'includes/footer.php'; ?>