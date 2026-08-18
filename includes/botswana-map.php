<?php
/**
 * Reusable footprint map — the real Botswana outline (district-boundary
 * detail included), traced from a CC-licensed Wikimedia Commons blank
 * map (see assets/img/photos/CREDITS.md), not a hand-drawn schematic.
 * The path data is large (~44KB) so it lives in its own file and is
 * read in raw rather than pasted inline here.
 *
 * Included on index.php and projects.php. Expects nothing.
 */
$botswana_path_d = file_get_contents(__DIR__ . '/botswana-path-d.txt');
?>
<div class="geo-map geo-map-compact">
  <svg viewBox="0 0 640 676" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Map of Botswana showing DynaByte's Serowe home base and project sites in Francistown, Palapye, and Gaborone">
    <g transform="translate(-18.17,-21.54) scale(0.33649)">
      <path class="geo-outline-real" d="<?= $botswana_path_d ?>"/>
    </g>

    <!-- Serowe — home base -->
    <g class="geo-point hq">
      <circle class="geo-pin-pulse hq" cx="456.9" cy="341.3" r="8"/>
      <circle class="geo-pin-hq" cx="456.9" cy="341.3" r="7"/>
      <text class="geo-label" x="418" y="322" font-weight="600" text-anchor="end">Serowe</text>
      <text class="geo-sub" x="418" y="339" text-anchor="end">Home base</text>
    </g>

    <!-- Francistown -->
    <g class="geo-point">
      <circle class="geo-pin-pulse" cx="511.5" cy="250.0" r="8"/>
      <circle class="geo-pin-dot" cx="511.5" cy="250.0" r="7"/>
      <text class="geo-label" x="524" y="246" font-weight="600">Francistown</text>
      <text class="geo-sub" x="524" y="263">Bulk meter installation</text>
    </g>

    <!-- Palapye -->
    <g class="geo-point">
      <circle class="geo-pin-pulse" cx="485.9" cy="352.7" r="8"/>
      <circle class="geo-pin-dot" cx="485.9" cy="352.7" r="7"/>
      <text class="geo-label" x="499" y="365" font-weight="600">Palapye</text>
      <text class="geo-sub" x="499" y="382">Pilot project</text>
    </g>

    <!-- Gaborone -->
    <g class="geo-point">
      <circle class="geo-pin-pulse" cx="402.6" cy="508.9" r="8"/>
      <circle class="geo-pin-dot" cx="402.6" cy="508.9" r="7"/>
      <text class="geo-label" x="416" y="505" font-weight="600">Gaborone</text>
      <text class="geo-sub" x="416" y="522">Domestic &amp; bulk meters</text>
    </g>
  </svg>
  <p class="geo-map-credit">Base map: <a href="https://commons.wikimedia.org/wiki/File:Blank_map_of_Botswana.svg" target="_blank" rel="noopener">Wikimedia Commons</a>, CC BY-SA 3.0</p>
</div>
