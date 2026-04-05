# Accuran Website (PHP App)

A lightweight PHP website for Accuran Global Solutions with public marketing pages, a blog, and a simple admin panel to create and manage blog posts.

## Features

- Marketing pages: Home, Services, About, Contact
- Contact form endpoint with validation
- Blog list and single post pages
- Admin authentication and blog management (create, edit, delete)
- JSON-based data store (no database required)
- XAMPP-friendly routing from a subfolder (`/php-app`)
- Updated branding with Accuran logo assets

## Tech Stack

- PHP 8+
- Apache (XAMPP)
- Tailwind CSS (via CDN)
- Flat-file JSON storage (`data/blog.json`)

## Project Structure

```text
php-app/
├─ app/
│  └─ bootstrap.php          # App bootstrapping, helpers, routing utilities
├─ data/
│  └─ blog.json              # Blog data storage
├─ public/
│  ├─ css/
│  ├─ js/
│  ├─ images/
│  └─ .htaccess              # Public folder rewrite rules
├─ views/
│  ├─ pages/
│  ├─ partials/
│  ├─ layout.php
│  ├─ 404.php
│  └─ error.php
├─ .htaccess                 # Root rewrite rules for clean URLs in /php-app
├─ index.php                 # Main front controller/router
└─ README.md
```

## Requirements

- XAMPP installed
- Apache enabled
- PHP available (XAMPP default: `C:\xampp\php\php.exe`)

## Quick Start (XAMPP)

1. Place this project in:
   - `C:\xampp\htdocs\php-app`
2. Start Apache from XAMPP Control Panel.
3. Open in browser:
   - `http://localhost/php-app`

## Configuration

Optional `.env` file at project root:

```env
APP_ENV=production
PHONE=+94770000000
EMAIL=info@accuran.com.lk
WHATSAPP_PHONE=94770000000
ADMIN_USERNAME=admin
ADMIN_PASSWORD=ChangeThisNow123!
```

Notes:

- If `.env` is missing, the app still runs with defaults.
- Change admin credentials immediately in production.
- `APP_ENV=development` enables detailed error output on error pages.

## Available Routes

Public:

- `GET /`
- `GET /services`
- `GET /about`
- `GET /contact`
- `POST /contact/submit`
- `GET /blog`
- `GET /blog/{slug}`

Admin/Auth:

- `GET /login`
- `POST /login`
- `POST /logout`
- `GET /admin`
- `GET /admin/create`
- `POST /admin/posts`
- `GET /admin/edit/{slug}`
- `POST /admin/posts/{slug}`
- `GET /admin/delete/{slug}`

When running under XAMPP subfolder, use routes prefixed by `/php-app` in the browser:

- Example: `http://localhost/php-app/about`

## Data and Permissions

- Blog posts are saved in `data/blog.json`.
- Ensure Apache/PHP has write permission to `data/blog.json` for create/edit/delete actions.

## Branding Assets

Logo files are stored under:

- `public/images/logo/`

Recommended app assets already included:

- `accuran-logo-cropped-220.png`
- `accuran-logo-cropped-320.png`
- `accuran-logo-cropped-460.png`
- `accuran-logo-64.png` (favicon)
- `accuran-logo-160.png` (touch icon)

## Troubleshooting

- Apache shows 404 on routes like `/php-app/services`:
  - Make sure both `.htaccess` files exist and Apache `mod_rewrite` is enabled.
- PHP command not found in terminal:
  - Use `C:\xampp\php\php.exe` instead of `php`.
- Admin cannot save posts:
  - Verify write permissions for `data/blog.json`.

## Security Notes

- Default admin credentials are only for local setup.
- Set strong credentials in `.env` before deployment.
- Consider adding CSRF protection and rate limiting for production use.

## Future Improvements

- Move from JSON storage to MySQL
- Add CSRF tokens on forms
- Add input auditing/logging for admin actions
- Add test suite for routes and validation

## License

Private/internal project unless you choose to add an explicit license.
