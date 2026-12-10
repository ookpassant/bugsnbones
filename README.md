# Bugs & Bones

A WordPress block theme with WooCommerce support, built to replace the
[Bugs & Bones Gifts](https://bugs-bones-gifts.square.site/) Square Online
store.

![The homepage](screenshot.png)

**To see it running:** [demo/README.md](demo/README.md) has a link that starts
a working copy of the site in your browser — no hosting or installing needed.

The design takes its cues from the thing being sold: a specimen in a drawer.
Headings are set on hairline rules like collection labels, product photographs
sit on a white mount inside a thin frame, and the palette is bone, parchment
and ink with amber, beetle-green and carmine pulled from the specimens
themselves.

---

## What you need

| | |
|---|---|
| WordPress | 6.6 or newer — tested on 7.1 |
| PHP | 7.4 or newer (8.1+ recommended) |
| WooCommerce | 9.4 or newer — tested on 11.3 |
| SSL | Required for taking payments |

Use current versions. The theme has only been run on the versions marked
"tested"; the minimums are what its features need on paper (`theme.json`
version 3 needs WordPress 6.6, the Square plugin needs WooCommerce 9.4), not
versions it has been tried on.

With WooCommerce switched off the site still loads without errors and the
homepage drops its product grid, but the menus keep their shop links and the
header its basket slot — it is a shop theme, not a brochure theme with a shop
bolted on.

## Installing

1. Zip this folder and upload it under **Appearance → Themes → Add New →
   Upload Theme**, or copy the folder to `wp-content/themes/bugs-bones`.
   Leave out `demo/` (14 MB, only used by the live preview) and `tools/`.
2. Activate it.
3. Install and activate **WooCommerce**, and run its setup wizard. Set the
   country to United Kingdom and the currency to GBP.
4. Set the logo: open **Appearance → Editor**, click the logo in the header
   and upload `assets/images/logo.png`. That file is the logo as dark
   line-work on a transparent background, so it can be shown larger than the
   old white-on-black square; the footer turns it light automatically. (It
   was made from the 500-pixel logo on the Square site. If a larger original
   exists, use that instead — dark on transparent — for a crisper result.)

### Pages to create

| Page | Content | Template |
|---|---|---|
| About | Insert the **Page — About** pattern | Page — full width, no title |
| Commissions | Insert the **Page — Commissions** pattern | Page — full width, no title |
| Contact | Insert the **Page — Contact** pattern | Page — full width, no title |
| Delivery & collection | Your own content, at `/delivery/` | Default |
| Returns | Your own content, at `/returns/` | Default |
| Caring for your piece | Your own content, at `/care/` | Default |
| Where our specimens come from | Your own content, at `/sourcing/` | Default |
| Terms | Your own content, at `/terms/` | Default |
| Privacy Policy | WordPress creates a draft for you — finish and publish it | Default |

The header and footer already link to every page in this table, so **each of
those links is a "page not found" until its page exists** with that address.
Either create the page or delete the link (Appearance → Editor → Patterns →
Template Parts). The built-in links are written as `/shop/`, `/about/` and so
on; if WordPress is installed in a sub-folder (`example.com/new/`) the theme
adds the folder to them automatically.

> The three pattern pages **must** use the *Page — full width, no title*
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

**1. Make sure every item in Square has a SKU.**

This is the part people skip, and it is the part everything else depends on.
SKU is the only thing the two systems use to recognise that a Square item and
a WordPress product are the same thing. No SKU, no sync.

First look at what you already have: open a few items in Square and check the
SKU field. The public shop does not show SKUs, so whoever built this theme
could not tell whether yours are filled in. **If your items already have
unique SKUs, keep them and skip to step 2** — do not replace them.

If they are blank, `tools/square-skus.csv` is a worksheet for filling them in:
all 62 items with a suggested SKU, grouped by category. Work down it in Square
(edit the item → SKU field). The codes look like `BB-BUT-001`:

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
Square item. If you have already imported the CSV, you get **62 duplicates**.
Use one route or the other:

- **Syncing with Square** (what you're doing) → import from Square, ignore the
  CSV.
- **Leaving Square entirely** → import `tools/products.csv` under
  **Products → Import**, and never connect the plugin.

The CSV is worth keeping either way: it is a snapshot of the catalogue as it
stood on 22 November 2026, with prices and photo links. It has been run through
WooCommerce's own importer: all 16 columns map automatically, and all 62
products come in with their categories nested correctly. Three things to know
if you ever use it:

- It uses the suggested `BB-…` SKUs from the worksheet, not whatever is in
  Square.
- The photo links point at Square's servers. Import while the Square Online
  site still exists, or the photographs will not download.
- It carries the 17 product descriptions found on the Square shop. Another 38
  products have no description there, so theirs are blank. The remaining six
  have sold and are marked out of stock in the file: Death's Head Hawk Moth
  Frame, European Swallowtail, Fox Tooth Mini Frame, Herminia Glider Dome,
  Orange Gull and Tarot Tawny Rajah. Imported that way they show as "You
  missed it" for a week from the day of the import, then drop out of the shop
  (see *Sold pieces* below). (Two homepage tiles use photographs of sold
  pieces — the Moths and Bones tiles — and Moths now has nothing in stock.)
- Stock levels are the ones Square showed on 10 December 2026. Anything with
  more than one in stock is set up as a multiple (customers can buy several);
  everything else is a one-off with a stock of 1.
- "Beetlejuice" M.Dome had sold by then and is marked out of stock. The Owl
  Pellet Dissection Kit was no longer listed in the Square shop at all; the
  file has it as a multiple that is sold out for now. Correct that if there
  are kits to sell.

**5. Check the menu links.** The Shop menu in the header has a link per
category, written to match the categories as they stand today. Square decides
the real category names, so after the first import click down that menu and
fix any link that 404s: **Appearance → Editor → Patterns → Template Parts →
Header**. The footer's category list is generated from the real categories, so
it is always right and needs no attention — the header menu is the only place
with fixed links.

Two to look at in particular: **Domes** exists under both Butterflies and
Beetles, so the single menu entry can only point at one of them (it points at
the butterfly domes); and **Other Insects, Spiders & Scorpions** has a comma
in its name, which importers tend to read as "two categories". The CSV escapes
it properly; if a Square import ever splits it in two, merge them back under
**Products → Categories**.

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
| Hero, and the footer | "Est. Lydney"; "hand-mounted in the Forest of Dean" |
| **Made in Lydney** section and the whole **About** page | This is the big one. The story of how the business started, who buys the work, and how pieces are made (humidity chamber, cotton rag, acid-free board, museum methods) was **written to sound plausible, not taken from anything you said**. Treat it as a first draft in roughly the right voice and rewrite it as your own. |
| Footer, and the copyright line | "Ethically sourced specimens" |
| **Where specimens come from** section (homepage and About) | Captive-bred and licensed-breeder stock; insects that died naturally; bones found or from animals that died of natural causes |
| Header announcement bar | Free UK delivery over £50; collection from Lydney |
| **Assurances** section | Damaged frames replaced or refunded; posted within two working days |
| **Commissions** page | Half the cost as a deposit; two to four weeks |
| Product page, under the basket button | Protective packing; *tracked* delivery; free collection; the contact email (edit in `inc/woocommerce.php`) |
| Footer | The copyright year is typed in as 2026 and will not update itself |
| Contact page | "Ask anything" introduction and the "Other ways to reach us" details |
| Both forms | "You will get a reply… usually within a couple of days" on the thank-you message (edit in `inc/enquiries.php`) |

Everything except the product-page and form rows is editable in
**Appearance → Editor** (or on the page itself) without touching code.

---

## The contact and commission forms

Both forms are part of the theme — there is no form plugin to install. The
Contact and Commissions page patterns already contain them. To put one on any
other page, add a **Shortcode** block containing `[bugs_bones_form]` or
`[bugs_bones_form type="commission"]`.

**Where enquiries go.** Every enquiry is emailed to you *and* kept on the
website under **Enquiries** in the admin menu. The email is the notification;
the copy on the site is the record, so nothing is lost if an email goes
astray. Replying to the email replies to the customer.

- Set the address under **Settings → General → Send website enquiries to**.
  Left empty, it uses the site's Administration Email Address.
- If the Enquiries screen ever says enquiries "could not be emailed", your
  web host is not sending mail for the site. That is common, and an SMTP
  plugin (WP Mail SMTP is the usual one) fixes it. Worth setting up before
  launch regardless: mail sent by web hosts often lands in junk.

**Spam.** The forms filter spam in layers, with nothing for visitors to solve:

- A form that was never actually loaded from your site is refused. So is
  more than five messages from one address in ten minutes.
- Everything else is scored on the tell-tale signs: a hidden trap field
  filled in, sent within three seconds, no real browser behind it, links,
  the same message repeated, or any word you list under **Settings →
  Discussion → Disallowed Comment Keys**.
- Anything that scores badly is **held, not deleted**. It appears under
  **Enquiries → Held as spam** with the reasons, is not emailed to you, and
  is cleared automatically after 30 days. If a real message is ever held,
  **Not spam — send it to me** delivers it.

Glance at the held folder now and then for the first few weeks. Two stronger
filters switch themselves on if you want them; most small shops never need to:

- **Akismet** — install and activate the Akismet plugin with a key, and the
  forms start asking it about each message.
- **Cloudflare Turnstile** (an "I am human" tick-box) — create a free
  Turnstile widget at Cloudflare and add its two keys to `wp-config.php`:

  ```php
  define( 'BUGS_BONES_TURNSTILE_SITE_KEY', 'your-site-key' );
  define( 'BUGS_BONES_TURNSTILE_SECRET_KEY', 'your-secret-key' );
  ```

**Privacy.** An enquiry stores the name, email, phone, budget and message the
person typed, and nothing else — no IP address. Say so in your privacy policy,
and delete old enquiries when you no longer need them. Akismet and Turnstile,
if you turn them on, do send the visitor's IP address to those companies; the
privacy policy should mention that too.

---

## Editing the design

Almost nothing needs code.

- **Colours and fonts** — Appearance → Editor → Styles.
- **Header, footer and the black announcement bar** — Appearance → Editor →
  Patterns → Template Parts. The announcement bar is its own part, so it
  scrolls away while the menu stays put.
- **The "Built by Hopkins Action" mark** at the foot of the footer is the
  `patterns/credit.php` pattern; its image is
  `assets/images/hopkins-action.png`.
- **Homepage sections** — Appearance → Editor → Templates → Front Page. Each
  section is a pattern; reorder or delete them freely.
- **Which products are featured** on the homepage — select the grid in the
  Front Page template and change the Product Collection block's source. It is
  set to best sellers.

### One-offs and multiples

Most of the shop is one-of-a-kind, and the theme treats a product that way
unless it has reason not to. Things made in batches — badges, stickers,
earrings, kits — are *multiples*, and behave differently:

| | One-off | Multiple |
|---|---|---|
| In stock | "One of a kind" | "12 in stock", with a quantity box |
| One left | "One of a kind" | "Last one in stock" |
| Sold | **You missed it** for a week, then leaves the shop | **Sold out for now**, and stays in the shop until restocked |

You do not have to mark anything. A product counts as a multiple if it has
ever had **more than one in stock** (the theme remembers, so it still counts
when the last one has gone), or it is in the **Kits** or **Accessories**
category. To force one that neither rule catches, give it the product tag
`multiple`.

So with Square as the catalogue, the stock count you enter there decides it:
enter 5 and the website treats it as a multiple; enter 1 and it is a one-off.

### Sold pieces

When a one-off sells — through the website, or at a fair with the sale coming
through from Square — nothing needs doing by hand:

- **For the first week** it stays in the shop, greyed, with a **You missed
  it** badge, and cannot be added to a basket.
- **After a week** it is taken out of the shop, the category pages and
  search. Its own page still works for anyone following an old link, and
  says the piece has found a home.
- **If it comes back into stock** it reappears as normal.

Two things to know. Leave **WooCommerce → Settings → Products → Inventory →
Hide out of stock items from the catalog** switched *off*: with it on, pieces
vanish the instant they sell and the "You missed it" week never happens. And
if you hide a product yourself, the theme leaves it hidden.

A developer can change the seven days with the `bugs_bones_sold_visible_days`
filter.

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
inc/enquiries.php   Contact and commission forms, spam filtering, Enquiries screen
templates/          Block templates, including the WooCommerce ones
parts/              Announcement bar, header and footer
patterns/           Homepage sections and ready-made pages
tools/products.csv  Catalogue snapshot (backup / no-Square route)
tools/square-skus.csv  SKU worksheet for the Square catalogue
demo/               Live preview: Playground blueprint and site snapshot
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

**Overriding WooCommerce takes selector weight, and occasionally
`!important`.** WooCommerce styles its markup with long selectors such as
`.woocommerce div.product div.images` and
`.woocommerce ul.products.columns-4 li.product { width: 22.05% }`. A tidy
short selector in the theme simply loses, and loses silently — the gallery
keeps no mount padding, the grid keeps its float widths, list padding stays
zero. Where `assets/css/woocommerce.css` has a long selector or an
`!important`, a comment says what it is beating. Keep those when editing.

**`theme.json` switches WordPress's default type and spacing scales off.**
`defaultFontSizes: false` and `defaultSpacingSizes: false` look like
housekeeping and are not. With `theme.json` version 3, any size the theme
defines under a name WordPress also uses (`small`, `medium`, `large`,
`x-large`; spacing `20` to `70`) is *replaced by the WordPress default*
unless those two settings are false. Remove them and the whole site quietly
re-renders with half the padding and different text sizes.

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

### Editing block markup by hand

The editor compares each block's HTML with what it would have generated from
the block's attributes, and offers "Attempt recovery" on anything that
differs — a class missing, an attribute in the comment that the markup does
not reflect, even an HTML comment inside a column. The front end does not
care, so a page can look perfect and still be broken to edit. After changing a
pattern, template or part by hand, open it in the Site Editor and check no
block shows that warning.

### Sticky header

`position: sticky` only works while the element's containing block is taller
than the element. The templates therefore let `wp:template-part` render the
`<header class="bb-header">` itself, so the sticky element is a direct child
of the page root. If you wrap the header part in another group, sticky will
silently stop working.

Two more things the header depends on. It must not get a `backdrop-filter`,
`filter` or `transform`: any of them traps the mobile menu overlay inside the
header's own box. And it contains WooCommerce's account icon on purpose —
WooCommerce adds that block to block-theme headers by itself if it is
missing, wherever it likes, which used to push the logo off-centre.

### How this was tested

Built and checked against a real WordPress 7.1.5 install with WooCommerce
11.3.1, the WooCommerce Square plugin 5.5.3 active, and all 62 products
imported:

- Homepage, shop, product category, single product, cart, checkout, About,
  Commissions, a blog post, search and the 404 page all render with no browser
  console errors and no PHP notices.
- A product was added to the basket and carried through to checkout; the cart
  totals and order summary render correctly.
- Every pattern, template and template part was parsed in the Site Editor:
  no block is reported invalid.
- The design tokens in `theme.json` were compared with the values the page
  actually uses, and match.
- `tools/products.csv` was imported with WooCommerce's own importer.
- Checked by driving a browser: the header sticks and the logo sits on the
  centre line, the mobile menu opens full-screen, the Shop submenu opens, a
  click anywhere on a category tile follows its link, and no page scrolls
  sideways at 390 px wide.
- Text contrast meets WCAG AA (4.5:1) everywhere it was measured.
- The forms were tested as a person in a browser and as several kinds of bot:
  no token, forged token, instant submission with the trap field filled, no
  JavaScript with and without links, repeated messages, flooding, and an
  attempt to inject email headers. Also with the web host refusing to send
  mail, and with Turnstile switched on using Cloudflare's test keys.
- Scrolling a product page: the photograph never overlaps the tabs or the
  related products (it once did, when it was made sticky).
- Sold pieces: a sale made through an order and one arriving as a stock
  change are both recorded; the badge shows for seven days; after that the
  piece leaves the shop, categories and search but keeps its own page;
  restocking brings it back; a piece the owner hid herself stays hidden.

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
