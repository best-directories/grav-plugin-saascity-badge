# SaaSCity Badge Plugin for Grav CMS

The **SaaSCity Badge** plugin for [Grav CMS](https://getgrav.org) embeds a static **Featured on [SaaSCity](https://saascity.io)** or **Launched on SaaSCity** SVG badge via Twig function, partial template, or inline Markdown token, with zero JavaScript and fixed dimensions (`150x54`).

- **Website:** [https://saascity.io](https://saascity.io)
- **Developer & MCP Docs:** [https://saascity.io/mcp](https://saascity.io/mcp)
- **Free Directory List:** [https://saascity.io/free-dofollow-directories](https://saascity.io/free-dofollow-directories)

## Installation

Install via GPM once indexed:

```bash
bin/gpm install saascity-badge
```

Or copy this repository into `user/plugins/saascity-badge`.

## Usage

### 1. Twig Function

```twig
{{ saascity_badge('your-product-slug', 'dark', 'featured') }}
```

### 2. Twig Partial

```twig
{% include 'partials/saascity-badge.html.twig' with { slug: 'your-product-slug', theme: 'light', variant: 'launched' } %}
```

### 3. Markdown Token

```markdown
[saascity-badge slug="your-product-slug" theme="dark" variant="featured"]
```

Attributes `slug`, `theme` (`dark` | `light`), and `variant` (`featured` | `launched`) are all optional and fall back to `user/config/plugins/saascity-badge.yaml`.

## License

MIT — see [LICENSE](LICENSE).
