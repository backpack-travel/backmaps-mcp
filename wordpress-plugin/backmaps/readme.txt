=== Backmaps – Interactive Maps & Travel Routes ===
Contributors: backpacktravel
Tags: maps, interactive map, travel map, openstreetmap, route map
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed free, zero-API-key interactive world maps, 3D buildings, terrain, custom markers, and travel routes from Backmaps via Gutenberg block or shortcode.

== Description ==

**Backmaps** lets you embed fast, responsive, worldwide interactive maps into any WordPress post or page **without API keys, billing cards, or monthly map load quotas**.

Built on OpenStreetMap and Protomaps vector tiles by the [Backpack.travel](https://backpack.travel/) team, Backmaps is designed for travel blogs, city guides, local businesses, outdoor sites, and itinerary creators.

### Key Features

* **Zero API Keys & Zero Billing Quotas:** Install, drop in a Gutenberg block or `[backmaps]` shortcode, and publish immediately.
* **Native Gutenberg Block with Live Preview:** Visually configure coordinates, routes, saved Backmaps links, 3D buildings, terrain, theme, and height right in the Block Editor.
* **Point-to-Point & Multi-Stop Routes:** Render real driving (`car`), walking (`foot`), cycling (`bike`), or `scooter` routes with optional `via` waypoints.
* **12 Visual Map Styles:** Switch between `classic`, `diorama`, `atlas70`, `blueprint`, `eco`, `retro`, `mono`, `comic`, `medieval`, `pirate`, `ribbon`, and `starship` — plus Light and Dark themes.
* **3D Buildings & Terrain Relief:** Toggle 3D urban extrusions (`view3d`) and topographic terrain layers (`terrain` / `relief3d`).
* **Saved Backmaps Integration:** Paste any share link from [Backmaps](https://backmaps.app/) to embed multi-day travel itineraries and bookmark collections.
* **14 Map Languages:** Automatically inherits your WordPress site language or overrides per map (`en`, `ru`, `de`, `es`, `fr`, `it`, `pt`, `tr`, `zh`, `ja`, `ko`, `ar`, `fa`, `hi`).
* **Lightweight & Lazy-Loaded:** Uses a clean native `loading="lazy"` iframe with zero third-party JavaScript bundles injected into your site.

### Shortcode Examples

Single location marker with popup:
`[backmaps lat="13.75335" lng="100.50748" zoom="15" title="Wat Saket" desc="Golden Mount Temple" open="1"]`

Point-to-point road trip route:
`[backmaps from="Tbilisi" to="Yerevan" via="Dilijan" profile="car" height="500"]`

3D dark-mode diorama map:
`[backmaps lat="41.0082" lng="28.9784" zoom="14" preset="diorama" view3d="1" theme="dark"]`

Saved Backmaps share link:
`[backmaps share="YOUR_SHARE_ID" height="520"]`

Explore interactive examples and full documentation at [Backmaps Embed Sandbox](https://backmaps.app/api/) and [Backmaps Documentation](https://backmaps.app/docs/).

== External Services ==

This plugin connects to the external interactive map service **Backmaps** (`https://backmaps.app/`), operated by Backpack.travel, in order to render embedded vector maps, terrain layers, place markers, and routes inside an `<iframe>` on your posts and pages (and in the Block Editor preview).

* **What data is sent:** Only the public map display parameters you configure in the block or shortcode (such as latitude/longitude, zoom level, optional marker title/description, route start/end place names, visual preset, theme, and language) are sent as URL query parameters to `https://backmaps.app/map/?embed=1...` when a visitor views a page containing a Backmaps embed. Standard browser HTTP request metadata (IP address, User-Agent) is transmitted to load the map tiles.
* **When data is sent:** Whenever a page containing a Backmaps block or `[backmaps]` shortcode is loaded by a visitor or previewed in the WordPress Block Editor. No background requests are made on pages without a Backmaps embed.
* **Service documentation & privacy policy:**
  * Service overview: [https://backmaps.app/docs/](https://backmaps.app/docs/)
  * Privacy Policy: [https://backmaps.app/privacy/](https://backmaps.app/privacy/)

== Installation ==

1. Upload the `backmaps` folder to `/wp-content/plugins/` or install the plugin via **Plugins -> Add New -> Upload Plugin**.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Optional: configure global default style, theme, height, and language under **Settings -> Backmaps**.
4. Add the **Backmaps Map** block in the Block Editor or insert the `[backmaps]` shortcode anywhere on your site.

== Frequently Asked Questions ==

= Do I need a Google Maps or Mapbox API key? =

No. Backmaps embeds work out of the box with zero API keys and zero credit card setup.

= Does this plugin inject external tracking scripts or forced backlinks? =

No. Maps load in a standard lazy-loaded `<iframe>` with no external JavaScript added to your WordPress pages. The optional "Map powered by Backmaps" caption is disabled by default.

= Can I embed multi-day travel routes or GPX tracks? =

Yes. You can either pass `from`, `to`, and `via` locations directly in the block/shortcode, or create and save a multi-day map on [backmaps.app](https://backmaps.app/) and paste its share link into the `share` field.

= Why is scroll-wheel zoom disabled by default? =

Disabling scroll-wheel zoom prevents visitors from accidentally zooming the map when scrolling down a long article. You can enable it globally under **Settings -> Backmaps** or per map with `scroll="1"`.

== Screenshots ==

1. Interactive Backmaps Gutenberg block with live preview and sidebar style controls.
2. Point-to-point route map embedded inside a travel post.
3. Backmaps global defaults and shortcode reference under Settings -> Backmaps.

== Changelog ==

= 1.0.0 =
* Initial release with native Gutenberg block (`backmaps/map`), `[backmaps]` shortcode, 12 visual map styles, 3D buildings & terrain toggles, point-to-point routing, saved share link support, and admin defaults page.

== Upgrade Notice ==

= 1.0.0 =
Initial release of Backmaps – Interactive Maps & Travel Routes.
