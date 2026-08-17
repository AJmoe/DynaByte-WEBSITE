<?php
/**
 * Original network diagram: DynaByte as the coordinating node, four
 * partner categories around it. No stock imagery fit "partnership"
 * without implying a specific named/logo'd company, so this is drawn.
 */
?>
<div class="geo-map reveal" style="max-width:560px;margin:0 auto;">
  <svg viewBox="0 0 560 460" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diagram showing DynaByte coordinating four partner categories: secure ICT, water management, hardware manufacturing, and field services">
    <g stroke="var(--border-strong)" stroke-width="1.5" stroke-dasharray="4 4" fill="none">
      <line x1="280" y1="230" x2="120" y2="90"/>
      <line x1="280" y1="230" x2="440" y2="90"/>
      <line x1="280" y1="230" x2="120" y2="370"/>
      <line x1="280" y1="230" x2="440" y2="370"/>
    </g>

    <!-- centre: DynaByte -->
    <g>
      <circle cx="280" cy="230" r="46" fill="var(--navy)" stroke="var(--accent)" stroke-width="2"/>
      <text x="280" y="226" text-anchor="middle" font-family="Plex Serif, Georgia, serif" font-weight="600" font-size="15" fill="#fff">DynaByte</text>
      <text x="280" y="242" text-anchor="middle" font-family="Plex Mono, monospace" font-size="9" letter-spacing="0.06em" fill="rgba(255,255,255,0.6)">COORDINATOR</text>
    </g>

    <!-- Secure ICT / Vlatacom -->
    <g>
      <rect x="60" y="60" width="120" height="60" fill="var(--surface)" stroke="var(--accent)" stroke-width="1.5"/>
      <text x="120" y="86" text-anchor="middle" font-family="Plex Sans, sans-serif" font-weight="600" font-size="12.5" fill="var(--ink)">Secure ICT</text>
      <text x="120" y="102" text-anchor="middle" font-family="Plex Mono, monospace" font-size="9.5" fill="var(--ink-faint)">incl. Vlatacom</text>
    </g>

    <!-- Water management -->
    <g>
      <rect x="380" y="60" width="120" height="60" fill="var(--surface)" stroke="var(--water)" stroke-width="1.5"/>
      <text x="440" y="86" text-anchor="middle" font-family="Plex Sans, sans-serif" font-weight="600" font-size="12.5" fill="var(--ink)">Water</text>
      <text x="440" y="102" text-anchor="middle" font-family="Plex Mono, monospace" font-size="9.5" fill="var(--ink-faint)">Management</text>
    </g>

    <!-- Hardware manufacturing -->
    <g>
      <rect x="60" y="340" width="120" height="60" fill="var(--surface)" stroke="var(--border-strong)" stroke-width="1.5"/>
      <text x="120" y="366" text-anchor="middle" font-family="Plex Sans, sans-serif" font-weight="600" font-size="12.5" fill="var(--ink)">Hardware</text>
      <text x="120" y="382" text-anchor="middle" font-family="Plex Mono, monospace" font-size="9.5" fill="var(--ink-faint)">Manufacturing</text>
    </g>

    <!-- Field services -->
    <g>
      <rect x="380" y="340" width="120" height="60" fill="var(--surface)" stroke="var(--border-strong)" stroke-width="1.5"/>
      <text x="440" y="366" text-anchor="middle" font-family="Plex Sans, sans-serif" font-weight="600" font-size="12.5" fill="var(--ink)">Field</text>
      <text x="440" y="382" text-anchor="middle" font-family="Plex Mono, monospace" font-size="9.5" fill="var(--ink-faint)">Services</text>
    </g>
  </svg>
</div>
