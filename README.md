# Backmaps MCP Server (`app.backmaps/backmaps-mcp`)

Official **Model Context Protocol (MCP)** remote server and embed guide for **[Backmaps](https://backmaps.app/)** — free, zero-API-key 3D travel maps, multi-day route planning, GPX/KML studio, and interactive website embeds built on OpenStreetMap and Protomaps.

Part of the **[Backpack Travel](https://backpack.travel/)** independent travel ecosystem.

- **Official MCP Registry:** `app.backmaps/backmaps-mcp` (`v2.8.0`) — [registry.modelcontextprotocol.io](https://registry.modelcontextprotocol.io/v0.1/servers?search=backmaps)
- **Remote MCP Endpoint (Streamable HTTP):** `https://api.backmaps.app/mcp`
- **No API key / no billing required** — free out of the box
- **Docs & Interactive Builder:** [backmaps.app/api](https://backmaps.app/api/) · [backmaps.app/docs](https://backmaps.app/docs/)
- **Machine-Readable Specs:** [`llms.txt`](https://backmaps.app/llms.txt) · [`llms-full.txt`](https://backmaps.app/llms-full.txt) · [`openapi.json`](https://backmaps.app/openapi.json)

---

## Available MCP Tools (`4`)

| Tool | Description |
|---|---|
| `create_travel_map` | Create a zero-API-key interactive 3D travel map with exact pins or auto-geocoded OpenStreetMap place names (`places[]` prevents coordinate hallucinations), 12 artistic map styles, 3D mountain terrain, auto-tour flyover, shareable short link, embed `&lt;iframe>`, and mobile deep link. |
| `create_route_map` | Generate an interactive 3D multi-stop route URL and embed `&lt;iframe>` for `car`, `scooter`, `bike`, or `foot` profiles. |
| `create_embed_widget` | Generate ready-to-paste HTML/JS embed code (`&lt;backmaps-map>` Web Component or `BackmapsEmbed.create()`) for static HTML, React/Next.js, Vue/Nuxt, Svelte, WordPress, or Tilda. |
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

## Map Styles & Highlights

- **12 visual presets:** `classic`, `medieval`, `starship`, `atlas70`, `comic`, `diorama`, `blueprint`, `pirate`, `eco`, `retro`, `mono`, `ribbon` (plus `light`/`dark` themes)
- **3D Mountain Relief:** interactive WebGL 3D terrain (`view3d=1&relief3d=1`)
- **14 languages:** `en`, `ru`, `zh`, `es`, `fr`, `pt`, `de`, `ar`, `ja`, `ko`, `it`, `tr`, `hi`, `fa`
- **Zero-JS Embed Example:**
```html
&lt;script src="https://backmaps.app/embed.js" defer>&lt;/script>
&lt;backmaps-map
  lat="13.7465" lng="100.4930" zoom="14"
  preset="classic" theme="dark" view3d="1"
  title="Bangkok Old Town" height="420px"
>&lt;/backmaps-map>
```

---

## Links

- **Backmaps App:** [https://backmaps.app](https://backmaps.app/)
- **Developer API & SDK:** [https://backmaps.app/api/](https://backmaps.app/api/)
- **Backpack Travel (Guides, Routes, Borders & Visas):** [https://backpack.travel](https://backpack.travel/)

## License

MIT — see [LICENSE](./LICENSE).
