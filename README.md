# Bugs & Bones

A WordPress block theme with WooCommerce support, built to replace the
[Bugs & Bones Gifts](https://bugs-bones-gifts.square.site/) Square Online
store.

![The homepage](screenshot.png)

The design takes its cues from the thing being sold: a specimen in a drawer.
Headings are set on hairline rules like collection labels, product photographs
sit on a white mount inside a thin frame, and the palette is bone, parchment
and ink with amber, beetle-green and carmine pulled from the specimens
themselves.

---

## What you need

| | |
|---|---|
| WordPress | 6.5 or newer |
| PHP | 7.4 or newer (8.1+ recommended) |
| WooCommerce | 8.0 or newer — tested against 11.3. **9.4 or newer** if you sync with Square |
| SSL | Required for taking payments |

WooCommerce is optional in the strict sense: switch it off and the theme still
works as a brochure site. The shop templates and all shop styling only load
when it is active.

## Installing

1. Zip this folder and upload it under **Appearance → Themes → Add New →
   Upload Theme**, or copy the folder to `wp-content/themes/bugs-bones`.
2. Activate it.
3. Install and activate **WooCommerce**, and run its setup wizard. Set the
   country to United Kingdom and the currency to GBP.
4. Set the logo under **Appearance → Editor → Styles**, or upload
   `assets/images/logo-src.png`.

### Pages to create

| Page | Content | Template |
|---|---|---|
| About | Insert the **Page — About** pattern | Page — full width, no title |
| Commissions | Insert the **Page — Commissions** pattern | Page — full width, no title |
| Contact | Your own content | Default |
| Delivery & collection, Returns, Caring for your piece, Where our specimens come from | Your own content — the footer already links to `/delivery/`, `/returns/`, `/care/` and `/sourcing/` | Default |

> The two pattern pages **must** use the *Page — full width, no title*
> template, set in the editor sidebar under **Page → Template**. They carry
> their own headings and full-bleed bands, so on the default template you get
> the page title twice and the coloured sections stop short of the edges.

The homepage needs no page: `templates/front-page.html` builds it from
patterns automatically.

To insert a pattern: edit the page, click **+**, choose **Patterns**, then the
**Bugs & Bones** category.

---

## Pulling the products from Square

The plan is that **Square stays the master catalogue**. You carry on adding
and editing items in Square, as you already do for selling in person, and the
website pulls them across. Stock stays in step in both directions, so a frame
that sells at a fair stops being for sale on the site.

This is done with the official
[WooCommerce Square](https://wordpress.org/plugins/woocommerce-square/)
plugin (free). Your existing Square account, card rates and card reader all
carry on working.

### Do this in order — the order matters

**1. Give every item in Square a SKU.**

This is the part people skip, and it is the part everything else depends on.
SKU is the only thing the two systems use to recognise that a Square item and
a WordPress product are the same thing. No SKU, no sync.

`tools/square-skus.csv` is a worksheet for exactly this job: all 61 items with
a suggested SKU, grouped by category. Work down it in Square (edit the item →
SKU field) and you are done. The codes look like `BB-BUT-001`:

| Prefix | Category |
|---|---|
| `BB-BUT-` | Butterflies |
| `BB-BBU-` | British butterflies |
| `BB-MOT-` | Moths |
| `BB-BEE-` | Beetles |
| `BB-DOM-` | Domes |
| `BB-BON-` | Bones |
| `BB-INS-` | Insects, spiders & scorpions |
| `BB-KIT-` | Kits |
| `BB-ACC-` | Accessories |

Any scheme works as long as each SKU is unique and never gets reused. These
are only a suggestion.

**2. Install and connect the plugin.** **WooCommerce → Settings → Square →
Connect**. You need to be the owner of the Square account. Pick the Square
location that holds your catalogue — only one location can be linked.

**3. Set Square as the system of record.** Under **Sync Settings**, choose
**Square**. This means Square wins: changes made in Square come down to the
website.

> **Then stop editing products in WordPress.** With Square as the system of
> record, WooCommerce product names, descriptions and prices get overwritten
> at the next sync. Change those in Square. The website is for the pages
> around the shop, not the items.

**4. Turn on Sync Inventory**, then run **Import all Products from Square**.

### Do *not* import the CSV as well

`tools/products.csv` is a **backup and reference**, not part of this route.

"Import all Products from Square" creates a new WooCommerce product for every
Square item. If you have already imported the CSV, you get **61 duplicates**.
Use one route or the other:

- **Syncing with Square** (what you're doing) → import from Square, ignore the
  CSV.
- **Leaving Square entirely** → import `tools/products.csv` under
  **Products → Import**, and never connect the plugin.

The CSV is worth keeping either way: it is a snapshot of the catalogue as it
stood on 22 November 2026, with prices and photo links, and it does not depend
on Square staying up.

**5. Check the menu links.** The Shop menu in the header has a link per
category, written to match the categories as they stand today. Square decides
the real category names, so after the first import click down that menu and
fix any link that 404s: **Appearance → Editor → Patterns → Template Parts →
Header**. The footer's category list is generated from the real categories, so
it is always right and needs no attention — the header menu is the only place
with fixed links.

Two to look at in particular: **Domes** exists under both Butterflies and
Beetles, so the single menu entry can only point at one of them; and
**Other Insects, Spiders & Scorpions** has a comma in its name, which some
importers treat as a separator and split into two categories.

### What syncs, and what doesn't

Comes across from Square: name, description, price, images, categories, stock
level, sold-out status, and variations.

Does **not** come across:

- **Orders.** A sale in Square POS does not appear in WooCommerce orders, and
  a website order sends only the order number and total to Square. Your
  takings still need adding up across both.
- **Variation images.**
- **More than one Square location.**
- **Deleted items.** Removing something in Square hides it on the website
  rather than deleting it.

### The one thing to watch: stock lag

Inventory syncs **on a schedule, not instantly** — about hourly. Almost every
piece is a one-off, so there is a real window where a frame sold at a fair on
Saturday morning is still buyable online.

Two things make that much less likely:

1. **Set up a real cron job.** By default WordPress only runs scheduled jobs
   when somebody visits the site, so a quiet site may not sync for hours. Ask
   your host to run `wp cron event run --due-now` every 15 minutes, or use
   their cron tool. This is the single most useful thing you can do.
2. **Mark items sold in Square straight away** at a fair, rather than at the
   end of the day.

If it does happen, it is not a disaster — refund the order and apologise.
Worth knowing it can, though, rather than finding out.

### Before you connect, check these

- **Currency** must match: GBP in both.
- **Prices including VAT are not supported** by the plugin. If you are not VAT
  registered this does not affect you at all. If you ever register, this needs
  revisiting.
- Requires **WooCommerce 9.4+** and an SSL certificate.
- The UK is supported.

### Taking payments

Connecting the plugin also gives you Square as the card processor on the
website, which is the simplest option since you already have the account.
WooPayments or Stripe are usually slightly cheaper per transaction, but mean
another account and another payout schedule.

### Delivery and collection

Under **WooCommerce → Settings → Shipping**:

- A **UK** zone with a flat rate, plus a **Free shipping** method with a
  minimum order of £50 — the header announcement bar says free over £50, so
  these must agree.
- **Local pickup** for collection from Lydney.

### Last step before launch: turn off "Coming soon"

New WooCommerce installs start in **Coming soon** mode, which hides the shop,
basket, checkout and product pages while leaving the rest of the site visible.
It is easy to miss, because the homepage looks perfectly fine.

**WooCommerce → Settings → General → Site visibility → Live.**

---

## Before you launch: copy to check

The theme ships with drafted copy so the site is not full of placeholder
text. It was written from what the Square store says, but **some of it makes
claims about your business that only you can confirm.** Please read these and
correct anything that is not right:

| Where | What it claims |
|---|---|
| Footer, and the copyright line | "Ethically sourced specimens" |
| **Where specimens come from** section (homepage and About) | Captive-bred and licensed-breeder stock; insects that died naturally; bones found or from animals that died of natural causes |
| Header announcement bar | Free UK delivery over £50; collection from Lydney |
| **Assurances** section | Damaged frames replaced or refunded; posted within two working days |
| **Commissions** page | Half the cost as a deposit; two to four weeks |
| Product page, under the basket button | Packing, delivery and the contact email (edit in `inc/woocommerce.php`) |

Everything except the last row is editable in **Appearance → Editor** without
touching code.

The commissions page has a marked placeholder where a form should go. Install
a form plugin, build a form with Name, Email, Phone, What you have in mind and
Budget, then replace that paragraph with the plugin's block.

---

## Editing the design

Almost nothing needs code.

- **Colours and fonts** — Appearance → Editor → Styles.
- **Header and footer** — Appearance → Editor → Patterns → Template Parts.
- **Homepage sections** — Appearance → Editor → Templates → Front Page. Each
  section is a pattern; reorder or delete them freely.
- **Which products are featured** on the homepage — select the grid in the
  Front Page template and change the Product Collection block's source. It is
  set to best sellers.

### The reviews section

The homepage has a **What people say** band with three quote cards. The quotes
in it are deliberate placeholders — "Paste a real review here" — so they
cannot be mistaken for real words if the site goes live before you have
replaced them.

Replace them with genuine reviews. Your Facebook page is the obvious source.
Copy what someone actually wrote, put their name (or first name and initial)
underneath, and say which piece they bought.

**Do not invent reviews.** Beyond being dishonest, publishing made-up customer
reviews is against UK consumer protection law and Facebook's and Google's
terms. Three real short reviews beat a dozen invented ones.

If you would rather not keep updating it by hand, once people start leaving
reviews on the products themselves you can swap the whole section for a live
feed: edit the Front Page template, delete the **Reviews** pattern and insert
the **All Reviews** block in its place. It shows real WooCommerce reviews and
needs no maintenance — but it will be empty until there are some, which is why
it is not the default.

### The palette

| Name | Hex | Used for |
|---|---|---|
| Bone | `#FAF6EE` | Page background |
| Parchment | `#EFE7D8` | Alternating sections |
| Mount white | `#FFFFFF` | Behind product photographs |
| Ink | `#14110D` | Text, buttons |
| Shadow box | `#221D17` | Footer, dark bands |
| Specimen grey | `#6E6456` | Secondary text |
| Amber | `#B07A2E` | Pin heads, step numbers, stars |
| Beetle green | `#2E5A4E` | In-stock, success |
| Carmine | `#8E3B2C` | Sale, hover, errors |

Type is **Fraunces** for display and **Jost** for text, both bundled in
`assets/fonts` and served from your own server — no Google Fonts request, so
nothing to disclose in a cookie banner.

---

## Notes for whoever maintains this

### Layout of the theme

```
theme.json          Design tokens: colour, type, spacing, layout
style.css           What theme.json can't express — hover states,
                    the specimen-label rules, mounted frames
functions.php       Setup, enqueues, block styles, pattern category
inc/woocommerce.php Shop behaviour; only loaded when WooCommerce is active
templates/          Block templates, including the WooCommerce ones
parts/              Header and footer
patterns/           Homepage sections and ready-made pages
tools/products.csv  Catalogue snapshot (backup / no-Square route)
tools/square-skus.csv  SKU worksheet for the Square catalogue
```

### Three decisions worth knowing about

**The shop pages use WooCommerce's classic loop**, through
`wp:woocommerce/legacy-template`, rather than being rebuilt out of blocks.
That keeps sorting, variations, stock states and filter plugins working
exactly as WooCommerce intends, and `assets/css/woocommerce.css` dresses the
result. If you later want to arrange the shop grid visually, swap the
legacy-template block for a Product Collection block in
`templates/archive-product.html`.

**Shortcodes do not work in block templates.** `[products]` and friends are
expanded by the `the_content` filter, which never runs for a template, so a
shortcode placed in a pattern prints as literal text on the front end. The
homepage grid uses the Product Collection block for this reason.

**One `!important` is used on purpose**, in `assets/css/woocommerce.css`.
WooCommerce lays the product loop out with floats and percentage widths
(`.woocommerce ul.products.columns-4 li.product { width: 22.05% }`). Those
selectors outrank anything reasonable, and left alone they squeeze every card
to a fraction of its CSS grid cell.

### Two caches that will waste your afternoon

**New pattern files do not appear.** WordPress caches the list of a theme's
pattern files in a *site* transient, validated against the theme's `Version`
in `style.css`. Add `patterns/something.php` without bumping the version and
WordPress carries on using the cached list and never registers it. Bump the
version, or run `wp transient delete --all --network` — note `--network`,
since plain `wp transient delete --all` does not touch site transients.

**The shop pages render as header and footer with nothing between.** That is
WooCommerce's *Coming soon* mode with "store pages only" set, which is the
default on a new install. It is not a template problem, and it is confusing
because the homepage still renders in full. **WooCommerce → Settings →
General → Site visibility**, or `wp option update woocommerce_coming_soon no`.

### Sticky header

`position: sticky` only works while the element's containing block is taller
than the element. The templates therefore let `wp:template-part` render the
`<header class="bb-header">` itself, so the sticky element is a direct child
of the page root. If you wrap the header part in another group, sticky will
silently stop working.

### How this was tested

Built and checked against a real WordPress 7.1.5 install with WooCommerce
11.3.1, the WooCommerce Square plugin 5.5.3 active, and all 61 products
imported:

- Homepage, shop, product category, single product, cart, checkout and About
  all render with no browser console errors and no PHP notices.
- A product was added to the basket and carried through to checkout; the cart
  totals and order summary render correctly.
- Every block referenced by a template is registered, and all nine patterns
  render with no unexpanded block markup.
- No horizontal overflow at 390 px wide; the layout was checked at phone and
  desktop widths.

Not covered, because a test install cannot:

- **An actual Square sync.** The plugin was installed and activated to confirm
  it does not conflict with the theme, but connecting it needs the real Square
  account. The first import is the moment to check that SKUs line up and no
  duplicates appear.
- Live payment processing, real delivery rates, and email deliverability.

Check those on the real site before you announce it.

### Image credits

The photographs in `assets/images` are Bugs & Bones' own product shots, taken
from the Square store so the theme looks right the moment it is switched on.
Replace them with newer photography whenever you like — they are referenced
from the patterns in `patterns/`.

---

## Licence

GPL-2.0-or-later. Fraunces and Jost are both licensed under the SIL Open Font
License 1.1.
