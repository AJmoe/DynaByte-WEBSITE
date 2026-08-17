# Image sources & credits

## Pulled from the DynaByte 2026 Company Profile (already DynaByte's own material)

- `device-vlad1.jpg`, `device-vpcpfc.jpg`, `device-vpcpv.jpg`, `device-vkds.jpg` — product photography of the four identity/encryption devices, extracted from page 7 of the company profile PDF.
- `water-meters-row.jpg`, `water-bulk-meter.png`, `water-plumbing-team.jpg`, `meter-control-centre.jpg` — smart water metering, field, and control-centre photography, extracted from page 11 of the company profile PDF. `meter-control-centre.jpg` shows a real "System Portal View" screen with Leeroy Systems branding visible — it's the genuine screen from the Leeroy Systems rollout mentioned in Projects & Footprint.
- `hero-architecture.jpg` — the abstract glass/steel architecture photo used as a section divider throughout the profile PDF (page 1). Used here treated with a navy overlay as a textural hero background, not as a claim about any specific DynaByte site. **Confirm with DynaByte that their license for this photo (likely a stock-photo license taken out for the PDF) covers standalone website use** — PDF/print licenses and web licenses aren't always the same grant.

None of the above needed an external license search — they're DynaByte's own material already.

## Sourced externally (Wikimedia Commons)

- `gaborone-skyline.jpg` — **"GaboroneSkyline.jpg"** by Iulus Ascanius (English Wikipedia). **Public domain** — no attribution legally required, but crediting here as good practice. https://commons.wikimedia.org/wiki/File:GaboroneSkyline.jpg
- `includes/botswana-path-d.txt` (the footprint-map outline on Home and Projects) — traced from **"Blank map of Botswana.svg"**, Wikimedia Commons, **CC BY-SA 3.0**: https://commons.wikimedia.org/wiki/File:Blank_map_of_Botswana.svg. Only the path geometry was kept (district boundaries included); colours/styling are ours. The required attribution is already on-page, under the map (`.geo-map-credit` in `includes/botswana-map.php`) — don't remove it without swapping in a different base map. Town markers (Serowe, Francistown, Palapye, Gaborone) are positioned by approximate real coordinates, not traced from the source file, so treat their placement as indicative rather than survey-accurate.

## Deliberately not used

While sourcing images for this pass, three external candidates were found and rejected — noting why, so nobody re-adds them later without checking:

- A fingerprint-scanner photo — rejected because a competitor's brand ("eSSL") is visible on the device in frame.
- A UK reservoir/water-treatment photo — rejected as visually wrong (lush green English countryside doesn't read as Botswana).
- A Gaborone water-tower photo — rejected because the tower is shown behind barbed wire in a state of visible disrepair, which undercuts DynaByte's "we modernise and protect infrastructure" positioning rather than supporting it.

Everywhere a photo wasn't a good fit, the site uses an original graphic instead (fingerprint motif on Secure Identity, the partner-network diagram on Partners) — see `includes/fingerprint-mark.php` and `includes/partner-network.php`.

## Before production launch

Treat every image on this list as a placeholder in the sense that DynaByte should confirm rights/appropriateness before public launch — particularly `hero-architecture.jpg` (license scope) and the product/field photos (fine to reuse since they're already public in DynaByte's own PDF, but worth confirming nothing in-frame should be blurred, e.g. the Leeroy Systems screen).
