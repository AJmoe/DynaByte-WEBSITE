<?php
/**
 * Site-wide constants. Edit values here — they flow through every page
 * and the footer/contact page automatically.
 */

define('SITE_NAME', 'DynaByte');
define('SITE_TAGLINE', 'Secure Digital Identity & Critical Infrastructure | Smart Water Management');
define('SITE_PHONE_1', '+267 71 069 232');
define('SITE_PHONE_1_HREF', '+26771069232');
define('SITE_PHONE_2', '+267 71 289 895');
define('SITE_PHONE_2_HREF', '+26771289895');
define('SITE_EMAIL', 'info@dynabyte.co.bw');
define('SITE_ADDRESS', 'P.O. Box 175, Serowe, Botswana');
define('SITE_FACEBOOK_URL', 'https://www.facebook.com/profile.php?id=61592494838232');
define('CURRENT_YEAR', date('Y'));

// Where the contact form should send enquiries.
// Update this to a live inbox before the site goes into production —
// see contact-handler.php for setup notes (PHP mail() requires a
// configured mail transport on the host; most shared hosting has one).
define('CONTACT_RECIPIENT', SITE_EMAIL);
