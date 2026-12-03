# CropShield: Application Crop Monitoring and Screening with Decision Support

CropShield helps the owners and workers of Ja-ron Fish Farm in Solana, Cagayan screen corn and eggplant for possible disease using photos and visible symptoms. It supports care decisions through cited management and prevention guidance, dated observations, photo comparisons, and follow-up plans.

The current prototype is a **responsive Laravel website** for mobile and desktop browsers. It uses Laravel 13, PHP, Blade, Tailwind CSS, Vite, Eloquent, and MySQL. The revised capstone targets a future mobile and desktop application.

## Core feature

Workers record crop photos and symptoms, review a preliminary finding with referenced decision support, and save the case for follow-up. The prototype supports **corn (mais)** and **eggplant (talong)**. Follow-ups record what changed and let users compare the first and latest photos.

## Documentation

- [Documentation index](docs/README.md)
- [Visual demo with screenshots](docs/visual-demo.md)
- [Run the demo locally](docs/demo.md)
- [Technical guide](docs/technical-guide.md)
- [V7 scope and prototype revision (.docx)](docs/CropShield_V7_Scope_and_Prototype_Updates.docx)

## Group members

- Yohann Tomas
- Aaron Pocot

## Roles

| Role | Landing page | Prototype access |
|---|---|---|
| Worker | `/worker` | Submit crop observations; screen photos; save and update own or assigned cases; add follow-ups and print summaries. |
| Owner | `/owner` | Review farm cases; assign workers; record follow-ups and update case plans. |
| Administrator | `/admin` | Create accounts, manage user access, and maintain the disease guidance library. |

Public registration creates a **worker**. Only an authenticated administrator can create owner or admin accounts. Users log out through the account menu. Logged-out users are redirected to `/login`; visiting another role's landing page returns a 403 access page. Shared case routes also check record ownership and assignments on the server. There is no expert verification workflow.

## Setup from a fresh clone

Requirements: **PHP 8.4+**, Composer, MySQL, and **Node.js 20.19+ or 22.12+**. PHP needs the usual Laravel extensions plus GD, Fileinfo, PDO MySQL, and PDO SQLite for the automated test suite. MAMP's matching PHP/MySQL can be used; enter its actual connection settings in your private `.env`.

Create an empty MySQL database named `cropshield_laravel`, then run:

```bash
git clone https://github.com/yoshanbao/cropshield.git
cd cropshield
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your own `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. A Gemini key is optional for the labeled sample demonstration; live screening needs `GEMINI_API_KEY`.

```bash
php artisan migrate --seed
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8001
```

Open **http://127.0.0.1:8001/login**. `npm run build` supplies the compiled assets, so the class demo can run with only the Laravel server. While editing Tailwind classes, run `npm run dev` in a second terminal instead.

All application tables are created through files in `database/migrations/`. `DatabaseSeeder` creates the reference library, synthetic practice cases, and the demo accounts below. `vendor/`, `node_modules/`, compiled assets, and local secrets are excluded from Git.

### Clean-setup rehearsal

The assignment's `migrate:fresh --seed` demonstration must use a **separate demo database**. Set `DB_DATABASE` to that empty demo database in your local environment before running:

```bash
php artisan migrate:fresh --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8001
```

`migrate:fresh` deletes tables in the selected database. Use an empty demo database if you want to rehearse a fresh installation.

## Local demo accounts

Use these practice accounts on your computer with `APP_ENV=local` and `CROPSHIELD_LOCAL_DEMO=true`. See the [demo walkthrough](docs/demo.md) for the corn and eggplant examples.

| Role | Email | Password |
|---|---|---|
| Worker | `worker-1@demo.cropshield.local` | `WorkerDemo123!` |
| Worker 2 | `worker-2@demo.cropshield.local` | `WorkerDemo123!` |
| Owner | `owner@demo.cropshield.local` | `OwnerDemo123!` |
| Admin | `admin@demo.cropshield.local` | `AdminDemo123!` |
