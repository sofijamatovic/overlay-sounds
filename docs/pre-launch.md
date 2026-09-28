# Pre-launch checklist

Everything here must be done before the store opens to customers.
Server rules are in [`server-config.md`](server-config.md).

## Payments
- [ ] Set up PayPal (sandbox first, then live credentials from `wp-config.php` constants,
      never hardcoded) and test a full purchase and download.
- [ ] Disable **Cash on delivery** (kept only for local testing until PayPal sandbox works).
- [ ] Disable **Check payments**.

## Legal pages
- [ ] Publish **Privacy policy** (currently a draft). Required before launch: the
      "Create account" form on My account and the checkout link to it ("privacy policy").
- [ ] Create and publish **Terms of service**, and set it as the WooCommerce terms page.
- [ ] Publish **Refund and returns policy** (currently a draft), written for digital downloads.
- [ ] Check that the footer "Legal" column shows all three (it lists published pages only).

## Content from the owner
- [x] **License text:** Veljko includes it in each kit's download folder. Decide with him whether
      product pages also say "License included in the download" (nothing is shown now).
- [x] MAYBACH contents and price from Veljko (30 €; Phrases, Accents, Earcandy, MIDIs, Presets,
      Drum Kit, Bonus Loops).
- [ ] MAYBACH final cover: the current one is a demo and still shows the old brand
      **"FREQSTATE"** (top and top-right badge).
- [ ] MAYBACH final name and description (name may change).
- [ ] mp3 previews for every kit (the player slot only appears once a preview exists).
- [x] "Between" as SVG (done: `between.svg`) and the icon as SVG (done).
- [ ] Wordmark "OVERLAY SOUNDS" as SVG.
- [ ] Confirm the source and license of the **Humane** font with the owner (web embedding
      allowed, which license tier, proof of purchase) before it is used on the live site.

## Server
- [ ] Apply every rule in `docs/server-config.md` on the production server and verify
      (direct file URLs and dev files must return 403).
- [ ] Deploy only the child theme and `overlay-sounds-core` (see "What goes to production").

## Store visibility
- [ ] Keep WooCommerce **Store coming soon** mode on until everything above is done,
      then switch the store to live.
