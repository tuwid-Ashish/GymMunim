# GymMunim

A product of [Zarexa](https://zarexa.tech).

Gym management software for Indian gyms: members, plans, fees and invoices, attendance, enquiries, staff and expenses.

## What it uses

PHP 8.4+, Laravel 13, Filament 5 (Livewire), Tailwind CSS 4, Vite. SQLite for local work, MySQL or MariaDB on a server.

PHP extensions: `intl`, `gd`, `fileinfo`, `zip`, `mbstring`, `exif`, plus `pdo_sqlite` or `pdo_mysql`.

## Run it locally

```bash
composer install
npm ci && npm run build
composer run setup        # real gym: empty database, you create the owner account
composer run setup-demo   # development: sample data (erases the database)
php artisan serve
```

Set your database details in `.env` first (`composer run prepare-env` creates it).

## Public live demo

A demo installation shows the product pages at `/`, a one-click demo login and sample data.

1. Set `APP_ENV=production`, `APP_DEBUG=false` and `DEMO_MODE=true` in `.env`.
2. Run `php artisan storage:link` and then `php artisan gymmunim:demo-reset`.
3. Add the Laravel scheduler to cron so the data resets at 3:00 am India time:
   `* * * * * cd /path/to/gymmunim && php artisan schedule:run >> /dev/null 2>&1`
4. Keep a queue worker running: `php artisan queue:work`.

Optional settings:

- `DEMO_CONTACT_WHATSAPP=91XXXXXXXXXX` adds a WhatsApp link to the product pages.
- `DEMO_LEAD_EMAIL=you@example.com` emails you each call request (needs the `MAIL_*` settings).

Call requests are always saved to `storage/leads/requests.csv`. Include that file in your backups.

Product page photos are set in `config/site.php`; screenshots are in `public/images/site/`.

**Never set `DEMO_MODE=true` on a real gym's installation.** The reset erases all data.

## Real gym installations

Use one installation and one database per gym. Leave `DEMO_MODE=false`, run `composer run setup`, then `php artisan optimize`. Cron and the queue worker are needed here too.

## Tests

```bash
composer test
```

## Credits

GymMunim is based on [Gymie](https://github.com/lubusIN/gymie) by [LUBUS](https://lubus.in), used under the [MIT license](LICENSE).
