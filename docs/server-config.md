# Server configuration

Server-level rules that are not part of the WordPress code in this repo.
**Every rule here is mandatory on the production server.** Check this file before every deploy.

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
