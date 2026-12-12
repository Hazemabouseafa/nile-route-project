# Nile Route — WordPress & Coolify Deployment

WordPress website and custom `nile-route` editorial theme for **Nile Route Transfers**, configured for container deployment on **Coolify** (`Dockerfile`) with SQLite persistence.

## Repository Layout

- `site/` — WordPress 7.2 installation (`wp-admin`, `wp-includes`, `wp-content`, `sqlite-database-integration`, `nile-route` theme, and `uploads/`).
- `nile-route/` — Standalone `nile-route` theme source (`src/js/main.js`, `vite.config.js`, `assets/build/`).
- `work/site-data/` — Local SQLite database (`nile-route.sqlite`) containing the pages, journeys, media metadata, and site configuration.
- `outputs/nile-route.zip` — Packaged WordPress theme archive.
- `Dockerfile`, `.dockerignore`, `deploy/` — Production PHP 8.3 + Apache container configuration for Coolify.

## Deploying on Coolify

1. **Source:** Connect repository `Hazemabouseafa/nile-route-project` (branch `main`).
2. **Build Pack:** Select **Dockerfile**.
3. **Base Directory:** `/`
4. **Ports Exposes:** `80` (do **not** map host port `3000`; Coolify defaults some resources to `3000`, and if `PORT=3000` is present in environment variables the container also handles it cleanly without leaking `:3000` in redirects)
5. **Persistent Storage (Recommended):** Mount two volumes so database edits and uploaded media persist across redeploys:
   - `/var/www/site-data` (SQLite database & runtime salts)
   - `/var/www/html/wp-content/uploads` (WordPress media library)

### What Happens Automatically on Container Start

- `deploy/wp-entrypoint.sh` seeds `work/site-data/nile-route.sqlite` and `site/wp-content/uploads/` into the persistent volumes on first boot without overwriting existing data on subsequent deploys.
- `deploy/wp-config.container.php` generates runtime WordPress salts outside Git, handles Coolify reverse-proxy `X-Forwarded-Proto: https` and `Host` headers, and avoids redirect loops.
- `deploy/bootstrap-wp.php` & `deploy/mu-nile-route-url.php` enable `/%postname%/` pretty permalinks, flush rewrite rules, activate `nile-route` + `sqlite-database-integration`, and automatically replace `http://localhost:4367` URLs in the database with your live Coolify domain.

### Optional Environment Variables

- `WP_HOME` / `WP_SITEURL` — Pin a specific canonical URL (otherwise detected dynamically from the incoming HTTPS/HTTP request or Coolify URL variables).
- `WP_ADMIN_USER`, `WP_ADMIN_EMAIL`, `WP_ADMIN_PASSWORD` — Set `WP_ADMIN_PASSWORD` to update or create an administrator account on startup.
- `WP_DEBUG` — Set to `true` to enable WordPress debug mode (`false` by default in production).
- External MySQL/MariaDB (optional): set `DB_ENGINE=mysql`, `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`.
