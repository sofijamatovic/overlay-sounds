# Overlay Sounds — Project Rules

Single-seller online shop for selling music (digital downloads). One seller uploads tracks/albums,
customers purchase and download them. Built on WordPress + WooCommerce.
The owner communicates in Serbian; code, comments and commit messages are in English.

## Roles

- `administrator` — site owner; the only role that manages plugins, themes and site settings.
- `shop_manager` — the single seller; manages products, orders and customers in WooCommerce.
- `customer` — everyone else. This is the default role for new users; guest checkout is disabled.
- Code must never grant `administrator` or `shop_manager` to users.

## Stack & structure

- Local environment only (LocalWP / Docker). NEVER run commands against production.
- WordPress + WooCommerce, installed and configured via WP-CLI (`wp ...`).
- All custom work lives in exactly two places:
  - `wp-content/themes/overlay-sounds-child/` — child theme (templates, CSS, front-end JS)
  - `wp-content/plugins/overlay-sounds-core/` — custom plugin (business logic, hooks, endpoints)
- NEVER edit WordPress core, parent theme, WooCommerce or any third-party plugin files.
  Change behaviour only through hooks, filters and template overrides in the child theme.
- Prefer configuration and existing plugin features over new custom code. Before writing code,
  check whether a WooCommerce setting or hook already solves it, and say so.

## Workflow

- Make small, focused changes; explain what you changed and why.
- Use WP-CLI for installing plugins, changing options and creating test data.
- Run `vendor/bin/phpcs` (WordPress-Extra standard) on changed PHP files before finishing a task.
- Never add a new plugin without asking first (every plugin is extra attack surface).
- Commit only after the owner confirms the change works.

## Security rules (mandatory for every change)

### Secrets
- Never hardcode API keys, PayPal credentials, passwords or tokens. Read them from
  `wp-config.php` constants or environment variables.
- `wp-config.php`, `.env`, database dumps and `wp-content/uploads/` must stay in `.gitignore`.
- Never print secrets in logs, error messages, JS or HTML output.

### Authentication & access control (IDOR)
- Every endpoint, AJAX handler, REST route, shortcode or template that reads or changes data must:
  1. check capability with `current_user_can()`, and
  2. for customer-facing data, verify ownership of the specific object (order, download, file,
     account), e.g. `$order->get_customer_id() === get_current_user_id()`.
- Shop management (products, orders, customers) requires `manage_woocommerce`
  (shop_manager and administrator only).
- Never trust IDs from the request (`$_GET`, `$_POST`, REST params) without the ownership check.
- REST routes must define a real `permission_callback`; never `__return_true` for non-public data.
- A customer must never be able to read another customer's orders, downloads or account data.

### Injection, XSS & CSRF
- All SQL goes through `$wpdb->prepare()`. No string concatenation in queries.
  Prefer WooCommerce/WP APIs (`wc_get_orders`, `WP_Query`) over raw SQL.
- Sanitize all input: `sanitize_text_field()`, `absint()`, `sanitize_email()`, `wp_kses_post()` etc.
- Escape all output late: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses()`.
- Every form and AJAX/REST write action uses a nonce: `wp_nonce_field()` / `check_admin_referer()` /
  `check_ajax_referer()`.
- Never use `eval()`, `extract()` on request data, or `unserialize()` on user input.

### File uploads
- Only `shop_manager` and `administrator` may upload files.
- Product files (for sale): `.zip` only (sample packs). They are stored only in the
  protected `woocommerce_uploads` directory and never linked directly.
- Public previews: `.mp3` only (short, low-bitrate demos). These are the only audio files
  allowed in public upload folders.
- Check both extension and MIME type via `wp_check_filetype_and_ext()`. Enforce a max file size.
  Reject everything else, especially `.php`, `.phtml`, `.svg`, `.html`.
- Uploaded files must never be executable; the server must not run PHP from upload folders.

### Downloads
- Downloads require login (`woocommerce_downloads_require_login = yes`).
- WooCommerce download method must be "Force downloads" or "X-Accel-Redirect/X-Sendfile",
  never "Redirect only". Never expose a direct URL to a full-quality file.
- Downloads are only served to customers with a completed order for that product,
  with download limits enabled; expiry optional.

## Server configuration
- Server-level security rules (e.g. nginx deny for `woocommerce_uploads`) live outside the repo
  and are documented in `docs/server-config.md`.
- Before any deployment, every rule in `docs/server-config.md` must be applied and verified
  on the target server (direct file URL must return 403).

## Security review checklist

When asked for a "security review", go through every changed file and report, per file:
secrets exposure, missing capability/ownership checks (IDOR), unprepared SQL,
unsanitized input, unescaped output, missing nonces, unsafe file handling, direct file URLs.
List findings with file and line, severity, and a proposed fix. Do not fix without confirmation.