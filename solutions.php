<?php
$base = '';
$page_title = 'Solutions';
$meta_description = 'Two pillars, one engineering standard: Secure Digital Identity & Critical Infrastructure, and Smart Water Management.';
$active = 'solutions';
require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Solutions</div>
    <h1 class="page-title">Two pillars, one engineering standard.</h1>
    <p class="lede">DynaByte treats secure identity and municipal water as one discipline applied to two systems, both engineered with the same security-first standard and configured to each client's infrastructure and priorities.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="pillar-card copper reveal">
        <div class="preview-strip">
          <img src="assets/img/photos/device-vlad1.jpg" alt="vLAD-1 login and access device" loading="lazy">
          <img src="assets/img/photos/device-vkds.jpg" alt="vKDS key distribution system" loading="lazy">
        </div>
        <span class="eyebrow copper">Pillar 01</span>
        <h3>Secure Digital Identity &amp; Critical Infrastructure</h3>
        <p>National eID, encryption &amp; authentication devices, biometrics, border/asset protection, delivered as technical partner to Vlatacom for Government, Parastatals, and Private Institutions.</p>
        <ul style="margin-bottom:18px;">
          <li class="feature" style="border-left:none; padding-left:0;"><p style="color:var(--ink-soft); font-size:13.8px;">Login &amp; access devices, file/voice encryption, key distribution</p></li>
          <li class="feature" style="border-left:none; padding-left:0;"><p style="color:var(--ink-soft); font-size:13.8px;">National eID enrolment, personalisation, and lifecycle management</p></li>
          <li class="feature" style="border-left:none; padding-left:0;"><p style="color:var(--ink-soft); font-size:13.8px;">Data sovereignty: systems and keys hosted within national borders</p></li>
        </ul>
        <a class="more" href="solutions/secure-identity.php">Explore Secure Identity &amp; Critical Infrastructure <span class="arrow">→</span></a>
      </div>
      <div class="pillar-card teal reveal" style="--i:1">
        <div class="preview-strip">
          <img src="assets/img/photos/water-meters-row.jpg" alt="Row of installed prepaid water meters" loading="lazy">
          <img src="assets/img/photos/water-plumbing-team.jpg" alt="Field team carrying out plumbing rehabilitation work" loading="lazy">
        </div>
        <span class="eyebrow teal">Pillar 02</span>
        <h3>Smart Water Management</h3>
        <p>Prepaid bulk &amp; domestic metering, non-revenue water reduction, infrastructure rehabilitation, and meter control centres, treating the network as one connected system from reservoir to tap.</p>
        <ul style="margin-bottom:18px;">
          <li class="feature" style="border-left:none; padding-left:0;"><p style="color:var(--ink-soft); font-size:13.8px;">Network-wide visibility and IoT connectivity (LoRaWAN, Sigfox, NB-IoT, cellular)</p></li>
          <li class="feature" style="border-left:none; padding-left:0;"><p style="color:var(--ink-soft); font-size:13.8px;">Prepaid bulk and domestic metering with tamper and leak detection</p></li>
          <li class="feature" style="border-left:none; padding-left:0;"><p style="color:var(--ink-soft); font-size:13.8px;">Plumbing, rehabilitation, and council-ready reporting</p></li>
        </ul>
        <a class="more" href="solutions/smart-water.php">Explore Smart Water Management <span class="arrow">→</span></a>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container-narrow" style="text-align:center;">
    <span class="eyebrow navy reveal">One standard</span>
    <h2 class="section-title reveal">Why the two pillars share one engineering team.</h2>
    <p style="color:var(--ink-soft); font-size:15.5px; line-height:1.75;">Both business lines draw on the same foundation: secure information and communication technology, applied cryptography, and disciplined field delivery. A meter control centre and a national identity register are, at heart, the same problem: protecting data, revenue, and credentials at scale, engineered differently for the infrastructure each one runs on.</p>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <h2>Not sure which pillar fits your project?</h2>
    <p>Tell us what your institution is trying to solve, and we'll point you to the right team.</p>
    <div class="btns">
      <a class="btn btn-primary" href="contact.php">Request a Consultation</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
