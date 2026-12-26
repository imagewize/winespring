=== Winespring WordPress Theme ===
Contributors: Rhand
Tags: e-commerce, full-site-editing, custom-menu, editor-style, featured-images, grid-layout, template-editing, translation-ready, wide-blocks
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.14.2
License: GNU General Public License v3.0 (or later)
License URI: https://www.gnu.org/licenses/gpl-3.0.html

== Description ==

Winespring is a lean full-site-editing (FSE) theme for WooCommerce stores, built to speed up client
e-commerce builds. It provides a design system via `theme.json` (colors, typography, spacing,
layout), WooCommerce block templates, and style variations. It ships five page patterns (Core Home,
About, Contact, FAQ and a store front page built from core and WooCommerce blocks); other page
content is composed directly from blocks. Winespring is created from the Aviendha starter theme.

Winespring pairs with the [Aludra](https://wordpress.org/plugins/aludra/) block library (mega menu,
carousel, FAQ tabs, and more), but doesn't require it — the theme is a plain block theme that
works with core blocks and any block plugin. WooCommerce is needed for the store templates.

With Aludra 2.40.0 or later and WooCommerce active, a free shipping progress bar appears in the
announcement bar and a sticky add to cart bar on single products. Aludra adds both itself, and you can
remove either one in the Site Editor.

= Key Features =

* Full Site Editing (FSE) theme for WooCommerce stores
* Solid design system via `theme.json` (colors, typography, spacing, layout)
* WooCommerce block templates for single product and product archive
* Style variations: Twilight (dark), Store (warm retail palette, self-hosted fonts) and Skincare (calm sage and cream, same fonts)
* Five page patterns: Core Home, About, Contact and FAQ use core blocks only; Store Home needs WooCommerce for its product grid
* Pairs with the Aludra block library (mega menu, carousel, FAQ tabs, and more)
* Translation-ready, with a bundled .pot file and a Dutch (nl_NL) translation
* A dismissible notice suggests WooCommerce and Aludra, shown once to admins who can install plugins

== Installation ==

1. Upload the theme folder to `/wp-content/themes/`, or install via Appearance → Themes → Add New.
2. Activate the theme through the 'Appearance' menu in WordPress.
3. Optionally install and activate the [Aludra](https://wordpress.org/plugins/aludra/) plugin for mega menu, carousel, and other blocks.
4. Install and activate WooCommerce for store functionality.

== Changelog ==

= 1.14.2 =
* Fixed: the space under headings and the blog post styles are the same in the editor as on the site. The site itself looks the same.

= 1.14.1 =
* Fixed: 1.14.0 was published with the code of 1.13.0. This version has the changes listed under 1.14.0.

= 1.14.0 =
* Added: support for Aludra's quick view and search panels (Aludra 2.47.0 or later). Quick view starts with the color picked on the product card, and the panels get the theme's rounded corners.
* Fixed: WordPress's default font sizes replaced the theme's small, medium, large and x-large. Those sizes now follow the theme's own scale and shrink on phones, so existing stores will look different: large text goes from 36px to 28px, small text from 13px to 14.4px.

= 1.13.0 =
* Added: product cards show a second photo on hover. The `winespring_product_hover_image` filter turns it off.
* Added: product cards show color dots when WooCommerce's color swatches for attributes are in use. Picking a color shows that variation's photo.
* Added: product cards in the shop, product search and related products show the rating and number of reviews.
* Changed: on product pages the description and specifications are accordions in the buy box, with the category above a larger title and four related products below. The default template gives the gallery more room and pins the buy box.
* Changed: shop and product search listings use 4:5 photos and larger prices.
* Changed: Store Home says free shipping starts at $75, as Shop Home already did.
* Changed: the Dutch translation is complete again, now including the Shop Home pattern.
* Fixed: child themes can replace the header, footer and announcement bar.
* Fixed: sale badges on variable products show the largest discount of a single variation.
* Fixed: the product gallery shows the same percentage badge as the product cards, and it no longer hangs off the photo.

= 1.12.0 =
* Added: three single-product templates, chosen per product under Product > Template in the editor. Product (Sticky Buy Box) pins the buy box while the gallery scrolls past, Product (Wide Gallery) gives the gallery 60% of the width with the buy box pinned, and Product (Slider Gallery) uses Aludra's Product Gallery block (Aludra 2.46.0 or later) for a slider with Prev / Next controls. Without Aludra the Slider Gallery template falls back to the standard WooCommerce gallery.

= 1.11.0 =
* Added: the theme adds its `winespring/` pattern prefix to Waygate's `waygate_pattern_prefixes` filter, so the Waygate page builder offers the theme's page patterns when assembling draft pages. No-op without the plugin.

= 1.10.1 =
* Tested: confirmed compatible with WordPress 7.2 — verified on the demo subsite (demo.imagewize.test/winespring/) running 7.2-RC3 with WooCommerce active: all templates and patterns render and validate cleanly, the WooCommerce block templates work in the Site Editor and on the front end, and all style variations register.
* Changed: bumped the `@imwz/wp-pattern-sentinel` pattern-validation dependency to `^1.2.2` (dev tooling only, no runtime impact).

= 1.10.0 =
* Added: Shop Home pattern (`winespring/home-shop`), a general-purpose WooCommerce front page with a product mosaic hero, mini-cart, category tiles, best sellers, promos and reviews. Registered only when WooCommerce is active.
* Added: bundled SVG product illustrations and a chat icon for the Shop Home pattern.
* Fixed: the review form's consent checkbox is no longer stretched across the form.
* Changed: the theme screenshot now shows the Shop Home pattern.

= 1.9.2 =
* Fixed: the header menu stays on one line; the inline menu starts at 1100px, and with no menu assigned the page-list fallback uses the hamburger at every width (WordPress.org theme review).
* Fixed: pagination has space above and below it instead of sitting against the footer (WordPress.org theme review).
* Changed: pagination is styled as pill-shaped page links with arrows, and turns arrow-only on phones.
* Changed: the footer is laid out in two rows (site title, tagline and menu, then credits) and uses the site title instead of a hardcoded name.
* Changed: the theme screenshot is regenerated from the Store Home with the default palette.

= 1.9.1 =
* Added: `assets/fonts/OFL.txt`, the SIL Open Font License text with the copyright notices for the bundled fonts (WordPress.org theme review).

= 1.9.0 =
* Fixed (WordPress.org theme review): the theme no longer references Aludra plugin blocks in its patterns, template parts or templates — Store Home, the announcement bar and the single product template now use core and WooCommerce blocks only, and the conditional stripping of unavailable Aludra blocks is removed.
* Fixed (WordPress.org theme review): the theme no longer unregisters WooCommerce's bundled patterns and no longer disables WooCommerce admin features.
* Changed: the free shipping progress bar and sticky add to cart bar now come from Aludra 2.40.0 or later, which adds them to the announcement bar and single product template itself.
* Fixed (WordPress.org theme review): Aludra is now referenced via its WordPress.org plugin page (https://wordpress.org/plugins/aludra/).
* Fixed (WordPress.org theme review): removed the `custom-logo` and `custom-colors` tags, which had no matching theme support, and added `post-thumbnails` support so the `featured-images` tag matches the templates' `wp:post-featured-image` blocks.

= 1.8.0 =
* Added: two filters for the sale badge percentage, `winespring_sale_badge_reference_price` and `winespring_sale_badge_show_percentage`. In the EU a "from" price must be the lowest price of the previous 30 days, which can be lower than the regular price. Defaults are unchanged.

= 1.7.5 =
* Changed: development documentation only (version and release steps). Nothing in the installed theme changes.

= 1.7.4 =
* Changed: development tooling only (the code-review skill now loads from a shared location). Nothing in the installed theme changes.

= 1.7.3 =
* Changed: the release zip now contains a single top-level `winespring/` folder, as the wp.org theme uploader expects, and no longer ships an empty `languages/.gitkeep`.

= 1.7.2 =
* Changed: minimum WordPress version raised from 6.6 to 6.9, matching Aludra's requirement.

= 1.7.1 =
* Fixed: the Store Home pattern's copy is now translatable, and the Dutch translation covers it.

= 1.7.0 =
* Added: a dismissible admin notice on the Dashboard and Themes screens suggesting WooCommerce and Aludra. It is shown only to users who can install plugins, only while one of them is missing, and never again once dismissed.
* Added: Dutch translation (nl_NL).
* Added: translation template (`languages/winespring.pot`) and the `Domain Path` header.
= 1.6.0 =
* Added: Core Home, About, Contact and FAQ page patterns, built from core blocks only so they need no plugins. Core Home lists products when WooCommerce is active and the latest posts otherwise.
* Added: Winespring Pages pattern category. The Store Home pattern is now titled Store Home (Aludra + WooCommerce) and sits in the same category.
* Added: licence notice for the bundled illustrations and icons (CC0 1.0).
* Fixed: with WooCommerce inactive, the header template part could render empty because of a malformed pattern in the block-stripping filter.
* Fixed: PHPCS alignment warnings in the stylesheets.
* Changed: documentation now describes the five page patterns.
= 1.5.1 =
* Changed: the brand name in the bundled illustrations (hero, story, bottle, jar, serum and kit) is resized to fit its labels. The longer Winespring name overflowed the label artwork made for the old name.
* Changed: theme screenshot now shows the Winespring Store Home pattern. It was still an Aviendha image.

= 1.5.0 =
* Added: first release under the Winespring name (renamed from Marin).
* Added: announcement bar template part, shown above both headers. With Aludra 2.39 or later it carries a free shipping progress bar.
* Added: sticky add to cart bar on single products (Aludra 2.39 or later).
* Added: product image badges for New, Sold out and Low stock, and sale badges show the percentage saved.

= 1.4.0 =
* Changed: Store Home pattern redesigned, with a light hero and still-life image, illustrated category tiles, richer product cards, a routine section, a light story section, static testimonials and a terracotta closing call to action.
* Changed: trust bar icons now match their labels.
* Added: product illustrations and trust bar icons used by the pattern.
* Added: hover motion for category tiles, product photos and buttons, switched off for visitors who prefer reduced motion.
* Fixed: stray character in the Store Home pattern description.

= 1.3.1 =
* Changed: the mobile menu overlay is a full-screen menu with large left-aligned links and hairline dividers on the theme's base colour, instead of a small right-aligned list on white.

= 1.3.0 =
* Added: Skincare style variation, a calm sage and cream palette that reuses the Store variation's fonts.

= 1.2.0 =
* Added: Store Home page pattern, a front page built from Aludra blocks and a WooCommerce product grid. It is hidden unless WooCommerce is active and the Aludra plugin is installed.
* Changed: documentation now describes the single page pattern.

= 1.1.0 =
* Added: header product search, an icon-only search limited to products, in both header parts.
* Changed: the inherited "Start a project" button is removed from both headers.

= 1.0.4 =
* Changed: README documents Composer installation from Packagist and its file structure is corrected.

= 1.0.3 =
* Fixed: the npm lockfile carried an inherited version number; it now matches the theme version.

= 1.0.2 =
* Changed: package metadata and README now describe Winespring as a WooCommerce e-commerce theme rather than a generic starter.

= 1.0.1 =
* Changed: a Winespring logo mark (grape cluster, Material Design Icons) replaces the inherited Aviendha rose, with a dark-mode variant for the README.

= 1.0.0 =
* Initial release. Created from Aviendha 1.18.4 and focused on WooCommerce stores.
* Added: a Store style variation — cream, charcoal and rust-orange with Cormorant Garamond headings and Jost body copy — mapped onto the full palette contract so Aludra blocks and store patterns render in it. Fonts are self-hosted and load only with the style.

== Third-Party Libraries ==

= Material Design Icons (via Blade Icons) =
* License: Apache License, Version 2.0
* Source: https://blade-ui-kit.com/blade-icons/mdi-fruit-grapes
* License URI: https://www.apache.org/licenses/LICENSE-2.0
* Used in: `assets/logos/winespring-primary.svg` and `assets/logos/winespring-dark.svg`
* Purpose: The "fruit-grapes" icon is used, unmodified except for recoloring, as the theme's logo mark (the Winespring Inn).

The Apache License 2.0 is GPLv3-compatible.

= Theme illustrations and icons =
* License: CC0 1.0 Universal (public domain dedication)
* License URI: https://creativecommons.org/publicdomain/zero/1.0/
* Used in: `assets/illustrations/*.svg` and `assets/icons/*.svg`
* Purpose: Original artwork created for this theme: the product illustrations and hero/story artwork used by the Store Home and Shop Home patterns, and their trust bar icons. The screenshot (`screenshot.png`) is a capture of the theme itself and uses the same artwork.

CC0 is GPL-compatible.

= Bricolage Grotesque =
* License: SIL Open Font License, Version 1.1
* Source: https://fonts.google.com/specimen/Bricolage+Grotesque
* License URI: https://scripts.sil.org/OFL
* Used in: `assets/fonts/bricolage-grotesque-variable.woff2`
* Purpose: Display font family (headings), self-hosted as a single variable-font file.

= JetBrains Mono =
* License: SIL Open Font License, Version 1.1
* Source: https://fonts.google.com/specimen/JetBrains+Mono
* License URI: https://scripts.sil.org/OFL
* Used in: `assets/fonts/jetbrains-mono-variable.woff2`
* Purpose: Mono font family (eyebrows/labels/metrics), self-hosted as a single variable-font file.

= Cormorant Garamond =
* License: SIL Open Font License, Version 1.1
* Source: https://fonts.google.com/specimen/Cormorant+Garamond
* License URI: https://scripts.sil.org/OFL
* Used in: `assets/fonts/store/CormorantGaramond-VariableFont_wght.woff2` and `CormorantGaramond-Italic-VariableFont_wght.woff2`
* Purpose: Display font family in the Store style variation, self-hosted as variable-font files.

= Jost =
* License: SIL Open Font License, Version 1.1
* Source: https://fonts.google.com/specimen/Jost
* License URI: https://scripts.sil.org/OFL
* Used in: `assets/fonts/store/jost-v20-latin-variable.woff2` and `jost-v20-latin-italic-variable.woff2`
* Purpose: Body font family in the Store style variation, self-hosted as variable-font files.

The SIL Open Font License is GPL-compatible.

== Copyright ==

Winespring WordPress Theme, (C) 2026 Jasper Frumau
Winespring is distributed under the terms of the GNU GPL v3 (or later).
