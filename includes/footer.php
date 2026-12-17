</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand-column">
      <a class="brand brand-light" href="index.php"><span class="brand-mark">R</span><span><strong>ROKY</strong><small>HOLDINGS (PVT) LTD.</small></span></a>
      <p class="footer-intro">Water treatment, wastewater management and civil construction solutions, delivered with care and engineering expertise.</p>
      <p class="footer-tagline">Purity of Trust.</p>
      <div class="social-links" aria-label="Social media">
        <a href="<?= e($company['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="ROKY Holdings on LinkedIn">in <span>LinkedIn</span></a>
      </div>
    </div>
    <div class="footer-links"><h4>Explore</h4>
      <a href="index.php">Home</a><a href="about.php">About Us</a><a href="services.php">Our Services</a><a href="projects.php">Projects</a><a href="media.php">Media</a><a href="contact.php">Contact Us</a>
    </div>
    <div class="footer-links"><h4>Our Services</h4>
      <a href="services.php#water-treatment">Water Treatment</a><a href="services.php#wastewater">Wastewater Management</a><a href="services.php#civil">Civil Construction</a><a href="services.php#water-consultancy">Consultancy &amp; Troubleshooting</a>
    </div>
    <div class="footer-contact"><h4>Contact</h4>
      <p><?= e($company['address']) ?></p>
      <span class="contact-label">Sales Hotline</span><a href="tel:<?= e($company['sales_phone_link']) ?>"><?= e($company['sales_phone']) ?></a>
      <span class="contact-label">Service Hotline</span><a href="tel:<?= e($company['service_phone_link']) ?>"><?= e($company['service_phone']) ?></a>
      <span class="contact-label">Main Hotline</span><a href="tel:<?= e($company['main_phone_link']) ?>"><?= e($company['main_phone']) ?></a>
      <a class="footer-email" href="mailto:<?= e($company['email']) ?>"><?= e($company['email']) ?></a>
    </div>
  </div>
  <div class="container copyright"><span>© <?= date('Y') ?> ROKY Holdings (PVT) Ltd. All rights reserved.</span><a href="admin/login.php">Admin</a></div>
</footer>
<script src="assets/js/main.js"></script>
</body></html>
