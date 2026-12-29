# Latest Posts Block — Code Sample

A small dynamic Gutenberg block that shows the latest WordPress posts.

## Why this sample

Most of my production work (WordPress VIP, WooCommerce, custom themes and
Gutenberg blocks) lives in private client repositories, so this sample
demonstrates the same approach in public:

- **PHP** (`guru-latest-posts-block.php`) — registers the block and renders
  it server-side with a `render_callback`, so the front end always shows
  fresh posts. It sanitises attributes, escapes all output, uses a lean
  query (`no_found_rows`, no meta/term cache priming) and caches the result
  in a five-minute transient because this kind of block usually sits on a
  busy homepage.
- **JavaScript/React** (`src/edit.js`) — the editor experience. Sidebar
  controls (`RangeControl`, `ToggleControl`) collect settings, and
  `ServerSideRender` previews the exact PHP output in the editor, so there
  is one source of truth for the markup instead of duplicated JS/PHP
  templates.

## Build

```bash
npm install @wordpress/scripts
npx wp-scripts build src/index.js --output-path=build
```

Then activate the plugin and add the "Latest Posts (Sample)" block.


## Author

**Gururaj (Guru) Bilagi** — Senior WordPress & Frontend Engineer | WordPress VIP, Gutenberg (React), WooCommerce, ACF Pro | PHP, REST/GraphQL, Technical SEO/AEO, AI Web Solutions.

- GitHub: https://github.com/gurubilagim
- LinkedIn: https://www.linkedin.com/in/guru-bilagi
- Contact: guru.bilagi.m@gmail.com

Topics: `wordpress` · `gutenberg` · `react` · `php`
