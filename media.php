<?php
require_once 'config/database.php';
$mediaItems = $pdo->query('SELECT * FROM media_items ORDER BY created_at DESC, id DESC')->fetchAll();
$mediaByType = ['video' => [], 'award' => [], 'exhibition' => [], 'training' => []];
foreach ($mediaItems as $item) {
    $mediaByType[$item['type']][] = $item;
}

$pageTitle = 'Media | ROKY Holdings';
require 'includes/header.php';
?>

<section class="page-hero">
  <div class="container"><span class="eyebrow eyebrow-light">NEWS &amp; KNOWLEDGE</span>
    <h1>ROKY Holdings<br><em>Media.</em></h1>
    <p>Product information, company milestones, exhibitions and training activities.</p>
  </div>
</section>
<section class="section">
  <div class="container media-list">
    <article id="product-introductions"><span class="detail-index">01</span>
      <div><span class="eyebrow">PRODUCT KNOWLEDGE</span>
        <h2>Product <em>Introductions</em></h2>
        <p>Explore product introductions and practical information about water treatment technologies and solutions.</p>
        <?php if ($mediaByType['video']): ?>
          <div class="video-grid">
            <?php foreach ($mediaByType['video'] as $item): ?>
              <div class="video-card">
                <div class="video-frame">
                  <img src="https://img.youtube.com/vi/<?= e($item['youtube_id']) ?>/hqdefault.jpg"
                    alt="Video thumbnail: <?= e($item['title']) ?>" loading="lazy">
                  <button class="video-play-button" type="button" data-video-id="<?= e($item['youtube_id']) ?>"
                    data-video-title="<?= e($item['title']) ?>" aria-label="Play <?= e($item['title']) ?>">
                    <span class="video-play-icon" aria-hidden="true"></span>
                  </button>
                </div>
                <div class="video-info">
                  <h3><?= e($item['title']) ?></h3>
                  <?php if ($item['description']): ?><p><?= nl2br(e($item['description'])) ?></p><?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="media-empty">Product videos will be added soon.</p>
        <?php endif; ?>
      </div>
    </article>
    <article id="awards"><span class="detail-index">02</span>
      <div><span class="eyebrow">RECOGNITION</span>
        <h2><em>Awards</em></h2>
        <?php if ($mediaByType['award']): ?>
          <div class="media-cards">
            <?php foreach ($mediaByType['award'] as $item): ?>
              <div class="media-update-card">
                <?php if ($item['image']): ?><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"><?php endif; ?>
                <div><h3><?= e($item['title']) ?></h3>
                  <?php if ($item['description']): ?><p><?= nl2br(e($item['description'])) ?></p><?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="media-empty">Company awards and recognition will be shared here.</p>
        <?php endif; ?>
      </div>
    </article>
    <article id="exhibitions"><span class="detail-index">03</span>
      <div><span class="eyebrow">INDUSTRY EVENTS</span>
        <h2><em>Exhibitions</em></h2>
        <?php if ($mediaByType['exhibition']): ?>
          <div class="media-cards">
            <?php foreach ($mediaByType['exhibition'] as $item): ?>
              <div class="media-update-card">
                <?php if ($item['image']): ?><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"><?php endif; ?>
                <div><h3><?= e($item['title']) ?></h3>
                  <?php if ($item['description']): ?><p><?= nl2br(e($item['description'])) ?></p><?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="media-empty">Exhibition news and event banners will be shared here.</p>
        <?php endif; ?>
      </div>
    </article>
    <article id="training-programs"><span class="detail-index">04</span>
      <div><span class="eyebrow">CONTINUOUS LEARNING</span>
        <h2>Training <em>Programs</em></h2>
        <?php if ($mediaByType['training']): ?>
          <div class="media-cards">
            <?php foreach ($mediaByType['training'] as $item): ?>
              <div class="media-update-card">
                <?php if ($item['image']): ?><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"><?php endif; ?>
                <div><h3><?= e($item['title']) ?></h3>
                  <?php if ($item['description']): ?><p><?= nl2br(e($item['description'])) ?></p><?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="media-empty">Training activities and programmes will be announced here.</p>
        <?php endif; ?>
      </div>
    </article>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
