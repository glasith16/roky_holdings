<?php
require_once 'config/database.php';
$pageTitle='Projects | ROKY Holdings'; require 'includes/header.php';
$projects=$pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
?>
<section class="page-hero"><div class="container"><span class="eyebrow eyebrow-light">PROJECT PORTFOLIO</span><h1>Engineering work<br><em>with real-world impact.</em></h1><p>Explore selected project information from ROKY Holdings.</p></div></section>
<section class="section"><div class="container"><div class="section-heading"><div><span class="eyebrow">SELECTED PROJECTS</span><h2>Our <em>projects</em></h2></div></div>
<?php if ($projects): ?><div class="project-grid project-grid-all"><?php foreach($projects as $p): ?><article class="project-card project-static"><div class="project-image" style="background-image:url('<?= e($p['image'] ?: 'assets/images/project-placeholder.svg') ?>')"></div><div class="project-meta"><span><?= e($p['category']) ?></span><span><?= e($p['status']) ?></span></div><h3><?= e($p['title']) ?></h3><p><?= e($p['location']) ?></p><p class="project-description"><?= nl2br(e($p['description'])) ?></p></article><?php endforeach; ?></div>
<?php else: ?><div class="empty-project"><span class="eyebrow">PORTFOLIO UPDATE</span><h3>Project details will be published here.</h3><p>We are preparing project information for this portfolio. Please contact us for details about our experience.</p><a class="text-link" href="contact.php">Enquire about our work →</a></div><?php endif; ?>
</div></section>
<?php require 'includes/footer.php'; ?>
