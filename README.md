# Acme Tech Blog

A fast, SEO-friendly tech blog and company website built with **Laravel 13 (Blade, server-side rendered)**, **MySQL** and a **Filament 5** admin panel. Styled with Tailwind CSS 4 and Alpine.js.

> "Acme Tech" is a placeholder brand. Change the name, logo, colours and contact details to your own (see [Customise](#customise)).

## Features

**Public website**
- Home page with Featured, Trending and Latest articles
- All-articles page with category filter, search and pagination; category and tag pages
- Article page: table of contents, code highlighting, reading time, share buttons, related posts, comments
- About page with contact form, Services page, Products page (each can be switched off from the admin)
- Newsletter sign-up with email confirmation (double opt-in)
- Dark mode, responsive layout, accessible markup
- SEO: meta tags, Open Graph/Twitter cards, JSON-LD structured data, `sitemap.xml`, RSS feed, `robots.txt`

**Admin panel (`/admin`)**
- Rich-text editor (headings, code blocks, tables, inline images), cover images, categories, tags
- Draft / publish / schedule, Featured and Trending switches, per-article SEO fields
- Comment moderation, contact inbox, newsletter subscribers (CSV export)
- Services and Products management, site settings (contact details, social links, hide/show pages)
- Dashboard stats; two-factor authentication (required in production)

## Requirements

- PHP **8.3** with extensions: `mbstring`, `intl`, `bcmath`, `pdo_mysql`, `gd`, `zip`, `xml`, `curl`, `fileinfo`
- [Composer](https://getcomposer.org) 2
- Node.js **20+** and npm
- **MySQL 8** or MariaDB 10.6+ (a MySQL full-text index is used, so SQLite is not supported)

## Quick start (local)

```bash
# 1. Get the code
git clone <your-repo-url> acme-tech-blog
cd acme-tech-blog

# 2. Install dependencies
composer install
npm install

# 3. Environment file and app key
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

4. Create an empty MySQL database (for example `acme_blog`), then edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=acme_blog
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password
```

5. Create the tables, add demo content and link the uploads folder:

```bash
php artisan migrate --seed
php artisan storage:link
```

6. Build the assets and start the server:

```bash
npm run build
php artisan serve
```

Open **http://localhost:8000**. The admin panel is at **http://localhost:8000/admin**.

**Local demo login** (only created when `APP_ENV=local`):

| Email | Password |
| --- | --- |
| `admin@example.test` | `password` |

Never use this account in production.

While developing the front end you can run `npm run dev` instead of `npm run build` (hot reload). If you stop it, delete `public/hot`, otherwise pages will try to load assets from the stopped dev server and look unstyled.

### Emails locally

`.env.example` sets `MAIL_MAILER=log`, so contact-form and newsletter emails are written to `storage/logs/laravel.log` instead of being sent.

## Customise

| What | Where |
| --- | --- |
| Site name, tagline, contact details, social links, About text | Admin → **Site settings** (defaults come from `database/seeders/DatabaseSeeder.php`) |
| Show / hide the Services and Products pages | Admin → **Site settings** → Page visibility |
| Logo (header) | `resources/views/components/logo.blade.php` |
| Logo and favicon files, share image | `public/images/logo.svg`, `public/favicon.svg`, `public/images/og-default.png` |
| Colours and fonts | `resources/css/app.css` (`@theme` block) and `vite.config.js` |
| Menu and footer | `resources/views/components/layouts/app.blade.php` |

Rebuild assets with `npm run build` after changing CSS or JavaScript.

## Deploy to a live website

Any host with PHP 8.3 and MySQL works (a VPS or shared hosting with cPanel).

1. **Server setup:** create a MySQL database and a dedicated user (not root).
2. **Upload the code.** On a VPS, `git clone` it. On shared hosting, put the project *above* the web root and make the `public/` folder the document root (or copy `public/` into `public_html` and edit the two paths in `index.php`).
3. **Environment:** copy `.env.production.example` to `.env`, fill in every `<placeholder>` (domain, database, SMTP mail account), then:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
npm ci && npm run build            # or build on your PC and upload public/build
php artisan migrate --force
php artisan storage:link
```

4. **Create the admin account** (never use the demo account in production):

```bash
php artisan make:filament-user
```

Use a unique password of 16+ characters. On first login the panel requires two-factor authentication (an authenticator app); save the recovery codes.

5. **Optional starter content:** `php artisan db:seed --force`, then edit or delete the demo posts in the admin.
6. **Speed up:**

```bash
php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan event:cache
php artisan filament:optimize
```

7. **HTTPS:** enable a free certificate (Let's Encrypt/AutoSSL) and redirect HTTP to HTTPS.
8. **After going live:** submit `https://your-domain/sitemap.xml` to Google Search Console, set up daily database backups, and keep `APP_DEBUG=false`.

Keep your `APP_KEY` safe. Admin 2FA secrets are encrypted with it, so losing or changing it forces every admin to re-enrol.

### Automatic deploys (optional)

`.github/workflows/deploy-prod.yml` builds the site and uploads it over FTPS when you push to the `acme-prod` branch. It needs these in **GitHub → Settings → Secrets and variables → Actions**:

| Name | Kind |
| --- | --- |
| `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD` | Secret |
| `APP_KEY`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `MAIL_USERNAME`, `MAIL_PASSWORD` | Secret |
| `APP_URL`, `MAIL_HOST` | Variable |

The workflow runs on a self-hosted Windows runner; adapt `runs-on` if you use a different runner. Never commit real credentials to the repository.

## Security notes

- There is no public registration; every account is an admin.
- Contact form, comments and newsletter are rate-limited, use a honeypot field, and comments are moderated.
- Security headers (HSTS on HTTPS, X-Frame-Options, etc.) are added by `app/Http/Middleware/SecurityHeaders.php`.
- Never commit `.env`. It is already in `.gitignore`.

## Project layout

```
app/Filament/        Admin panel (resources, pages, widgets)
app/Http/            Controllers and middleware
app/Models/          Post, Category, Tag, Comment, Product, Service, Setting ...
database/            Migrations and demo seeder
resources/views/     Blade templates (components/, blog/, pages/)
resources/css, js/   Tailwind and Alpine entry files
routes/web.php       Public routes
```

## Troubleshooting

- **Page has no styling / huge icons:** delete `public/hot` and run `npm run build`.
- **Images not showing:** run `php artisan storage:link`.
- **500 error after changing `.env`:** run `php artisan config:clear`.
- **Cannot log in to `/admin` in production:** create an account with `php artisan make:filament-user`; the demo account only exists in local mode.

## License

Add a license of your choice (for example MIT) before publishing, and put it in a `LICENSE` file.
