# Backmaps Maps, URL Protocol, Routing & API Reference

Complete reference for **[Backmaps](https://backmaps.app/)** map styles, shareable URL protocols, routing profiles, native MapLibre styles, oEmbed, OpenAPI, and MCP integration.

---

## 1. Visual Presets & Languages

- **12 Map Presets (`preset=`):** `classic`, `medieval`, `starship`, `atlas70`, `comic`, `diorama`, `blueprint`, `pirate`, `eco`, `retro`, `mono`, `ribbon`
- **Color Modes (`theme=`):** `light`, `dark`
- **Base Layers (`layer=`):** `vector`, `terrain` (elevation contours & hillshade)
- **14 Supported Languages (`lang=`):** `en`, `ru`, `zh`, `es`, `fr`, `pt`, `de`, `ar`, `ja`, `ko`, `it`, `tr`, `hi`, `fa`

---

## 2. Shareable Map & Route URL Protocol

### Anti-Hallucination Place Names (`?q=`)
Pass human-readable place names (`Place,City|dayTag`) separated by `;` — Backmaps auto-geocodes them on OpenStreetMap and builds routes automatically:
```text
https://backmaps.app/map/?title=Chiang+Mai+Loop&route=scooter&q=Wat+Phra+Singh,Chiang+Mai|day1;Doi+Suthep,Chiang+Mai|day1
```

### Coordinate Pins (`?p=`)
Format: `lat,lng,Title,dayOrHexColor` separated by `;`:
```text
https://backmaps.app/map/?title=Bangkok+Walk&theme=dark&p=13.7465,100.4930,Wat+Pho,day1;13.7539,100.5066,Wat+Saket,day1
```

### Multi-Stop Routing (`?from=&via=&to=&profile=`)
Supported routing profiles: `car`, `scooter`, `bike`, `foot`:
```text
https://backmaps.app/map/?from=13.7465,100.4930&via=13.7589,100.4974&to=13.7539,100.5066&profile=scooter
```

### Saved Short Links (`?s=`)
Maps saved via the interactive builder (`/builder`) or MCP tools get a compact short ID (`?s=<id>`) stored in edge storage (TTL `1..90` days, default `30`). Re-opening `/builder?s=<id>` loads the map for editing and saves under a new immutable ID so existing embeds remain intact.

---

## 3. Full URL Parameter Table

| Parameter | Values | Default | Purpose |
|---|---|---|---|
| `embed` | `1` \| `0` | `0` | Compact embed UI without sidebar. |
| `lat`, `lng`, `z` | numbers | `13.7563, 100.5018, 12.2` | Initial map center and zoom (`0..20`). |
| `theme` | `light` \| `dark` | system | UI and basemap color mode. |
| `preset` | 12 presets | `classic` | Artistic map theme. |
| `layer` | `vector` \| `terrain` | `vector` | Vector map or terrain/hillshade layer. |
| `lang` | 14 ISO codes | `ru` | Interface and map label language. |
| `s` | short ID | — | Load a saved map snapshot. |
| `p` / `q` | `;`-separated list | — | Coordinate pins (`p`) or auto-geocoded place names (`q`). |
| `markers` | URL-encoded JSON / Base64URL | — | Array of rich `EmbedMarker` objects. |
| `from`, `via`, `to`, `profile` | coords + profile | — | Automatic multi-stop route (`car`, `scooter`, `bike`, `foot`). |
| `buttons` | comma list or `none` | all | Whitelist overlay controls (`qr,route,zoom,layers,theme,fullscreen,open`). |
| `scroll` | `0` \| `1` | cooperative | `0` disables wheel zoom; `1` enables free wheel zoom; omitted uses scroll-trap protection. |
| `hide` | comma list | — | Hide layers/UI (`buildings,labels,roads,poi,parks,water,markers,shapes,controls,layers,search,weather`). |
| `cluster`, `clusterRadius` | `1`\|`0`, `20..140` | auto at `>=20` pins | Marker clustering. |
| `headless`, `draggable`, `tour`, `fit` | `1` \| `0` | `0` | Headless mode, draggable pins, auto-tour flyover, auto `fitBounds`. |

---

## 4. Public Endpoints & Developer Integrations

| Integration | Endpoint | Notes |
|---|---|---|
| **Remote MCP Server** | `https://api.backmaps.app/mcp` | Streamable HTTP, JSON-RPC 2.0, zero API key (`4` tools). |
| **Native MapLibre Styles** | `https://api.backmaps.app/styles/light.json`<br>`https://api.backmaps.app/styles/dark.json` | Free `10,000` tile/style requests per day per domain (OpenStreetMap/Protomaps). |
| **oEmbed 1.0** | `https://api.backmaps.app/oembed?url=...` | Auto-embed discovery for blogs, CMS, and editors. |
| **OpenAPI 3.1 Spec** | `https://backmaps.app/openapi.json` | Ready for ChatGPT Actions and custom REST clients. |
| **LLM Docs** | `https://backmaps.app/llms.txt`<br>`https://backmaps.app/llms-full.txt` | Concise and full machine-readable references. |
| **Embed SDK** | `https://backmaps.app/embed.js` | Zero-dependency `<backmaps-map>` & `BackmapsEmbed` v2.8.1. |

---

## 5. Travel Ecosystem

- **Backmaps Web App & Route Planner:** [https://backmaps.app/map/](https://backmaps.app/map/) (GPX/KML/KMZ/GeoJSON import, avoid zones, live weather, A4/PDF print)
- **Backpack Travel (Destination Guides, Borders, Visas & eSIM):** [https://backpack.travel/](https://backpack.travel/)
