</main>

<footer class="site-footer">
  <div class="container footer-top">
    <div>
      <a class="brand" href="<?= $base ?>index.php">
        <img src="<?= $base ?>assets/img/dynabyte-mark-white.png" alt="">
        <span>DynaByte</span>
      </a>
      <p><?= SITE_TAGLINE ?>. 100% Botswana-owned, with delivery teams rooted in Serowe.</p>
    </div>

    <div class="footer-col">
      <h5>Solutions</h5>
      <ul>
        <li><a href="<?= $base ?>solutions/secure-identity.php">Secure Identity &amp; Infrastructure</a></li>
        <li><a href="<?= $base ?>solutions/smart-water.php">Smart Water Management</a></li>
        <li><a href="<?= $base ?>solutions.php">Solutions overview</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h5>Company</h5>
      <ul>
        <li><a href="<?= $base ?>about.php">About DynaByte</a></li>
        <li><a href="<?= $base ?>partners.php">Partners</a></li>
        <li><a href="<?= $base ?>projects.php">Projects &amp; Footprint</a></li>
        <li><a href="<?= $base ?>contact.php">Contact</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h5>Get in touch</h5>
      <ul>
        <li><a href="tel:<?= SITE_PHONE_1_HREF ?>"><?= SITE_PHONE_1 ?></a></li>
        <li><a href="tel:<?= SITE_PHONE_2_HREF ?>"><?= SITE_PHONE_2 ?></a></li>
        <li><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
        <li><?= SITE_ADDRESS ?></li>
      </ul>
    </div>
  </div>

  <div class="container footer-bottom">
    <p>© <?= CURRENT_YEAR ?> DynaByte. All rights reserved. · 100% Botswana-owned · Serowe, Botswana</p>
    <p class="footer-dev-note">
      <a class="footer-dev-link" href="https://ajmoe.github.io/Nexora-Synth/" target="_blank" rel="noopener noreferrer" aria-label="Visit Nexora Synth">
        <span>This website was developed by</span>
        <img src="<?= $base ?>assets/img/nexora-synth-full-transparent.png" alt="Nexora Synth logo">
        <span class="footer-dev-tooltip" role="tooltip">Click this to visit the site</span>
      </a>
    </p>
  </div>
</footer>

<script src="<?= $base ?>assets/js/main.js"></script>
</body>
</html>
