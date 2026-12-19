# Underglow, WordPress version

A website concept for a fictional skin clinic, built with WordPress and the free version of Elementor. The same design is also built with Next.js: [underglow-next](https://github.com/jmacaday0923/underglow-next).

- Live site: https://underglow-wp.johnmacaday.com
- Next.js version: https://underglow.johnmacaday.com
- How it was made, in plain language: [docs/HOW-IT-WAS-BUILT.md](docs/HOW-IT-WAS-BUILT.md)

Underglow is a concept. The clinic, prices and booking are made up, and the site asks search engines not to index it.

## What's in here

| Folder | What it is |
| --- | --- |
| `theme/underglow` | The theme: header, footer, fonts and the compiled stylesheet. Elementor draws everything between the header and footer. |
| `plugin/underglow-core` | The treatments, their fields, five Elementor widgets, the one-time setup and the Next.js rebuild hook. |
| `src/site.css` | The stylesheet source (Tailwind CSS). It builds into `theme/underglow/assets/site.css`. |
| `deploy/underglow-activate.php` | A one-time helper that turns on the theme and plugin when there's no wp-admin or shell access. It deletes itself. |
| `scripts/upload.sh` | Uploads the theme and plugin to Hostinger. |

## Requirements

- WordPress 6.5 or later, PHP 8.1 or later
- Elementor (free) and Advanced Custom Fields (free). The plugin won't activate without them.

## Working on it

```bash
npm install
npm run watch    # rebuild the CSS while you edit
npm run build    # one-off minified build
npm run lint     # PHP syntax check
```

The compiled CSS is committed, so the theme folder works as is without a build step on the server.

## Installing on a new site

1. Install and activate Elementor and Advanced Custom Fields.
2. Copy `theme/underglow` to `wp-content/themes/` and `plugin/underglow-core` to `wp-content/plugins/`.
3. Activate the Underglow Core plugin and the Underglow theme.

The first page load after that runs the setup: it adds the six treatments, the home page built in Elementor, the menu and the site settings. Existing treatments are left alone. With WP-CLI you can run it yourself:

```bash
wp underglow setup           # same as the first page load
wp underglow setup --force   # also rebuild the home page layout
```

## Deploying to Hostinger

Get upload credentials from the Hostinger API ("Generate upload URL" for the site), then:

```bash
TUS_URL=... TUS_AUTH=... TUS_REST=... scripts/upload.sh             # theme and plugin
TUS_URL=... TUS_AUTH=... TUS_REST=... scripts/upload.sh --first-run # also activates them
```

Clear the site's cache in hPanel afterwards, or the old page may show for a while.

## Editing content

- **Treatments and prices:** wp-admin, Treatments. Each has a layer, price and time. Fill in the "Treatment finder" fields to show it in the finder. Page order sets the order inside each layer.
- **Page text and layout:** edit the home page with Elementor. The Underglow widgets are in their own group in the panel.

## Connecting the Next.js site

The treatments are available at `/wp-json/wp/v2/treatments`, in the shape the Next.js site reads at build time.

To rebuild the Next.js site whenever a treatment changes, open Settings, Next.js rebuild in wp-admin and add a fine-grained GitHub token for `underglow-next` with Contents set to read and write. Saving a treatment then starts a rebuild about 30 seconds later. Several saves in a row start only one.
