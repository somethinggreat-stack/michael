# Genius Credit Boutique

Marketing site for [geniuscreditboutique.com](https://geniuscreditboutique.com) — Laravel 10 on PHP 8.1, served from cPanel shared hosting.

## Layout

This repo **is** the web root. Its contents go directly into `public_html/` — the
Laravel application is deliberately inside the web root rather than in a sibling
folder, so `index.php` resolves `vendor/` and `bootstrap/` relative to itself:

```
public_html/
├── index.php          front controller -> ./vendor + ./bootstrap
├── .htaccess          rewrites + denies access to the app directories
├── .env               NOT in git — see .env.example
├── images/            site imagery (referenced via asset())
├── robots.txt, favicon.ico
├── .well-known/       AutoSSL / Let's Encrypt challenges
├── app/ bootstrap/ config/ database/ resources/ routes/ storage/ tests/
├── vendor/            NOT in git — composer install
└── artisan, composer.json, composer.lock
```

Because the framework directories sit in the web root, **`.htaccess` is
load-bearing security**, not just routing. It returns 403 for `app/`,
`bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `storage/`,
`tests/`, `vendor/`, and for dotfiles such as `.env` (with `.well-known/`
explicitly allowed through). If that file is ever lost or overwritten,
`.env` becomes publicly readable. Keep it.

## Pages

All routes are static Blade views — no database queries, no auth. Defined in
[routes/web.php](routes/web.php):

| URL | View |
| --- | --- |
| `/` | `index.blade.php` |
| `/services` | `services.blade.php` |
| `/BusinessLoans` | `Business.blade.php` |
| `/faq` | `faq-new.blade.php` |
| `/team` | `team.blade.php` |
| `/vlog` | `vlog.blade.php` |
| `/FreeDownloads` | `FreeD.blade.php` |
| `/contact` | `contact.blade.php` |

CSS is written inline in each Blade file. Fonts come from Google Fonts and video
from Wistia, both over CDN. **There is no Vite/npm build step** — editing a
`.blade.php` file is the whole workflow.

## Deploying

1. `composer install --no-dev --optimize-autoloader` (vendor/ is not committed)
2. Copy `.env.example` to `.env`, then `php artisan key:generate`
3. Upload the folder contents into `public_html/`
4. Ensure `storage/` and `bootstrap/cache/` are writable (`0755`)

After changing anything in `config/` or `routes/`, clear the caches:

```
php artisan config:clear && php artisan route:clear && php artisan view:clear
```

## Notes

- `APP_DEBUG` must stay `false` in production — debug pages leak config values
  and stack traces.
- `.env` is gitignored. It holds `APP_KEY`, which signs sessions and cookies;
  it must never be committed.
