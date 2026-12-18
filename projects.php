<?php
require_once 'config/database.php';
$pageTitle = 'Projects | ROKY Holdings';
require 'includes/header.php';

$projects = $pdo->query("SELECT p.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.id) AS rating_count
  FROM projects p
  LEFT JOIN project_ratings r ON r.project_id = p.id
  GROUP BY p.id
  ORDER BY p.created_at DESC")->fetchAll();

$ratingQuery = $pdo->prepare('SELECT project_id, rating FROM project_ratings WHERE visitor_hash = ?');
$ratingQuery->execute([hash('sha256', session_id())]);
$myRatings = $ratingQuery->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<section class="page-hero"><div class="container"><span class="eyebrow eyebrow-light">PROJECT PORTFOLIO</span><h1>Engineering work<br><em>with real-world impact.</em></h1><p>Explore selected project information from ROKY Holdings.</p></div></section>
<section class="section"><div class="container"><div class="section-heading"><div><span class="eyebrow">SELECTED PROJECTS</span><h2>Our <em>projects</em></h2></div></div>
<?php if ($projects): ?>
  <div class="project-grid project-grid-all">
    <?php foreach ($projects as $p):
      $projectId = (int)$p['id'];
      $ratingStars = (int)round((float)$p['average_rating']);
      $myRating = isset($myRatings[$projectId]) ? (int)$myRatings[$projectId] : null;
    ?>
      <article class="project-card project-static" id="project-<?= $projectId ?>">
        <div class="project-image" style="background-image:url('<?= e($p['image'] ?: 'assets/images/project-placeholder.svg') ?>')"></div>
        <div class="project-meta"><span><?= e($p['category']) ?></span><span><?= e($p['status']) ?></span></div>
        <h3><?= e($p['title']) ?></h3>
        <p><?= e($p['location']) ?></p>
        <p class="project-description"><?= nl2br(e($p['description'])) ?></p>
        <div class="project-rating">
          <div class="project-rating-summary">
            <span class="project-rating-stars" aria-hidden="true"><?= str_repeat('★', $ratingStars) . str_repeat('☆', 5 - $ratingStars) ?></span>
            <span><?= (int)$p['rating_count'] ? e(number_format((float)$p['average_rating'], 1) . ' from ' . (int)$p['rating_count'] . ' ' . ((int)$p['rating_count'] === 1 ? 'rating' : 'ratings')) : 'No ratings yet' ?></span>
          </div>
          <form class="project-rating-form" action="project_rate.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="project_id" value="<?= $projectId ?>">
            <label for="rating-<?= $projectId ?>">Rate this project</label>
            <select id="rating-<?= $projectId ?>" name="rating" required>
              <option value="" disabled <?= $myRating === null ? 'selected' : '' ?>>Choose stars</option>
              <?php for ($star = 1; $star <= 5; $star++): ?>
                <option value="<?= $star ?>" <?= $myRating === $star ? 'selected' : '' ?>><?= $star ?> <?= $star === 1 ? 'star' : 'stars' ?></option>
              <?php endfor; ?>
            </select>
            <button class="btn btn-dark" type="submit"><?= $myRating === null ? 'Submit rating' : 'Update rating' ?></button>
          </form>
          <p class="rating-note">You can update your rating during this browser session.</p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="empty-project"><span class="eyebrow">PORTFOLIO UPDATE</span><h3>Project details will be published here.</h3><p>We are preparing project information for this portfolio. Please contact us for details about our experience.</p><a class="text-link" href="contact.php">Enquire about our work →</a></div>
<?php endif; ?>
</div></section>
<?php require 'includes/footer.php'; ?>
