# Nova Block

A production-ready Gutenberg block with dual ACF / native fallback. Pixel-perfect, fully editable by marketing without touching code.

## Requirements

- WordPress 6.0+
- PHP 8.0+
- ACF or ACF Pro (optional — native Gutenberg fallback included)
- Node.js 18+

## Installation

1. Copy the `nova-block` folder into `wp-content/plugins/`.
2. Activate the plugin from WP Admin > Plugins.
3. In the Gutenberg editor, search for "Nova Block" and insert it.

## Development

```bash
npm install
npm run build
npm run start
```

## How it works

On activation, the plugin detects whether ACF is available:

- **With ACF:** Registers the block via `acf_register_block_type` and field groups via PHP. Marketing edits content through ACF panels in the Gutenberg sidebar.
- **Without ACF:** Registers the block via the native Block API using `block.json` attributes. Marketing edits content through InspectorControls panels in the Gutenberg sidebar.

In both cases the frontend render is identical — one shared `block/render.php` template.

## Editable sections

- **Service Groups** — title, icon, description, nested services, CTA buttons
- **Sectors** — section title, sector list, CTA button
- **Insights** — section title, subtitle, insight cards (image, tag, title, URL), CTA button
- **Quote** — heading, body, author, image, CTA button

## File structure

```
nova-block/
├── nova-block.php
├── includes/
│   ├── class-plugin.php
│   ├── class-assets.php
│   ├── class-block-acf.php
│   └── class-block-native.php
├── block/
│   ├── block.json
│   ├── editor.js
│   ├── editor.css
│   └── render.php
├── assets/
│   ├── frontend.css
│   └── frontend.js
├── build/
│   ├── editor.js
│   └── editor.asset.php
└── README.md
```