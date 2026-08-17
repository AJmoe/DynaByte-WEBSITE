<?php
$base = '';
$page_title = 'Contact';
$meta_description = 'Ready to modernise your institution\'s secure identity infrastructure or your municipality\'s water network? Get in touch with DynaByte.';
$active = 'contact';
require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Contact</div>
    <h1 class="page-title">Get In Touch</h1>
    <p class="lede">Ready to modernise your institution's secure identity infrastructure or your municipality's water network? Let's talk.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:start; gap:48px;">
      <div>
        <span class="eyebrow navy">Request a consultation</span>
        <h2 class="section-title">Tell us about your institution.</h2>

        <div id="formStatus" class="form-status" style="display:none;"></div>

        <form id="consultationForm" novalidate>
          <!-- Honeypot field — left blank by real visitors, hidden from view -->
          <div style="position:absolute; left:-9999px;" aria-hidden="true">
            <label for="website">Leave this field blank</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="name">Full name *</label>
              <input type="text" id="name" name="name" required>
            </div>
            <div class="field">
              <label for="organisation">Organisation *</label>
              <input type="text" id="organisation" name="organisation" required>
            </div>
            <div class="field">
              <label for="email">Email address *</label>
              <input type="email" id="email" name="email" required>
            </div>
            <div class="field">
              <label for="phone">Phone number</label>
              <input type="tel" id="phone" name="phone">
            </div>
            <div class="field full">
              <label for="sector">Area of interest</label>
              <select id="sector" name="sector">
                <option value="">Select an area…</option>
                <option value="identity">Secure Digital Identity &amp; Critical Infrastructure</option>
                <option value="water">Smart Water Management</option>
                <option value="both">Both</option>
                <option value="other">Not sure / other</option>
              </select>
            </div>
            <div class="field full">
              <label for="message">Message *</label>
              <textarea id="message" name="message" required placeholder="Tell us about your institution and what you're looking to solve."></textarea>
            </div>
          </div>

          <button type="submit" class="btn btn-primary" style="margin-top:20px;">Submit Request</button>
          <p class="form-note">We respond to every enquiry directly — no automated chat, no mailing list sign-up.</p>
        </form>
      </div>

      <div>
        <span class="eyebrow navy">Direct contact</span>
        <h2 class="section-title">Reach us directly.</h2>
        <div class="card">
          <div class="contact-line">
            <span class="ico">Tel</span>
            <a href="tel:<?= SITE_PHONE_1_HREF ?>"><?= SITE_PHONE_1 ?></a>
          </div>
          <div class="contact-line">
            <span class="ico">Tel</span>
            <a href="tel:<?= SITE_PHONE_2_HREF ?>"><?= SITE_PHONE_2 ?></a>
          </div>
          <div class="contact-line">
            <span class="ico">@</span>
            <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
          </div>
          <div class="contact-line">
            <span class="ico">Loc</span>
            <span><?= SITE_ADDRESS ?></span>
          </div>
        </div>
        <p class="form-note" style="margin-top:16px;">Company profile and further documentation available on request.</p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
