<?php
$base = '';
$page_title = 'Projects & Footprint';
$meta_description = 'DynaByte\'s project delivery footprint spans Botswana, from our home base in Serowe to project sites across the country.';
$active = 'projects';
require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Projects &amp; Footprint</div>
    <h1 class="page-title">Projects &amp; Footprint</h1>
    <p class="lede">DynaByte's project delivery footprint spans Botswana, from our home base in Serowe to project sites across the country, and extends to the secure identity and critical-infrastructure engineering delivered in partnership with Vlatacom.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split reveal">
      <div>
        <span class="eyebrow navy">Smart prepaid water meter installation</span>
        <h2 class="section-title">Subcontractor to Leeroy Systems</h2>
        <p style="font-size:15px; line-height:1.75; color:var(--ink-soft);">Engaged as a subcontractor to Leeroy Systems for the installation of smart prepaid water meters, contributing field installation capacity to a national smart-metering rollout.</p>
      </div>
      <div class="imgwrap">
        <img src="assets/img/photos/meter-control-centre.jpg" alt="Live meter control centre monitor from the Leeroy Systems national smart-metering rollout" loading="lazy">
        <span class="tag">Live system portal view</span>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <span class="eyebrow navy reveal">Footprint</span>
    <h2 class="section-title reveal">Where our project work has taken us.</h2>
    <div class="split reverse reveal" style="align-items:start;">
      <?php require __DIR__ . '/includes/botswana-map.php'; ?>
      <div class="grid-2" style="gap:20px;">
        <div class="feature" style="border-left-color:var(--water)">
          <h4>Serowe · Home base</h4>
          <p>DynaByte's home base, from where our delivery teams operate across the country.</p>
        </div>
        <div class="feature">
          <h4>Francistown</h4>
          <p>Subcontracted for the installation of bulk meters to support billing accuracy and network monitoring.</p>
        </div>
        <div class="feature">
          <h4>Gaborone</h4>
          <p>Engaged for the installation of both domestic and bulk meters as part of the city's metering rollout.</p>
        </div>
        <div class="feature">
          <h4>Palapye</h4>
          <p>Delivered a pilot metering project for Palapye, ahead of wider rollout.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <h2>Have a project in mind?</h2>
    <p>Tell us about your institution's infrastructure and priorities.</p>
    <div class="btns">
      <a class="btn btn-primary" href="contact.php">Request a Consultation</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
