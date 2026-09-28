# Overlay Sounds — Design Spec

Read together with CLAUDE.md (security rules always win over design wishes).
Store for sample packs / drum kits by a single producer. Audience: beatmakers and producers,
mostly on mobile, used to dark, texture-heavy music branding.

Two modes, one identity:
- **Home** = brand story. Cinematic, scroll-driven, reference feel: wavescrate.com.
- **Shop / product pages** = clean and fast. Reference feel: sonarx.store.
Take mood and structure from references; never copy their assets, text or exact layouts.

## Brand assets

Source files live in `wp-content/themes/overlay-sounds-child/assets/` (see Assets below).
- Wordmark: "OVERLAY" with the orbit "O" (heavy condensed, grainy edges).
- Icon: the orbit "O" alone, black and white versions. Use white on dark backgrounds.
- Slogan: **Built between sounds.**
- Hero references: `hero-2` (mixed type, chosen direction), `hero-1` (skewed, motion blur),
  `hero-3` (blurred). Blue light fading into black, paper/canvas grain over everything.

## Color tokens

Sampled from Veljko's hero artwork. Define as CSS custom properties in the child theme.

| Token            | Hex       | Use                                              |
|------------------|-----------|--------------------------------------------------|
| `--ink`          | `#0E0E13` | page background (from hero shadows)              |
| `--navy`         | `#06185F` | section transitions, hover fills, footer         |
| `--signal-blue`  | `#0477F7` | the one accent: buttons, links, focus, progress  |
| `--deep-blue`    | `#105CF9` | gradient partner of signal blue                  |
| `--ice`          | `#D8EBF8` | light end of gradients, rare light sections      |
| `--paper`        | `#F2F2F0` | text on dark                                     |

Rules:
- Blue is light, not decoration: use it as glow/gradient behind content (like the hero), not as
  flat blue boxes.
- Product artwork brings its own colors (e.g. the red Maybach cover). The site stays
  blue/black/white so covers stand out.
- Text contrast must pass WCAG AA on every background.

## Typography

Two families, clearly distinct, as in `hero-2`:
- **Display:** heavy condensed grotesk, uppercase, tight tracking. Headlines, kit names, prices.
- **Script accent:** formal script, used ONLY for the single connecting word in brand lines
  (e.g. "BUILT *Between* SOUNDS"). Never for UI, buttons or body text. Max once per screen.
- **Body/UI:** plain, readable sans (regular/medium), sentence case.

Fonts: ask the owner which fonts Veljko used in the hero files and whether he has a web license.
Until then use free fonts (self-hosted in the theme, never loaded from Google's CDN):
Display `Anton`, Script `Pinyon Script`, Body `Archivo`.

Type scale (fluid with `clamp()`): display up to ~12vw on the hero, section titles ~6vw,
body 16–18px, line length under 70 characters.

## Texture

Grain is part of the brand. One subtle noise layer over the whole page (SVG `feTurbulence`
or a small tiled WebP), `pointer-events: none`, low opacity. Never over product cover images.

## Motion

- Library: GSAP + ScrollTrigger, files bundled locally in the theme (no external CDN).
- One orchestrated moment on load (hero), then scroll-driven storytelling. No generic
  fade-up on every section, no hover animation on everything.
- `prefers-reduced-motion: reduce` → no scroll effects, content shown immediately.
- Animate only `transform` and `opacity` (and `filter: blur` on the hero only).
- Everything must work and be readable with JavaScript disabled.

## Home page (`front-page.php`)

```
[1] HERO            full-screen blue→black gradient + grain
                    "BUILT Between SOUNDS" loads blurred (hero-3), resolves sharp (hero-2)
                    on scroll away: text skews and motion-blurs out (hero-1)
                    one button: Shop kits
[2] MARQUEE         endless strip: OVERLAY SOUNDS ✦ BUILT BETWEEN SOUNDS ✦ ...
[3] FEATURED KIT    big cover left, name / price / Add to cart / play preview right
                    data: WooCommerce product marked "featured"
[4] CATEGORIES      large tiles (Drum Kits, Multi Kits, Loop Kits, Free),
                    revealed one by one while section is pinned on scroll
[5] STORY           short text revealed line by line on scroll (who Veljko is, his sound)
[6] LATEST KITS     horizontal row of the newest products, drag/scroll on mobile
[7] NEWSLETTER      one field + button
[8] FOOTER          icon, socials, legal links (Terms, Refund policy, Privacy)
```

Content source: products, prices and featured kit always come from WooCommerce (no hardcoding).
Phase 1: hero text, story and marquee text live in the template. Phase 2: move them to
editable fields the shop manager can change.

## Shop & product pages

- Shop: dark grid of square covers, 2 columns mobile / 3–4 desktop; name, price and a play
  button for the mp3 preview on each card. Category filter as a simple row of links.
- Product page: cover large, name, price, Add to cart, preview player, "What's inside"
  (sample count, formats, BPM range), royalty-free usage note.
- Use WooCommerce template overrides in the child theme; keep cart/checkout/my-account
  mostly default, only restyled (colors, fonts), for reliability.

## Assets

Put optimized files in `wp-content/themes/overlay-sounds-child/assets/img/`:
- Hero backgrounds as WebP (max ~300 KB each), with the text as real HTML text, not baked in.
- Logo and icon as SVG (ask Veljko for vector files); PNG only as fallback.
- Product covers are uploaded through WooCommerce, not stored in the theme.

Placeholders: use generated covers (e.g. gradient + kit name in the display font) for test
products. Never use images from Pinterest or other sites, even temporarily.

## Performance & quality floor

- Largest Contentful Paint under 2.5 s on mobile; lazy-load everything below the hero.
- Fonts: `font-display: swap`, preload only the display font.
- Responsive down to 360px width, visible keyboard focus, alt text on all images.