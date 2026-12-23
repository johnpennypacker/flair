# The Flair guide

The source for the guide to Flair's blocks and effects. It imports into any
WordPress site as ordinary pages, using core and Flair blocks only, so it works
with any theme.

```bash
wp eval-file wp-content/plugins/flair/guide/import.php
```

The pages go under `/flair-guide/`. Run the command again after changing the
source or updating Flair. It overwrites edits made to those pages in WordPress,
so make changes here. It leaves every other page alone.

This folder is left out of deployments (see `.distignore`), so run the import
from a full checkout of the plugin.

## Changing a page

Each file in `pages/` is one page, and the file's name is its address. The parts
are the same on every page, and `page()` in `lib.php` sets their order. In text,
use `` `code` ``, `**bold**` and `[[card]]` or `[[card|other text]]` to link to
another page. `group` decides where the page goes on the front page (see
`index.php`).

**Keep it neutral.** The guide describes Flair, not a theme:

- Don't use a theme's color names, styles or artwork in an example.
- If a theme can change something, say so under `theme`.
- If an example looks wrong in a default WordPress theme, fix Flair. Don't add
  styles to the guide to hide it.

## What the import checks

It warns when the source no longer matches the plugin:

- a block has a setting the guide doesn't describe, or the other way around
- the theme author notes name a class or custom property Flair doesn't use
- a link goes to a page that doesn't exist

Defaults and the list of standard WordPress settings come from each block's
`block.json`, so they can't go out of date. Descriptions still can.

## Images

The photos in `images/` are in the public domain (CC0). They come from
Twenty Twenty-Five, which credits them in its `readme.txt`.

| File | Source |
|---|---|
| `meadow.webp` | [Flower meadow in Llano, Texas](https://www.rawpixel.com/image/8800058) |
| `lilies.webp` | [Botany flowers](https://www.rawpixel.com/image/8812207) |
| `buttercup.webp` | [Northern buttercups](https://www.rawpixel.com/image/8802603) |
| `hibiscus.webp` | [Hibiscus flower](https://www.rawpixel.com/image/8799471) |
