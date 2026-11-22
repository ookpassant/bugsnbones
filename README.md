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
| WooCommerce | 8.0 or newer — tested against 11.3 |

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

## Moving the shop off Square

### The products are already prepared

`tools/products.csv` holds all **61 products** read from the live Square store
on 22 November 2026 — names, prices, categories and a link to each product
photograph.

Import it with **Products → All Products → Import**, accept the suggested
column mapping and tick *"Update existing products"* if you are re-running it.
WooCommerce downloads each photograph into your media library during the
import, so it may take a few minutes.

What the file assumes, and what you should check afterwards:

- Every item is set to **stock 1** and **sold individually**, since the pieces
  are one-offs. Correct the quantity for anything you make in batches —
  stickers, badges, hair clips, kits.
- Descriptions are **not** in the file. Square's descriptions sit on each
  product page and are worth rewriting anyway; the importer leaves the field
  empty rather than inventing copy.
- "Buy two for £10" on the stud earrings came across as a short description.
  If you want that as a real offer, set it up under **Marketing → Coupons**.
- Two products have spelling slips carried over from Square (*Black Veined
  Whitw*, *Rusty Tipped Pagw*, *Commom Lime*, *Madagsacan*). Fixing them on
  import is a good moment.

### Taking payments

You have two sensible routes:

1. **Keep Square as the card processor.** Install the official
   [WooCommerce Square](https://wordpress.org/plugins/woocommerce-square/)
   plugin. Your existing Square account, card rates and card reader carry
   over, and it can sync inventory both ways — useful if you also sell at
   fairs through the Square app.
2. **Switch to WooPayments or Stripe.** Usually a little cheaper per
   transaction, but a separate account and payout schedule to manage.

If you sell at markets as well as online, route 1 is almost certainly the
right answer.

### Delivery and collection

Under **WooCommerce → Settings → Shipping**:

- A **UK** zone with a flat rate, plus a **Free shipping** method with a
  minimum order of £50 — the header announcement bar says free over £50, so
  these must agree.
- **Local pickup** for collection from Lydney.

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
tools/products.csv  The Square catalogue, ready to import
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

### Sticky header

`position: sticky` only works while the element's containing block is taller
than the element. The templates therefore let `wp:template-part` render the
`<header class="bb-header">` itself, so the sticky element is a direct child
of the page root. If you wrap the header part in another group, sticky will
silently stop working.

### How this was tested

Built and checked against a real WordPress 7.1.5 install with WooCommerce
11.3.1 and all 61 products imported:

- Homepage, shop, product category, single product, cart, checkout and About
  all render with no browser console errors and no PHP notices.
- A product was added to the basket and carried through to checkout; the cart
  totals and order summary render correctly.
- Every block referenced by a template is registered, and all nine patterns
  render with no unexpanded block markup.
- No horizontal overflow at 390 px wide; the layout was checked at phone and
  desktop widths.

Not covered, because a test install cannot: live payment processing, real
delivery rates, and email deliverability. Check those on the real site before
you announce it.

### Image credits

The photographs in `assets/images` are Bugs & Bones' own product shots, taken
from the Square store so the theme looks right the moment it is switched on.
Replace them with newer photography whenever you like — they are referenced
from the patterns in `patterns/`.

---

## Licence

GPL-2.0-or-later. Fraunces and Jost are both licensed under the SIL Open Font
License 1.1.
