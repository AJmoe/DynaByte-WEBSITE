<?php
/**
 * Decorative fingerprint watermark (original artwork — generated
 * concentric-arc pattern, not a real print). Caller wraps this include
 * in a positioned container and sets width via CSS on .fingerprint-mark;
 * pass $fp_color (any CSS color) to tint the strokes, defaults to white.
 */
$fp_color = $fp_color ?? '#ffffff';
?>
<svg class="fingerprint-mark" viewBox="0 0 600 640" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <g fill="none" stroke="<?= htmlspecialchars($fp_color) ?>" stroke-width="4" stroke-linecap="round">
    <path d="M307.9,301.6 A25.3,24.6 0 1 1 291.2,301.9"/>
    <path d="M313.6,287.6 A36.6,37.0 0 1 1 292.0,288.2"/>
    <path d="M319.5,273.8 A45.1,48.7 0 1 1 287.4,275.9"/>
    <path d="M324.7,258.7 A57.2,61.8 0 1 1 280.8,260.8"/>
    <path d="M331.6,246.6 A68.5,73.8 0 1 1 272.2,246.7"/>
    <path d="M325.2,233.2 A80.4,81.7 0 1 1 272.1,232.6"/>
    <path d="M321.1,218.7 A87.6,93.5 0 1 1 269.9,218.2"/>
    <path d="M331.1,207.9 A98.2,106.8 0 1 1 257.3,207.9"/>
    <path d="M333.0,197.5 A110.2,116.3 0 1 1 249.0,202.1"/>
    <path d="M348.5,189.7 A121.2,129.2 0 1 1 250.2,190.4"/>
    <path d="M347.3,177.1 A130.8,140.2 0 1 1 269.2,174.3"/>
    <path d="M352.1,166.0 A140.5,152.8 0 1 1 267.2,163.5"/>
    <path d="M369.4,162.3 A152.9,163.2 0 1 1 242.8,161.4"/>
    <path d="M358.0,143.6 A162.2,176.5 0 1 1 238.3,146.9"/>
    <path d="M375.8,139.9 A171.2,187.7 0 1 1 227.1,136.1"/>
    <path d="M353.6,116.3 A185.0,197.8 0 1 1 243.0,113.9"/>
    <path d="M366.0,105.1 A194.3,209.8 0 1 1 242.4,97.8"/>
    <path d="M357.7,84.7 A204.4,222.2 0 1 1 228.4,87.0"/>
    <path d="M393.3,81.9 A215.6,235.0 0 1 1 210.0,80.4"/>
    <path d="M385.3,63.6 A225.0,245.2 0 1 1 207.8,70.6"/>
    <path d="M360.6,44.3 A234.7,254.5 0 1 1 245.8,45.8"/>
  </g>
</svg>
