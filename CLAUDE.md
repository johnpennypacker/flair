# CLAUDE.md

Guidance for Claude Code (and humans) working in this repository.

## What this is

**Flair** is a WordPress plugin ("Fanciful add-ons. Take two.") that ships a
collection of custom Gutenberg blocks plus several block *variations* and
*enhancements* that decorate WordPress core blocks. Author: John Pennypacker.
Current version: `2.5.0`. Requires WP 6.7+, PHP 7.4+.

## Build & tooling

This is a `@wordpress/scripts` project. Source lives in `src/`, compiled output
in `build/`. **`build/` is committed** because it is what the plugin actually
loads at runtime (`flair.php` includes from `build/`).

```bash
npm install
npm run start    # watch/dev build (--blocks-manifest --webpack-copy-php)
npm run build    # production build — this is what's committed
npm run lint:js  # eslint via wp-scripts
npm run lint:css # stylelint via wp-scripts
npm run format   # prettier via wp-scripts
```

After editing anything under `src/`, you **must** run a build so the matching
file in `build/` is regenerated — editing `build/` directly will be overwritten.

The committed `build/` is a **production** build (minified, no `.map` files):
finish with `npm run build` before committing. `npm run start` writes a
development build into the same folder, which CI would reject.

## Deploy

Pushing `main` runs `.github/workflows/deploy.yml`: CI runs `npm ci` and
`npm run build` and fails if the committed `build/` differs (so always
commit a fresh build), then SSHes to Kinsta, resets
`/www/cosidigital_794/private/deploy/flair` to `origin/main`, and rsyncs it into
`wp-content/plugins/flair`, excluding everything in `.distignore`. Anything the
live plugin needs (`flair.php`, `build/`, `template-parts/`) must not be listed
there.

## Architecture

`flair.php` is the entry point. It:
- defines `FLAIR_PATH` / `FLAIR_URL`,
- `include`s the standalone modules under `build/{entrance,fadie,fixie,iconic,kinetic,zoomer}`,
- registers all blocks from `build/blocks-manifest.php` (WP 6.7/6.8 metadata-collection API),
- enqueues the shared `flair-core` script + stylesheet,
- adds a "Flair" block category,
- adds extra `core/columns` / `core/image` / `core/cover` behaviors.

### Two kinds of feature
1. **Custom blocks** — `src/blocks/<name>/` with `block.json`, `edit.js`,
   `render.php` (dynamic, server-rendered), styles. Examples: `card`, `carousel`,
   `carousel-slide`, `composition`, `tabs`, `tab`, `metric`, `milestone`, `boxout`, `eyebrow`,
   `layer`, `modal`, `multibutton`, `multibutton-button`, `overlay`, `sidler`,
   `stack` (superseded by `composition`; hidden from the inserter).
2. **Variations / enhancements of core blocks** — `src/{fadie,fixie,iconic,kinetic,zoomer}/`.
   These attach to core blocks via `render_block_core/*` filters or
   `get_block_type_variations` and are toggled by a CSS class (e.g. `ok-zoomer`,
   `flair-fadie`).

### Theming / template override system
Block `render.php` files are intentionally thin — they delegate to
`flair_use_template( $template_name, $attributes, $block, $content )` in
`flair.php`, which lets a **theme override** the markup by providing
`flair/<name>.php` (or `template-parts/flair/<name>.php`). The plugin's own
fallback markup lives in top-level `template-parts/<name>.php`. Inside those
templates, variables arrive as `$args['attributes']`, `$args['content']`,
`$args['block']`.

When adding a new server-rendered block, follow the existing pattern: a thin
`render.php` calling `flair_use_template`, plus a `template-parts/<name>.php`.

**`THEMING.md` is the contract with themes** — the custom properties a theme is
expected to define, which of Flair's structure is load-bearing (the `::before`
layers, the stretched link, and the z-index layering that keeps card text
selectable), and when a template override beats fighting the cascade. Read it
before changing a block's markup or its z-index/positioning, because several of
those are holding up behaviour rather than appearance. `THEMING-FRICTION.md`
records the findings it came from.

## Conventions

- **Escaping**: URLs → `esc_url`, attributes → `esc_attr`, plain text →
  `esc_html`. A short field typed into a RichText (a title, a metric's number)
  → `flair_inline_text()`, which keeps the bold, italic and so on that the
  field's `allowedFormats` offers and strips the rest. Links that offer "Open in
  new tab" print `flair_link_target()`.
  **Inner block content is echoed as it is**: `echo $args['content']`, in every
  template. `wp_kses_post()` strips `<iframe>`, `<form>`, `<input>` and
  `<select>`, so it removes every video embed and every form.
  (Measured: it reduces a YouTube iframe plus a subscribe form to the single
  character `a`.) The content is inner-block HTML WordPress has already rendered,
  and post content was kses-filtered *on save* for any user without
  `unfiltered_html`, so re-filtering at render time adds no protection. Core's own
  dynamic blocks echo `$content` directly for the same reason. Blocks nest, so one
  template that filters its content strips the embeds from everything inside it.
- **Dynamic HTML tag names** (headings, wrapper elements) are validated against
  an allow-list before being echoed — preserve that (`in_array($x, ['h1'..'h6'], true)`).
- Wrapper attributes come from `get_block_wrapper_attributes([...])`.
- Text domain is `flair`.

## Gotchas

- **Entrance animations** are opt-in by `data-flair-animate`. `src/entrance/entrance.php`
  writes it from a block's `flairAnimation` attribute, and `flair.js` fills in the
  site defaults (`flair_animation_defaults`). The other `IntersectionObserver` in
  `flair.js`, which sets `data-intersection` / `data-is-intersecting` /
  `--intersection-ratio`, is a separate thing. It watches only `.flair-io` elements, which
  are its readers: fixie, metric and sidler. Opt an element in with `.flair-io` instead of
  widening its selector, and don't hang animation off it again. Fixie's class comes from
  its variation, and from `flair_fixie_add_io()` for older fixies (slated for removal,
  see `todo.txt`). THEMING.md §5 is the theme-facing contract.

- **Modal triggers are just fragment links.** A `flair/modal` is opened by any
  `<a href="#its-id">` — there is no trigger attribute, marker class, or
  registration to grep for, so nothing links a button to a modal except the URL.
  `src/blocks/modal/trigger.js` only writes that href for the author — via an
  `editor.BlockEdit` filter adding a picker to `core/button`, and by wrapping the
  `__experimentalFetchLinkSuggestions` editor setting so modals are offered in
  every link popover. Both are convenience; the feature works identically without
  them. That setting is experimental and core exposes no filter for it, so the
  wrapper is written to no-op if it ever disappears — check there first if link
  suggestions stop showing modals after a WordPress upgrade.
  A consequence worth knowing: `core/button`, inline links, and flair's own
  link-bearing blocks (overlay, card, metric, multibutton-button) are all
  triggers for free, including for a modal that lives in a template part.
- The modal block renders in the flow of the document, hidden, and `view.js`
  moves it into a `<dialog>` on load. Both states are styled in the one
  `style.scss` — `.flair-modal:target` is the no-JS fallback, and everything
  under `.flair-modal-dialog` is the enhanced state. `flair_modal_id()` and
  `sanitizeModalId()` in `edit.js` must agree, or editor-written triggers won't
  match rendered IDs.

- **A composition's movement is one formula.** Scroll drift and follow-the-mouse
  both only set `--flair-shift-x/-y` (-1 to 1) on `.flair-composition`; each
  layer multiplies that by its depth. Drift animates the registered
  `--flair-shift-y` rather than the layers, so it can't collide with a layer's
  own entrance animation. "Slide into place" *is* an entrance animation
  (`data-flair-animate="settle"`, written by `template-parts/layer.php`).
  `flair_layer_placement()` in `flair.php` and `placement.js` in the layer block
  must agree. Layers are shared with the old `stack` block, which ignores all of
  their settings, so scope layer styles under `.flair-composition`.

- **Cards and overlays can use the current post** (`source: "post"`), for
  Query Loops. Both read `postId` from block context. On the front end
  `flair_post_source_attributes()` in `flair.php` fills the attributes before
  `flair_use_template()` runs, so templates and theme overrides don't change.
  In the editor `src/shared/post-source.js` does the same for the preview.
  The two must agree on which fields come from the post (title, link, image)
  and that typed values fill the gaps (a block's own image is the fallback for
  a post without a featured image). Anything else about the post is for inner
  blocks like Post Excerpt, which get the same context -- keep it that way
  rather than adding per-field options.
- **The card's body is inner blocks** since 2.3.0. Its `excerpt`, `attribution`
  and `button` attributes remain only for older cards: `template-parts/card.php`
  renders them when there's no inner content, and the deprecation in
  `src/blocks/card/index.js` (`isEligible`, since those cards are still valid)
  moves them into class-named paragraphs when the card is opened. `TEMPLATE` in
  `edit.js` starts new cards with the same paragraphs, and `render.php` drops
  the empty ones. The `.excerpt`/`.attribution`/`.button` classes are what
  style them, so they must keep matching.
- `enqueue_block_assets` fires on **both** front end and editor; some modules
  (iconic, kinetic) hook it as their "editor" callback, so their inline CSS can
  be added on the front end as well. Be deliberate about which hook you use.
- Several templates read block attributes without `isset`/`??` guards and rely
  on `block.json` defaults being present. Prefer null-coalescing when adding new
  attribute reads.
- The user guide's source is in `guide/`. When a block's settings, markup or
  behavior change, update its file in `guide/pages/` and run the import, which
  warns about anything that no longer matches. Keep it theme-neutral (see
  `guide/README.md`).
- Flair is GitHub-only (never submitted to WordPress.org), so it has a
  `README.md` and no `readme.txt`. On a version change, keep the `flair.php`
  header, `package.json` (and `package-lock.json`'s root version), every
  `src/**/block.json` `version`, and the version in `README.md` in sync, and add
  a `CHANGELOG.md` entry.
