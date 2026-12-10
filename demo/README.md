# Live preview

A one-tap demo of the theme, running in
[WordPress Playground](https://wordpress.org/playground/):

**https://playground.wordpress.net/?mode=seamless&login=no&blueprint-url=https://raw.githubusercontent.com/ookpassant/bugsnbones/wobot/fervent-fermi-s1733d/demo/blueprint.json**

It starts a complete copy of WordPress inside the visitor's own browser, with
this theme, WooCommerce, the 62 products and the main pages already in place.
It takes roughly 15–30 seconds to start, then behaves like the real site:
menus, product pages, basket and checkout all work.

## What to tell the person you send it to

- It is a private rehearsal, not a website. Nobody else can see what she does
  in it, and it resets to the beginning every time the link is opened.
- Nothing can be bought. No payment method is set up, so checkout stops at
  "no payment methods available".
- The contact and commission forms work and say thank you, but the demo
  cannot send email, so nothing she types goes anywhere.
- The "What people say" section shows placeholder text on purpose, and the
  Delivery, Returns, Care, Sourcing, Terms and Privacy pages are one-line
  stand-ins. Those are hers to write.
- Six pieces are marked as just sold, to show the "You missed it" badge. The
  demo runs on the real calendar, so a week after the snapshot was made they
  drop out of its shop, exactly as they would on the real site.
- A recent phone or computer is best. It is a lot for an old phone to run.

## When it works, and when it stops working

The link fetches `blueprint.json` and `site.zip` from this repository, so:

- **The repository has to be public.** While it is private the link shows an
  error instead of the site.
- **It is tied to the branch named in the link** (and in `blueprint.json`). If
  that branch is merged and deleted, change both to the new branch name.
- **It is a snapshot.** `site.zip` holds a copy of the theme as it was when the
  snapshot was made, plus the demo's database and product photos. Changing the
  theme does not change the demo until the snapshot is rebuilt.

## What is in `site.zip`

A WordPress Playground export: `wp-content/database/.ht.sqlite` (the demo
content — products, pages, settings), `wp-content/uploads` (her product
photographs, reduced to 1000 px to keep the download small) and
`wp-content/themes/bugs-bones`. WooCommerce itself is not in the zip; the
blueprint installs the current version when the demo starts.

`demo/` is only for the preview. Leave it out when installing the theme on a
real site.
