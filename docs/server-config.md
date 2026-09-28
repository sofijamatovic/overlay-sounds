# Server configuration

Server-level rules that are not part of the WordPress code in this repo.
**Every rule here is mandatory on the production server.** Check this file before every deploy.

## What goes to production

Deploy **only** these two folders:

- `wp-content/themes/overlay-sounds-child/` (without `assets/source/`)
- `wp-content/plugins/overlay-sounds-core/`

Never upload dev-only files: `vendor/`, `scripts/`, `docs/`, any `.md` file
(`CLAUDE.md`, `DESIGN.md`, ...), `composer.json`, `composer.lock`, `phpcs.xml`.
They live in the local web root only because the repo root is the WordPress root.

## Block direct access to protected downloads (nginx)

WooCommerce stores the files for sale in `wp-content/uploads/woocommerce_uploads/`.
WooCommerce protects that folder with an `.htaccess` file, but **nginx ignores `.htaccess`**,
so without this rule anyone can download a file for sale directly by its URL.

Add inside the site's `server { ... }` block:

```nginx
location ^~ /wp-content/uploads/woocommerce_uploads/ {
    deny all;
}
```

- `^~` makes this prefix rule win over regex locations such as static-file rules.
- Customers still get their files: with the "Force downloads" method, PHP reads the file
  from disk and streams it after checking the order, so HTTP access to the folder is not needed.
- If the download method is switched to "X-Accel-Redirect/X-Sendfile", replace `deny all;`
  with `internal;` so nginx serves the file only when PHP tells it to.

Local development: the rule is in `conf/nginx/site.conf.hbs` of the Local site
(outside this repo); restart the site in Local after changing it.

### Verify

```sh
# Direct URL of any file in woocommerce_uploads, without cookies — must be 403 (never 200):
curl -I https://<domain>/wp-content/uploads/woocommerce_uploads/<year>/<month>/<file>
```

Then buy a product as a test customer and confirm the download link from
My account → Downloads still works.

## Block dev-only files (nginx, local and as a safety net on production)

Locally the repo root is the web root, so dev files are reachable over HTTP and PHP in
`vendor/` would even execute. Add inside the `server { ... }` block, before the PHP location:

```nginx
location ^~ /vendor/ {
    deny all;
}
location ^~ /scripts/ {
    deny all;
}
location ^~ /docs/ {
    deny all;
}
location ^~ /wp-content/themes/overlay-sounds-child/assets/source/ {
    deny all;
}
location ~* \.md$ {
    deny all;
}
location ~* ^/(?:composer\.(?:json|lock)|phpcs\.xml(?:\.dist)?)$ {
    deny all;
}
```

On production these files should not exist at all (see "What goes to production");
keep the rules anyway in case something is uploaded by mistake.
Dev scripts in `scripts/` must also start with `defined( 'WP_CLI' ) || exit;`.

### Verify

Each of these must return 403 without cookies; home, `/shop/` and `/wp-admin/` must still work:

```sh
curl -I https://<domain>/CLAUDE.md
curl -I https://<domain>/composer.json
curl -I https://<domain>/vendor/squizlabs/php_codesniffer/autoload.php
curl -I https://<domain>/docs/server-config.md
```
