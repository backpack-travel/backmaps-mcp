# Backmaps MCP Server (`app.backmaps/backmaps-mcp`)

[![Indexed on TensorBlock MCP Index](https://mcp-index.tensorblock.co/v1/servers/github-backpack-travel-backmaps-mcp-60ca6f0e/badge.svg)](https://www.tensorblock.co/mcp/servers/github-backpack-travel-backmaps-mcp-60ca6f0e)

Official **Model Context Protocol (MCP)** remote server, Antigravity plugin bundle, and Embed SDK documentation for **[Backmaps](https://backmaps.app/)** — free, zero-API-key interactive world travel maps, multi-day route planning, GPX/KML studio, and website embeds built on OpenStreetMap and Protomaps.

Part of the **[Backpack Travel](https://backpack.travel/)** independent travel ecosystem.

- **Official MCP Registry:** `app.backmaps/backmaps-mcp` (`v2.8.1`) — [registry.modelcontextprotocol.io](https://registry.modelcontextprotocol.io/v0.1/servers?search=backmaps)
- **Remote MCP Endpoint (Streamable HTTP):** `https://api.backmaps.app/mcp`
- **No API key / no billing required** — free out of the box
- **Docs in this repo:** [Embed SDK Guide (`docs/embed-sdk.md`)](./docs/embed-sdk.md) · [Maps, URL Protocol & API (`docs/maps-and-api.md`)](./docs/maps-and-api.md)
- **Live Playground & Docs:** [backmaps.app/api](https://backmaps.app/api/) · [backmaps.app/docs](https://backmaps.app/docs/)
- **Machine-Readable Specs:** [`llms.txt`](https://backmaps.app/llms.txt) · [`llms-full.txt`](https://backmaps.app/llms-full.txt) · [`openapi.json`](https://backmaps.app/openapi.json)

---

## Available MCP Tools (`4`)

| Tool | Description |
|---|---|
| `create_travel_map` | Create a zero-API-key interactive travel map with exact pins or auto-geocoded OpenStreetMap place names (`places[]` prevents coordinate hallucinations), 12 artistic map styles, mountain terrain, auto-tour flyover, shareable short link, embed `<iframe>`, and mobile deep link. |
| `create_route_map` | Generate an interactive multi-stop route URL and embed `<iframe>` for `car`, `scooter`, `bike`, or `foot` profiles. |
| `create_embed_widget` | Generate ready-to-paste HTML/JS embed code (`<backmaps-map>` Web Component or `BackmapsEmbed.create()`) for static HTML, React/Next.js, Vue/Nuxt, Svelte, WordPress, or Tilda. |
| `open_voice_command` | Generate a hands-free voice map command link for Backmaps Web (`/map?voice=...`) and Android/iOS (`backmaps://`). |

---

## Quick Connect (Streamable HTTP)

### Claude Code
```bash
claude mcp add --transport http backmaps https://api.backmaps.app/mcp
```

### Cursor / Windsurf / VS Code (`mcp.json`)
```json
{
  "mcpServers": {
    "backmaps": {
      "url": "https://api.backmaps.app/mcp"
    }
  }
}
```

### Claude Desktop (via `mcp-remote`)
```json
{
  "mcpServers": {
    "backmaps": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://api.backmaps.app/mcp"]
    }
  }
}
```

### Quick JSON-RPC Test (`curl`)
```bash
curl -X POST https://api.backmaps.app/mcp \
  -H "Content-Type: application/json" \
  -H "Accept: application/json, text/event-stream" \
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/list","params":{}}'
```

---

## Documentation

- **[Embed SDK v2.8.1 Guide (`docs/embed-sdk.md`)](./docs/embed-sdk.md)** — `<iframe>`, `<backmaps-map>` Web Component, `BackmapsEmbed.create()` JS API, rich popups/balloons, clustering, shapes, routes, GPX, and `postMessage` events.
- **[Maps, Routing & API Reference (`docs/maps-and-api.md`)](./docs/maps-and-api.md)** — 12 map presets, 14 languages, URL protocol (`?p=`, `?q=`, `?from=&via=&to=`, `?s=`), native MapLibre `style.json`, oEmbed, and OpenAPI.

---

## Map Styles & Highlights

- **12 visual presets:** `classic`, `medieval`, `starship`, `atlas70`, `comic`, `diorama`, `blueprint`, `pirate`, `eco`, `retro`, `mono`, `ribbon` (plus `light`/`dark` themes)
- **Mountain Relief & Terrain:** interactive elevation & hillshade visualization
- **14 languages:** `en`, `ru`, `zh`, `es`, `fr`, `pt`, `de`, `ar`, `ja`, `ko`, `it`, `tr`, `hi`, `fa`
- **Zero-JS Embed Example:**
```html
<script src="https://backmaps.app/embed.js" defer></script>
<backmaps-map
  lat="13.7465" lng="100.4930" zoom="14"
  preset="classic" theme="dark"
  title="Bangkok Old Town" height="420px"
></backmaps-map>
```

---

## WordPress Plugin (`Backmaps – Interactive Maps & Travel Routes`)

Native zero-API-key WordPress plugin with a **Gutenberg block** (`backmaps/map`), **`[backmaps]` shortcode**, 12 visual map styles (`classic` default), 3D buildings & terrain toggles, point-to-point routing (`car` / `foot` / `bike` / `scooter`), saved Backmaps share links, and a `Settings → Backmaps` admin defaults page.

- **Plugin source:** [`wordpress-plugin/backmaps/`](./wordpress-plugin/backmaps/) (GPLv2 or later, tested on WordPress 7.2 / PHP 8.4)
- **Example shortcode:**
```text
[backmaps from="Tbilisi" to="Yerevan" via="Dilijan" profile="car" height="500"]
```

---

## Links

- **Backmaps App:** [https://backmaps.app](https://backmaps.app/)
- **Developer API & SDK:** [https://backmaps.app/api/](https://backmaps.app/api/)
- **Backpack Travel (Guides, Routes, Borders & Visas):** [https://backpack.travel](https://backpack.travel/)

## License

MIT — see [LICENSE](./LICENSE).
