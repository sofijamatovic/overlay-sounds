# Pre-launch checklist

Everything here must be done before the store opens to customers.
Server rules are in [`server-config.md`](server-config.md).

## Payments
- [ ] Set up PayPal (sandbox first, then live credentials from `wp-config.php` constants,
      never hardcoded) and test a full purchase and download.
- [ ] Disable **Cash on delivery** (kept only for local testing until PayPal sandbox works).
- [ ] Disable **Check payments**.

## Legal pages
- [ ] Publish **Privacy policy** (currently a draft).
- [ ] Create and publish **Terms of service**, and set it as the WooCommerce terms page.
- [ ] Publish **Refund and returns policy** (currently a draft), written for digital downloads.
- [ ] Check that the footer "Legal" column shows all three (it lists published pages only).

## Content from the owner
- [ ] **Royalty-free usage note** for product pages (DESIGN.md). Wording must come from
      the owner; nothing is shown until then.
- [ ] Real product contents for MAYBACH ("What's inside" is placeholder text).
- [ ] "Between" as SVG or the font name and web license (hero option a/c).
- [ ] Logo and icon as SVG.

## Server
- [ ] Apply every rule in `docs/server-config.md` on the production server and verify
      (direct file URLs and dev files must return 403).
- [ ] Deploy only the child theme and `overlay-sounds-core` (see "What goes to production").

## Store visibility
- [ ] Keep WooCommerce **Store coming soon** mode on until everything above is done,
      then switch the store to live.
