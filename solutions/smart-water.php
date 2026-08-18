<?php
$base = '../';
$page_title = 'Smart Water Management';
$meta_description = 'Network-wide visibility, non-revenue water reduction, prepaid metering, plumbing rehabilitation, and meter control centres for municipal water networks.';
$active = 'water';
require __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="../solutions.php">Solutions</a> / Smart Water Management</div>
    <span class="eyebrow" style="color:var(--water)">Pillar 02</span>
    <h1 class="page-title">Smart Water Management &amp; Metering</h1>
    <p class="lede">DynaByte treats the municipal water network as a single connected system, from reservoir to household tap, with data flowing back at every stage and configurations tailored to the size, terrain, and priorities of each municipality.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="slideshow reveal" data-slideshow role="region" aria-roledescription="carousel" aria-label="Smart Water Management photos">
      <div class="slideshow-viewport">
        <div class="slideshow-track">
          <div class="slide is-active">
            <img src="../assets/img/photos/water-plumbing-team.jpg" alt="Field team carrying out pipe rehabilitation and connection work" loading="lazy">
            <div class="slide-cap">
              <h4>Plumbing &amp; Rehabilitation</h4>
              <p>Pipe network repair, leak remediation, and coordinated civil/metering works planning.</p>
            </div>
          </div>
          <div class="slide" aria-hidden="true">
            <img src="../assets/img/photos/water-meters-row.jpg" alt="Row of installed domestic prepaid water meters" loading="lazy">
            <div class="slide-cap">
              <h4>Smart Water Metering</h4>
              <p>Network-wide visibility and NRW reduction across bulk and domestic points.</p>
            </div>
          </div>
          <div class="slide contain" aria-hidden="true">
            <img src="../assets/img/photos/water-bulk-meter.png" alt="Blue bulk water meter product photo" loading="lazy">
            <div class="slide-cap">
              <h4>Smart Prepaid Metering</h4>
              <p>Bulk and domestic metering with tamper and leak alerts.</p>
            </div>
          </div>
          <div class="slide" aria-hidden="true">
            <img src="../assets/img/photos/meter-control-centre.jpg" alt="Meter control centre monitor showing a live system portal view with network map" loading="lazy">
            <div class="slide-cap">
              <h4>Meter Control Centre</h4>
              <p>Real-time monitoring, data analysis and reporting, and billing-system integration.</p>
            </div>
          </div>
        </div>
        <button type="button" class="slide-nav prev" aria-label="Previous photo">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button type="button" class="slide-nav next" aria-label="Next photo">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
        </button>
      </div>
      <div class="slide-dots">
        <button type="button" class="dot is-active" aria-label="Show photo 1 of 4"></button>
        <button type="button" class="dot" aria-label="Show photo 2 of 4"></button>
        <button type="button" class="dot" aria-label="Show photo 3 of 4"></button>
        <button type="button" class="dot" aria-label="Show photo 4 of 4"></button>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <span class="eyebrow teal reveal">Smart water management</span>
    <h2 class="section-title reveal">Six capabilities, one connected network view.</h2>
    <div class="grid-3">
      <div class="feature"><h4>Network-Wide Visibility</h4><p>Bulk, domestic, and sensor data on one platform, with a continuous view of losses and demand.</p></div>
      <div class="feature"><h4>Non-Revenue Water Reduction</h4><p>District Metered Areas, bulk-vs-billed reconciliation, and prioritised repair targeting.</p></div>
      <div class="feature"><h4>IoT Connectivity &amp; Telemetry</h4><p>LoRaWAN, Sigfox, NB-IoT, and cellular, with remote automated reading and, where supported, remote valve control.</p></div>
      <div class="feature"><h4>Leak &amp; Event Detection</h4><p>Abnormal/reverse-flow, dry-pipe, and tamper alerts routed directly to field teams.</p></div>
      <div class="feature"><h4>Asset &amp; Network Mapping</h4><p>Metered-connection mapping to support maintenance and capital planning.</p></div>
      <div class="feature"><h4>Billing &amp; Systems Integration</h4><p>API-based integration that reduces reconciliation errors.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow teal reveal">Smart prepaid water metering</span>
    <h2 class="section-title reveal">Revenue collected before the water flows.</h2>
    <p class="section-intro"><b style="color:var(--ink)">Bulk Metering</b> covers reservoirs, pump stations, and zone boundaries with tamper-resistant measurement that locates losses before the customer meter. <b style="color:var(--ink)">Domestic Metering</b> delivers prepaid household meters for upfront revenue collection and direct resident control of usage.</p>
    <div class="benefits">
      <div class="benefit-col">
        <div class="who">Outcomes</div>
        <ul>
          <li>Revenue collected before consumption, reducing bad debt</li>
          <li>Reduced manual meter reading and billing disputes</li>
        </ul>
      </div>
      <div class="benefit-col">
        <div class="who">Outcomes</div>
        <ul>
          <li>Early detection of leaks, bursts, and unauthorised use</li>
          <li>A clear, auditable record of consumption for planning and cost recovery</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <span class="eyebrow teal reveal">Plumbing &amp; infrastructure rehabilitation</span>
    <h2 class="section-title reveal">Metering is only as effective as the network behind it.</h2>
    <p class="section-intro">DynaByte offers professional plumbing services alongside its metering programmes, so municipalities can address ageing and failing infrastructure within the same engagement.</p>
    <div class="grid-4">
      <div class="feature"><h4>Rehabilitation &amp; repair</h4><p>Of ageing pipe networks and connections.</p></div>
      <div class="feature"><h4>Leak detection</h4><p>And remedial work ahead of and during meter installation.</p></div>
      <div class="feature"><h4>Connection works</h4><p>Installation and reinstatement of household and bulk connections.</p></div>
      <div class="feature"><h4>Coordinated planning</h4><p>So metering and civil/plumbing teams operate on one schedule.</p></div>
    </div>
  </div>
</section>

<section class="statement">
  <div class="container">
    <blockquote>A single point of visibility over the entire metered network, bulk and domestic, rather than fragmented readings across departments: real-time meter status, tamper/leak/reverse-flow alerts, remote diagnostics, and council-ready reporting.</blockquote>
    <cite>Meter Control Centre &amp; Data Analysis</cite>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <h2>Looking to reduce non-revenue water in your municipality?</h2>
    <p>We configure every deployment to your network's size, terrain, and priorities.</p>
    <div class="btns">
      <a class="btn btn-primary" href="../contact.php">Request a Consultation</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
