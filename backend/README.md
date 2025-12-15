Backend PHP API (backendphp)

Instructions
- Copy DB credentials to the top-level `.env` file (project root) or set env vars.
- Start PHP server for quick testing:

```bash
php -S localhost:8000 -t backendphp
```

API endpoints mirror Node app prefixes: `/admin`, `/product`, `/user`, `/cart`, `/transaction`, `/forgotpassword`, `/updateuser`, `/home`, `/logout`.

Controllers are minimal ports of Node logic; adjust validation and auth as needed.

Composer / dependencies
- Install MongoDB PHP library used by these scripts:

```bash
cd backendphp
composer install
```

If you don't have composer, see https://getcomposer.org/download/.

Notes:
- Middleware helpers are in `backendphp/middleware/auth.php` (use `requireAuth()` / `requireAdmin()`).
