# Backmaps Embed SDK v2.8.1 — Website Map Integration Guide

Embed interactive world maps from **[Backmaps](https://backmaps.app/)** on any website (HTML, React/Next.js, Vue/Nuxt, Svelte, WordPress, Tilda, Webflow) with **zero API keys and zero billing**.

- **Interactive API Sandbox:** [https://backmaps.app/api/](https://backmaps.app/api/)
- **Full Documentation:** [https://backmaps.app/docs/](https://backmaps.app/docs/)
- **SDK Script (zero dependencies):** `https://backmaps.app/embed.js`

---

## 1. Four Ways to Embed

### Option 1 — Plain `<iframe>` (Zero JavaScript)
```html
<iframe
  src="https://backmaps.app/map/?embed=1&lat=13.75335&lng=100.50748&z=15&title=Wat+Saket&desc=Golden+Mount+Temple&open=1"
  width="100%"
  height="460"
  style="border: 0; border-radius: 16px;"
  loading="lazy"
  allow="fullscreen; geolocation; clipboard-write"
  title="Backmaps"
></iframe>
```

### Option 2 — Reactive Web Component `<backmaps-map>`
Works natively in static HTML, React, Vue/Nuxt, Svelte, WordPress, and Tilda. Updating attributes (`theme`, `lang`, `preset`, `layer`, `lat`, `lng`, `zoom`) updates the live map without reloading the iframe.

```html
<script src="https://backmaps.app/embed.js" defer></script>
<backmaps-map
  id="demo-map"
  lat="13.75335"
  lng="100.50748"
  zoom="15"
  theme="dark"
  lang="en"
  preset="classic"
  scroll="0"
  buttons="qr,route,zoom,fullscreen"
  height="420px"
  title="Wat Saket (Golden Mount)"
></backmaps-map>
```
> **Vue 3 / Nuxt note:** configure `isCustomElement: tag => tag === 'backmaps-map'` in `vite.vue.template.compilerOptions` and load `embed.js` via `useHead` / `index.html` / `onMounted` (never inside `<template>`).

### Option 3 — JavaScript SDK (`BackmapsEmbed.create`)
```html
<div id="travel-map" style="width: 100%; height: 480px; border-radius: 16px; overflow: hidden;"></div>
<script src="https://backmaps.app/embed.js"></script>
<script>
  const map = BackmapsEmbed.create('#travel-map', {
    center: [100.5018, 13.7563], // [lng, lat]
    zoom: 13.5,
    theme: 'light',              // 'light' | 'dark'
    preset: 'classic',           // one of 12 map styles
    layer: 'vector',             // 'vector' | 'terrain'
    lang: 'en',                  // 14 supported languages
    markers: [
      {
        id: 'wat-saket',
        lat: 13.75335,
        lng: 100.50748,
        title: 'Wat Saket (Golden Mount)',
        badge: 'Temple',
        subtitle: 'Old Bangkok · 318 steps',
        desc: 'Panoramic sunset view over historic Bangkok.',
        url: 'https://backmaps.app/map/?lat=13.75335&lng=100.50748&z=16',
        ctaLabel: 'Open map',
        color: '#0095D9',
        items: [
          { label: 'Hours', value: '07:00-19:00' },
          { label: 'Entry', value: '100 THB' }
        ],
        open: true
      }
    ]
  });
</script>
```

### Option 4 — Declarative HTML (`data-backmaps-embed`)
```html
<script src="https://backmaps.app/embed.js" defer></script>
<div
  data-backmaps-embed
  data-lat="13.75335"
  data-lng="100.50748"
  data-zoom="15"
  data-title="Wat Saket"
  data-badge="Temple"
  data-desc="Historic temple overlooking Old Bangkok."
  data-open="true"
  style="width: 100%; height: 420px; border-radius: 16px; overflow: hidden;"
></div>
```

---

## 2. Marker & Popup Schema (`EmbedMarker`)

| Field | Type | Required | Description |
|---|---|---|---|
| `id` | `string` | recommended | Unique marker ID (used by `openBalloon(id)`, `updateMarker`, and events). |
| `lat`, `lng` | `number` | **yes** | Latitude and longitude (`lon` alias also supported). |
| `title` | `string` | recommended | Popup title with built-in copy button. |
| `badge` | `string` | no | Short category badge (e.g. `Temple`, `Beach`, `Border`). |
| `subtitle` | `string` | no | Secondary line / address. |
| `price` | `string` | no | Floating price/label pill on the map (e.g. `$89`, `Free`). |
| `priceTextColor` | `string` | no | Optional text color inside the price pill (auto-contrast by default). |
| `icon` | `string` | no | Pin icon: `1..5`, `star`, `beach`, `coffee`, `food`, `hotel`, `mountain`, `camera`, `car`, `tent`, `heart`, `flag`. |
| `desc` | `string` | no | Multi-line description (`\n` supported). |
| `photo` | `string` | no | `https://` cover photo URL inside the popup. |
| `author`, `authorUrl` | `string` | no | Photo credit overlay (`© Author`) and optional link. |
| `items` | `Array<{ label, value }>` | no | Key-value rows (hours, entry fee, transport, etc.). |
| `blocks` | `SduiBlock[]` | no | Optional XSS-safe structured blocks inside the popup. |
| `url`, `ctaLabel` | `string` | no | Action link at the bottom of the popup (`rel="noopener noreferrer"`). |
| `color` | `string` | no | Marker HEX color (default `#0095D9`). |
| `showCoords` | `boolean` | no | Show coordinates row with copy button (default `true`). |
| `open` | `boolean` | no | Automatically open popup on load. |

> **Coordinate order rule:** MapLibre camera/GeoJSON arrays (`center`, `shapes[].coordinates`, `fitBounds`) use `[lng, lat]`. Marker objects, `flyTo(lat, lng)`, `drawRoute([lat, lng], [lat, lng])`, and URL parameters use `(lat, lng)`.

---

## 3. Programmatic Controller API (`embed.js`)

```js
// Replace markers with clustering and auto-fit
map.setMarkers(placesArray, { cluster: true, clusterRadius: 52, fitBounds: true });

// Add, patch, or remove individual markers without reloading the map
map.addMarker({ id: 'meetup', lat: 13.745, lng: 100.534, title: 'Meetup Point', price: 'Free', open: true });
map.updateMarker('meetup', { price: '$15' });
map.removeMarker('meetup');

// Control popups
map.openBalloon('wat-saket', { pan: true });
map.closeBalloon();

// Shapes (line, polygon, circle), routes, GPX, and autocomplete suggestions
map.setShapes([{
  id: 'zone-1',
  type: 'polygon',
  color: '#10B981',
  fillOpacity: 0.2,
  coordinates: [[100.49, 13.76], [100.52, 13.76], [100.52, 13.74], [100.49, 13.74]]
}]);
await map.drawRoute([13.7589, 100.4974], [13.75335, 100.50748], { profile: 'scooter' });
map.setGpx(gpxXmlString, { color: '#0095D9', showElevation: true, fitBounds: true });
const hits = await BackmapsEmbed.suggest('Chiang Mai', { limit: 6, lang: 'en' });

// Live visual switching
map.setPreset('diorama');
map.setTheme('dark');
map.setLayer('terrain'); // 'vector' | 'terrain'
```

---

## 4. Direct `postMessage` API (Framework-Native)

All events emitted by the iframe include `source: 'backmap-embed'`:

| Event (`embed.js` / `postMessage`) | Payload |
|---|---|
| `ready` / `backmap:ready` | `{ version }` |
| `markerClick` / `backmap:markerClick` | `{ id, lat, lng, title, marker, x?, y? }` |
| `markerDragEnd` / `backmap:markerDragEnd` | `{ id, lat, lng }` |
| `balloonOpen` / `backmap:balloonOpen` | `{ id, lat, lng }` |
| `balloonClose` / `backmap:balloonClose` | `{ id }` |
| `mapClick` / `backmap:mapClick` | `{ lat, lng }` |
| `moveEnd` / `backmap:moveEnd` | `{ lat, lng, zoom, bounds? }` |

Commands sent from host page to `https://backmaps.app` iframe:
- `backmap:setMarkers`, `backmap:addMarker`, `backmap:updateMarker`, `backmap:removeMarker`, `backmap:clearMarkers`
- `backmap:setShapes`, `backmap:upsertShape`, `backmap:clearShapes`, `backmap:setHeatmap`, `backmap:clearHeatmap`
- `backmap:openBalloon`, `backmap:closeBalloon`, `backmap:flyTo`, `backmap:fitBounds`, `backmap:zoomIn`, `backmap:zoomOut`
- `backmap:setView`, `backmap:setCustomColors`, `backmap:applyThemeKit`, `backmap:setVisibility`, `backmap:takeSnapshot`

---

## 5. Security & Best Practices

- **XSS-safe popups:** all popup fields and SDUI blocks are rendered via DOM text nodes — raw HTML from URLs or `postMessage` is never executed.
- **URL validation:** `photo`, `authorUrl`, and `url` accept only valid `https://` / `http://` URLs.
- **Iframe permissions:** include `allow="fullscreen; geolocation; clipboard-write"` for copy buttons, geolocation, and fullscreen mode.
- **Attribution:** keep OpenStreetMap / Protomaps and Backmaps attribution visible per [backmaps.app/privacy](https://backmaps.app/privacy/).
