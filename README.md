# Pharmacy Management System

Professional pharmacy ERP and POS — converted from the Sanitry / SalePro Laravel stack. Retail pharmacies, medical stores, and distributors (Pakistan-ready defaults: PKR, `Asia/Karachi`).

## Requirements

- PHP 8.2+
- MySQL
- Composer

## Local setup (Laragon)

This project is configured for **http://pharmacy.test** and database **`pharmacy`**. See [LARAGON.md](LARAGON.md) for virtual host and hosts-file steps.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure `.env` database (default: `DB_DATABASE=pharmacy`, user `root`, empty password).

### Database migration (safe upgrade)

**Does not drop or truncate existing data.** Adds nullable pharmacy columns and new tables.

```bash
php artisan migrate
```

Optional fresh seed (demo data):

```bash
php artisan migrate --seed
```

Default staff login (seeded): `admin` / `admin`

## Pharmacy features (high level)

- **Medicines** — extended `products` with generic, manufacturer, MRP, dosage form, prescription/controlled flags
- **Batches & FEFO** — enriched `product_batches`; POS picks earliest expiry; server blocks expired/recalled/quarantine sales
- **Expiry management** — 30/60/90 day and expired views
- **Prescriptions** — patients, doctors, verification workflow
- **Dashboard** — live pharmacy KPIs from the database
- **Pakistan settings** — license fields, JazzCash/Easypaisa as manual payment types, configurable regulatory notes

Existing ERP modules (sales, purchases, accounts, HRM, etc.) remain available.

## Documentation

| File | Purpose |
|------|---------|
| `GAP_ANALYSIS.md` | What exists vs what was added |
| `IMPLEMENTATION_PLAN.md` | Phased rollout |
| `DEVELOPMENT_PROGRESS.md` | Current phase status |

## Tests

```bash
php artisan test --filter=BatchGuardTest
```

## Theme

After migration, `general_settings.theme` is set to `pharmacy.css` (medical teal palette via `public/css/custom-pharmacy.css`).

## License

MIT (Laravel framework). Application modules per vendor license.