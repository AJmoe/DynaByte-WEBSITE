<?php
$base = '';
$page_title = 'Partners';
$meta_description = 'DynaByte works through a coordinated network of strategic partnerships spanning secure ICT, water management, hardware manufacturing, and specialist field services.';
$active = 'partners';
require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Partners</div>
    <h1 class="page-title">Strategic Partnerships</h1>
    <p class="lede">DynaByte does not work alone. We maintain strategic partnerships across secure ICT, water management, hardware manufacturing, and specialist field services — combining cryptographic security, metering hardware, IoT connectivity, and civil works under one coordinated delivery team.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php require __DIR__ . '/includes/partner-network.php'; ?>
  </div>
</section>

<section class="section section-alt">
  <div class="container-narrow">
    <p style="color:var(--ink-soft); font-size:15.5px; line-height:1.8; margin-bottom:32px;" class="reveal">
      This model gives our partners integrated delivery without being locked into a single vendor's limitations: DynaByte takes responsibility for the outcome, while drawing on the right specialist partner for each layer of the solution.
    </p>

    <div class="partner-row">
      <div class="label">Secure ICT</div>
      <div class="txt"><b>Vlatacom</b> — our technical partner for secure digital identity and critical-infrastructure engineering, including encryption, authentication, and national eID systems.</div>
    </div>
    <div class="partner-row">
      <div class="label">Water Management</div>
      <div class="txt">Specialist partners supporting smart metering, IoT connectivity, and network monitoring for municipal clients.</div>
    </div>
    <div class="partner-row">
      <div class="label">Hardware Manufacturing</div>
      <div class="txt">Partners supplying metering hardware and secure devices to DynaByte's specification.</div>
    </div>
    <div class="partner-row">
      <div class="label">Field Services</div>
      <div class="txt">Coordinated installation, plumbing, and civil-works teams delivering on the ground across Botswana.</div>
    </div>

    <div class="note-box" style="margin-top:32px;">
      This page lists partnership categories rather than a full roster of named partners — several partner relationships involve government-linked or security-sensitive work, and are named here only where DynaByte and the partner have agreed to public disclosure.
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <h2>Interested in a coordinated delivery partner?</h2>
    <p>One accountable partner, drawing on the right specialist for each layer of your project.</p>
    <div class="btns">
      <a class="btn btn-primary" href="contact.php">Request a Consultation</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
