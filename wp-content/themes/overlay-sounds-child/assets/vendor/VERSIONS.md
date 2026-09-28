# Bundled third-party files

Loaded locally from the theme; never from a CDN.

| File                   | Package | Version | Source                                           | SHA-256 |
|------------------------|---------|---------|--------------------------------------------------|---------|
| `gsap.min.js`          | gsap    | 3.15.0  | npm `gsap-3.15.0.tgz`, `dist/gsap.min.js`         | `92bb9a96476f983d212a2bc4f54c889039c1696dd4461d40a736860938570fbb` |
| `ScrollTrigger.min.js` | gsap    | 3.15.0  | npm `gsap-3.15.0.tgz`, `dist/ScrollTrigger.min.js`| `b0b14d67b55b0c43c756ac0b106cfcb09d0879945f6ead64451065b0672916a2` |

- Downloaded from `https://registry.npmjs.org/gsap/-/gsap-3.15.0.tgz` on 2026-09-28;
  tarball verified against the registry's sha512 integrity value.
- License: GSAP Standard "No Charge" License (https://gsap.com/standard-license).
  Free for commercial use; not an open-source (OSI) license.

To update: download the new tarball from the npm registry, verify its integrity, copy the two
`dist/*.min.js` files, and update the version and hashes here and in `inc/assets.php`.

## Fonts (`../fonts/`)

| File                         | Family        | Source (google/fonts, `main`)               | License            |
|------------------------------|---------------|---------------------------------------------|--------------------|
| `Anton-Regular.woff2`        | Anton         | `ofl/anton/Anton-Regular.ttf`               | `OFL-Anton.txt`    |
| `Anton-Regular.ttf`          | Anton         | same file, unmodified (used by PHP GD only) | `OFL-Anton.txt`    |
| `Archivo-Variable.woff2`     | Archivo       | `ofl/archivo/Archivo[wdth,wght].ttf`        | `OFL-Archivo.txt`  |

Pinyon Script was removed: the script word "between" is Veljko's SVG lettering (`../img/between.svg`).

Converted with fontTools 4.64.0 + brotli: subset to Latin + Latin Extended-A (incl. č ć đ š ž),
general punctuation, € and ™. Archivo pinned to `wdth=100` with the `wght` axis kept at 400–700.

## Icons

Social icons in the footer (`instagram`, `brand-youtube`) are SVG paths copied from
Tabler Icons (https://tabler.io/icons, MIT license), inlined in
`inc/header-footer.php` (`overlay_sounds_social_icon()`); nothing is loaded from a CDN.
