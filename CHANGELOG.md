# Changelog

All notable changes to Winespring are documented in this file. Winespring was created from
[Aviendha](https://github.com/imagewize/aviendha) 1.18.4; earlier history lives in that repository.

## [1.14.2] - 2026-12-26

### Fixed
- **Spacing under headings in the editor.** The rule was scoped to `.entry-content`, a class
  WordPress only adds on the site. The editor now gets it through its own selector.
- **Blog post styles in the editor.** They were scoped to the `.single` body class, which the editor
  does not have. The pull quote, list markers and drop cap now show in the post editor, and the
  tags, author card, sidebar, related posts and comment form in the Single template.

The site itself looks the same.

## [1.14.1] - 2026-12-24

### Fixed
- 1.14.0 was tagged on the wrong commit and contains the code of 1.13.0. This version has the changes listed under 1.14.0.

## [1.14.0] - 2026-12-24

### Added
- Color dots on product cards carry their attribute and value, so Aludra's quick view starts with the color picked on the card.
- Aludra's quick view and search panels get the same rounded corners as the product cards.

### Fixed
- WordPress's default font sizes replaced the theme's small, medium, large and x-large. Those sizes now
  follow the theme's own scale and shrink on phones. Existing stores will look different: large text goes from
  36px to 28px (about 20px on phones), small text from 13px to 14.4px.

## [1.13.0] - 2026-12-24

### Added
- **Second photo on hover.** Product cards fade in the first gallery image on hover or keyboard focus.
  The `winespring_product_hover_image` filter turns it off.
- **Color dots on product cards.** Variable products show their colors under the price when WooCommerce's
  color swatches for attributes are in use. Picking a color shows that variation's photo on the card,
  without JavaScript and also by keyboard.
- **Ratings on product cards.** The shop, product search and related products show the stars, average and
  number of reviews of products that have any.

### Changed
- **Product page details sit in the buy box.** On all four single-product templates the description and
  specifications are now accordions below the add-to-cart button, with the category above a larger title
  and four related products below. The default template gives the gallery more room and pins the buy box.
- Shop and product search listings use 4:5 photos and larger prices.
- Store Home says free shipping starts at $75, as Shop Home already did.
- The Dutch translation is complete again, now including the Shop Home pattern.

### Fixed
- **Child themes can replace the header, footer and announcement bar.** The templates no longer name
  `winespring` as the theme of these parts, which left child themes without a header and footer.
- Sale badges on variable products show the largest discount of a single variation, instead of comparing
  prices that could belong to different variations.
- The product gallery shows the same percentage badge as the product cards, and it no longer hangs off
  the photo.

## [1.12.0] - 2026-12-11

### Added
- **Per-product single-product templates.** Two new templates appear under Product → Template in the
  editor: *Product (Sticky Buy Box)* keeps the standard 50/50 layout and pins the buy box while the
  gallery scrolls past, and *Product (Wide Gallery)* gives the gallery 60% of the width and pins the
  buy box as well. Both reuse the default layout, so the base `single-product` template is unchanged.
  The buy box is the column that sticks because it is the shorter one; a sticky column only moves while
  its neighbour is taller. Sticky applies from 782px up and accounts for the admin bar; the wide variant
  lifts WooCommerce's 512px gallery cap.
- **Product (Slider Gallery) template.** Same 60/40 layout as the wide variant, but the gallery is
  Aludra's `aludra/product-gallery` block: a slider with Prev / Next controls, a counter and
  thumbnails. Without Aludra active a `render_block` fallback prints the standard WooCommerce gallery
  instead, so the page never loses its images. Needs Aludra 2.46.0 or later for the block.

## [1.11.0] - 2026-12-06

### Added
- **Waygate pattern prefixes.** The theme now adds `winespring/` to the
  [`waygate_pattern_prefixes`](https://github.com/imagewize/waygate) filter, so Waygate offers the
  theme's patterns (`home-core`, `page-about`, `page-contact`, `page-faq`, and `home-store` / `home-shop`
  when WooCommerce is active) when assembling draft pages. No-op without the plugin.

## [1.10.1] - 2026-11-26

### Changed
- **`Tested up to` raised to WordPress 7.2.** Verified on the demo subsite
  (`http://demo.imagewize.test/winespring/`) running 7.2-RC3 with WooCommerce 11.3.1 and Aludra
  2.44.0 active: all 15 templates and 6 template parts register and render, all 6 patterns pass
  Sentinel in the 7.2 editor, the WooCommerce templates (archive-product, single-product,
  product-search-results, order-confirmation, coming-soon) open in the Site Editor with zero
  invalid blocks, the cart/checkout/account pages render with zero warnings in the post editor,
  the front end serves every page with no PHP notices, and all three style variations register
  (the active one applies on the front end). No theme code changes were needed for 7.2.
- **`@imwz/wp-pattern-sentinel` bumped `^1.1.5` → `^1.2.2`** (matching Elayne/Ixian; stays in
  `dependencies`). Validation tooling only — nothing a production site runs. 1.2.x handles WP
  7.2's block serialization, so pattern validation does not report false mismatches on 7.2.

## [1.10.0] - 2026-11-20

### Added
- **Shop Home pattern (`winespring/home-shop`).** A general-purpose WooCommerce front page, so the
  theme no longer reads as skincare-only: indigo hero with a product mosaic and a static mini-cart,
  trust bar, category tiles, a best-sellers product collection, sale and gift-card promos, reviews
  and a closing call to action. Built from core blocks plus one `woocommerce/product-collection`,
  using palette slugs only, so it follows the active style variation. Product art ships as eight
  `assets/illustrations/shop-*.svg` files (and `assets/icons/chat.svg`), so it needs no images.
  Registered only when WooCommerce is active, alongside `winespring/home-store`, which stays.

### Changed
- **Theme screenshot** is now the Shop Home hero, so the wp.org listing reads as a general
  WooCommerce theme rather than a skincare store.

### Fixed
- **Review form consent checkbox.** The "Save my name, email, and website in this browser…"
  checkbox on the product review form was stretched by the form's `width: 100%` input rule and
  pushed the label to the far right. Checkboxes are now excluded from that rule, and the consent
  row lays out inline at the checkbox's natural size, with the label on one line when it fits.

## [1.9.2] - 2026-11-08

Follow-up to the WordPress.org theme review notes (#298772, comment 8).

### Fixed
- **Header menu stays on one line.** The inline menu's top-level list and labels no longer wrap,
  and the inline menu now starts at 1100px (was 1024px): the demo store's eight-item menu needed
  1004px and wrapped just above the old breakpoint. With no menu assigned, core's page-list
  fallback lists every page, so it now collapses to the hamburger at every width instead of
  wrapping onto three rows.
- **Pagination spacing.** Query pagination on the blog, archive, search and product templates now
  sits `large` below the content and `x-large` above the footer, instead of flush against it.

### Changed
- **Pagination styled as a theme control.** Page numbers and previous/next links are pill-shaped,
  the current page is filled in `contrast` on `base`, and the links carry arrows. Below 600px
  previous/next become arrow-only, keeping their accessible names, so the row fits on a phone.
- **Footer layout.** Two rows: the site title and tagline beside a right-aligned, wrapping menu,
  then a hairline and credits. The brand uses the site title block rather than a hardcoded
  "Winespring", the hardcoded year is gone, and the footer menu lists top-level items only. Brand
  and menu stack below 782px.
- **Screenshot regenerated** from the Store Home with the theme's default palette and fonts, captured at 1500px wide and scaled to 1200×900 so the layout has margins at the edges. The
  previous capture used the Skincare colours.

## [1.9.1] - 2026-11-07

### Added
- **OFL license text bundled with the fonts.** `assets/fonts/OFL.txt` carries the SIL Open Font License 1.1 and the copyright notice for Bricolage Grotesque, JetBrains Mono, Cormorant Garamond and Jost, as the license asks of redistributed font files (WordPress.org theme review #298772).

## [1.9.0] - 2026-11-04

### Fixed
- **WordPress.org theme review (#295920): no more Aludra plugin blocks in shipped markup.** `patterns/home-store.php`
  now builds its trust bar and stat rail from core `wp:group` blocks instead of `aludra/trust-bar`,
  `aludra/stat-rail` and `aludra/stat-item`; `parts/announcement-bar.html` no longer references
  `aludra/free-shipping-bar` and `templates/single-product.html` no longer references
  `aludra/sticky-add-to-cart`. The `winespring_strip_unavailable_aludra_blocks()` filter that removed
  those blocks at runtime is gone with them, and `winespring/home-store` is now registered whenever
  WooCommerce is active (it places a `woocommerce/product-collection`), not only when Aludra is installed.
- **Store Home trust bar and stat rail validate and keep their styling without Aludra.** The core-group
  versions held raw `<div>` wrappers that core/group cannot save, so the editor flagged five blocks as
  invalid; they are now nested group and paragraph blocks. Their styles, which came from Aludra's block
  stylesheets, now live in `style.css` (section 8).
- **WordPress.org theme review: no more interference with WooCommerce's admin.** Removed
  `winespring_unregister_woocommerce_patterns()` (which unregistered all `woocommerce-blocks/*`
  patterns) and `winespring_disable_pattern_toolkit()` (which removed a `woocommerce_admin_features`
  entry).
- **WordPress.org theme review: plugin references point at WordPress.org.** `readme.txt` links to Aludra
  at https://wordpress.org/plugins/aludra/ instead of GitHub; the dismissible admin notice already
  installs it by its WordPress.org slug.
- **WordPress.org theme review: theme tags match the functionality shipped.** Dropped the `custom-logo`
  and `custom-colors` tags (no matching support; the header uses the `wp:site-logo` block) and added
  `add_theme_support( 'post-thumbnails' )` so the `featured-images` tag matches the
  `wp:post-featured-image` blocks in the templates.

### Changed
- **Free shipping progress and sticky add to cart now come from Aludra 2.40.0 or later.** Aludra
  inserts them into the announcement bar and the single product template through the Block Hooks API,
  so the theme's own markup no longer names them. `readme.txt` says which Aludra version they need.

## [1.8.0] - 2026-10-28

### Added
- **Two filters for the sale badge percentage.** `winespring_sale_badge_reference_price` changes the
  price the percentage is measured against, and `winespring_sale_badge_show_percentage` returns the
  plain "Sale" text instead. Defaults are unchanged: the badge still compares against the regular price.
  In the EU a "from" price must be the lowest price of the previous 30 days, which can be lower than the
  regular price; the theme keeps no price history, so a store (or a price-history plugin) has to supply it.

## [1.7.5] - 2026-10-26

### Changed
- **Version and release steps documented in `CLAUDE.md` and `AGENTS.md`.** Bump `package.json`
  with `npm version X.Y.Z --no-git-tag-version`, which updates `package-lock.json` in the same step,
  then tag and run `gh release create vX.Y.Z --verify-tag`. Never move a published tag.

### Fixed
- `package-lock.json` said `1.3.1`; it now matches the theme version.

## [1.7.4] - 2026-10-26

### Changed
- **The `code-review` skill is no longer copied into the theme.** `.agents/skills/code-review/` was an
  identical copy of `imagewize/mistral-agents` `skills/code-review`; Vibe now loads it from there via
  `skill_paths`. The project rules in `.agents/code-review.md` stay. Dev tooling only; nothing in the theme
  zip changes.

## [1.7.3] - 2026-10-18

### Changed
- Release zip is built inside a top-level `winespring/` folder, as the wp.org theme uploader expects.
- Removed the `languages/.gitkeep` placeholder; the folder holds real files.

## [1.7.2] - 2026-10-18

### Changed
- Minimum WordPress version raised from 6.6 to 6.9, matching Aludra's requirement, so the Store Home
  pattern and the Aludra blocks it uses are always available.

## [1.7.1] - 2026-10-18

### Fixed
- `winespring/home-store`: all visible copy, including the Aludra stat rail attributes, now goes
  through `esc_html_e()` / `__()`, so the pattern is translation-ready like the other four.
  Sample prices and the two-digit step numbers stay as they are.

### Changed
- Regenerated `languages/winespring.pot` and completed `languages/nl_NL.po` / `.mo` for the
  Store Home strings.

## [1.7.0] - 2026-10-18

### Added
- `inc/plugin-recommendations.php`: a dismissible admin notice on the Dashboard and Themes
  screens recommending WooCommerce and Aludra. It is shown only to users who can install
  plugins and only while one of the two is missing, and a nonce-protected Dismiss link stores
  a per-user flag so it does not return. It links to install or activate each plugin; the
  theme never installs or activates anything itself.
- Dutch translation (`languages/nl_NL.po` and `.mo`, informal "je"): the theme's own strings,
  the page pattern text and titles, and the `theme.json` and style variation names.
- `languages/winespring.pot`, the `Domain Path: /languages` header and a `composer run i18n:pot`
  script to regenerate the template (needs WP-CLI).

## [1.6.0] - 2026-10-18

### Added
- Page patterns built from core blocks only, so they need no plugins: `winespring/home-core`
  (Core Home), `winespring/page-about`, `winespring/page-contact` and `winespring/page-faq`.
  Core Home lists products when WooCommerce is active and the latest posts otherwise. The
  Contact pattern leaves a placeholder for the site owner's form plugin.
- `winespring-pages` pattern category, registered in `functions.php`.
- readme.txt licence entry for the illustrations and icons (CC0 1.0).

### Changed
- Retitled `winespring/home-store` to "Store Home (Aludra + WooCommerce)" and moved it into the
  `winespring-pages` category. The slug is unchanged.
- Docs (`CLAUDE.md`, `AGENTS.md`, `.agents/code-review.md`, README, readme.txt, style.css
  description) now describe a small set of five patterns instead of one.

### Fixed
- `winespring_strip_woocommerce_blocks()` used a regex with an unbalanced group, so `preg_replace`
  returned `null` and the header template part rendered empty whenever WooCommerce was inactive.
- PHPCS alignment warnings in `style.css` and `assets/css/woocommerce.css`.

## [1.5.1] - 2026-10-18

### Changed
- Resized the brand name in the illustrations (`hero`, `story`, `bottle`, `jar`, `serum`, `kit`
  SVGs in `assets/illustrations/`). The longer Winespring name overflowed the labels drawn for
  Marin; each now takes about 80% of its label width.
- Replaced `screenshot.png` with the Winespring Store Home pattern (1200x900). It was still an
  Aviendha screenshot.

## [1.5.0] - 2026-10-17

First release under the Winespring name.

### Added
- `parts/announcement-bar.html`, shown above both headers: a message plus the
  `aludra/free-shipping-bar` block.
- `aludra/sticky-add-to-cart` in `single-product.html`: a bar with name, price and a button that
  scrolls back to the add to cart form once it leaves the viewport.
- Both blocks come from the Aludra plugin (2.39.0 or later), because Theme Check rejects block
  registration in a theme. Without Aludra, or without WooCommerce, the theme removes them from the
  templates and template parts so nothing renders as an unsupported block.
- Product image badges for New, Sold out and Low stock (`winespring_new_badge_days` and
  `winespring_low_stock_amount` filters); sale badges now show the percentage saved.
- `inc/store-features.php`.

### Changed
- Renamed the theme from Marin to Winespring, because the `marin` slug is already taken on
  wordpress.org. The text domain, `winespring_` function prefix, `Winespring` namespace,
  `winespring/home-store` pattern, `winespring-*` CSS classes and the logo files
  (`assets/logos/winespring-*.svg`) all follow. Sites running Marin must re-select the theme and
  re-save any template or template part customisations, which are stored under the old theme slug.

## [1.4.0] - 2026-10-04

### Changed
- `patterns/home-store.php` (**Store Home**) redesigned from the new home mockup:
  - Hero rebuilt from core blocks with a light background, large display type with an italic
    terracotta accent, a still-life illustration and a Sale card, replacing `aludra/hero-split`.
  - Category cards are now coloured tiles carrying a small product illustration.
  - Bestsellers are ordered by popularity and each card shows its category, summary, price and an
    Add to cart button, with square product images and padded text.
  - New "Cleanse, treat, moisturise" routine section, with the stat rail moved beneath it.
  - Story section rebuilt as a light image-and-text split, replacing `aludra/split-section`.
  - Testimonials are a static three-card grid instead of the Slick carousel, which also removes
    references to font and size slugs that the Skincare variation does not define.
  - The closing call to action is a terracotta core-block band, replacing `aludra/cta-banner`.
- Trust bar icons now match their labels (shipping, returns, gentle, secure checkout).

### Added
- `assets/illustrations/`: SVG product illustrations (hero, story, jar, serum, bottle, kit) used as
  placeholders until real product photography replaces them.
- `assets/icons/`: four trust bar icons (truck, returns, leaf, lock), since Aludra ships none.
- `style.css` section 7, Motion: category tile illustrations lift on hover or focus, product photos
  ease in, and buttons in page content darken slightly on hover. All of it is off under
  `prefers-reduced-motion`.

### Fixed
- Stray ` *` in the Store Home pattern's Description header.

## [1.3.1] - 2026-10-04

### Changed
- Mobile menu overlay (both headers): the open menu is now laid out as a full-screen menu — a
  left-aligned, full-width list of large display-face links separated by hairlines — instead of
  core's shrink-wrapped, right-anchored list of body-size links. Its background is the theme's
  `base` colour rather than core's `#fff`, and the overlay is inset on all four sides so the close
  button and the list share the same margins. The inline desktop menu is unchanged.

## [1.3.0] - 2026-10-04

### Added
- `styles/skincare.json`: a calm sage, cream and clay style variation for skincare and wellness
  stores. Same palette slugs as the base design system, so Aludra blocks and the Store Home pattern
  pick it up unchanged; reuses the Store variation's self-hosted Cormorant Garamond and Jost, so no
  new font files. Every text/background pairing in the palette meets WCAG AA (4.5:1).
- README: the demo-content steps now mention picking the Skincare style.

## [1.2.0] - 2026-10-04

### Added
- `patterns/home-store.php` (`winespring/home-store`, **Store Home**): a store front page built from Aludra
  blocks and a WooCommerce product grid — hero, trust bar, category cards, newest products, story,
  stats, reviews and a closing call to action. Skincare copy; the shop, category and kit links are
  resolved at render time. Validated with `sentinel` against the demo install.
- `winespring_maybe_unregister_store_home_pattern()` registers the pattern only when WooCommerce is active
  and Aludra's blocks are registered, so it is never offered where it would insert unsupported blocks.

### Changed
- Docs (README, `readme.txt`, `CLAUDE.md`, `AGENTS.md`, `.agents/code-review.md`) now describe Winespring as
  shipping one page pattern rather than none, and say the pattern needs Aludra.

## [1.1.0] - 2026-10-04

### Added
- Header product search: an icon-only `core/search` block limited to products (`post_type=product`)
  sits before the account and mini-cart icons in both `parts/header.html` and
  `parts/header-dark.html`.
- README: a "Demo content" section pointing to
  [imagewize/winespring-demo-content](https://github.com/imagewize/winespring-demo-content), a WP-CLI seeder
  with 16 skincare products and placeholder packshots.

### Changed
- Both headers no longer ship the inherited "Start a project" call-to-action button, which made no
  sense on a store. The `.winespring-header__cta` styles were removed with it.

## [1.0.4] - 2026-10-04

### Changed
- README: added an Installation section covering the release zip and `composer require
  imagewize/winespring` now that the theme is on Packagist, and corrected the Structure tree (removed the
  non-existent `docs/`, added `assets/fonts/`, the dark-header template and the order-confirmation
  template).
- `CLAUDE.md` and `AGENTS.md`: the template-parts and WooCommerce-template notes now list what
  `parts/` and `templates/` actually contain.

## [1.0.3] - 2026-10-04

### Fixed
- `package-lock.json` carried Aviendha's `1.18.3` as its root version; it now matches `package.json`.

## [1.0.2] - 2026-10-04

### Changed
- Positioned Winespring as a WooCommerce e-commerce theme rather than a generic starter: `composer.json`
  and `package.json` descriptions, the `package.json` keywords (`woocommerce`, `e-commerce` replace
  `starter-theme`), the README tagline, feature list and WooCommerce requirement, and the opening
  line of `.agents/code-review.md`.

## [1.0.1] - 2026-10-04

### Changed
- **Winespring logo mark** (`assets/logos/winespring-primary.svg`): a grape cluster for the
  Winespring Inn replaces the inherited Aviendha rose. A lighter `winespring-dark.svg` variant
  serves the README in dark mode via `<picture>`. Material Design Icons credited in readme.txt.

## [1.0.0] - 2026-10-04

### Added
- **Store style variation** (`styles/store.json`): cream, charcoal and rust-orange palette mapped onto
  the full 12-slug palette contract, with self-hosted Cormorant Garamond headings and Jost body copy
  under `assets/fonts/store/`. The fonts load only when the variation is active.

### Changed
- Created from Aviendha 1.18.4 and refocused as a WooCommerce theme for client store builds.
  Description, README, readme.txt and agent guides rewritten for Winespring.
- Rename workflow: `actions/checkout` now uses `persist-credentials: false`, which fixes the
  rename action's push failing with a duplicate `Authorization` header.
