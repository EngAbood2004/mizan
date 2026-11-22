# Mizan — personal finance dashboard (Laravel + MongoDB, 12 languages)

Income, spending and transfers across several accounts, with a monthly spending limit,
filters, CSV export, dark mode, sign-in, a NoSQL database and a 12-language interface
(including right-to-left for Arabic and Urdu).

This folder holds the application code only. It is copied on top of a fresh Laravel
install (Laravel 11 or newer, PHP 8.2+).

## 1. المتطلبات — Requirements

| What | Notes |
| --- | --- |
| MongoDB server | Local install (MongoDB Community) or a free MongoDB Atlas cluster |
| PHP `mongodb` extension | Windows: download `php_mongodb.dll` for your PHP version from PECL, put it in `php/ext`, add `extension=mongodb` to `php.ini`. Linux/macOS: `pecl install mongodb`. Check with `php -m` (the list must contain `mongodb`). |
| Composer | — |

## 2. التشغيل — Setup

```bash
# مشروع Laravel جديد
composer create-project laravel/laravel mizan
cd mizan

# حزمة MongoDB الرسمية
composer require mongodb/laravel-mongodb

# احذف الـ migrations الافتراضية (خاصة بقواعد SQL)
#   Windows:      del database\migrations\0001_01_01_*
#   Linux/macOS:  rm database/migrations/0001_01_01_*

# انسخ محتويات هذا المجلد فوق المشروع ووافق على الاستبدال
#   (app, bootstrap, config, database, lang, resources, routes)
```

Edit `.env` — change these lines (add the ones that are missing):

```dotenv
DB_CONNECTION=mongodb
MONGODB_URI=mongodb://127.0.0.1:27017
MONGODB_DATABASE=mizan

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

# اختياري
APP_LOCALE=en
MIZAN_CURRENCY="$"
```

For MongoDB Atlas, `MONGODB_URI` is the connection string Atlas gives you
(`mongodb+srv://user:password@cluster.../`).

```bash
php artisan migrate:fresh --seed   # ينشئ الفهارس والبيانات التجريبية
php artisan serve
```

Open http://127.0.0.1:8000 and sign in with **demo@mizan.test** / **password**.

No `npm install` is needed: Tailwind, Alpine.js and Chart.js load from a CDN.

## 3. NoSQL — how the data is stored

Four MongoDB collections: `users`, `accounts`, `categories`, `transactions`.

- Models extend `MongoDB\Laravel\Eloquent\Model`, so the usual Eloquent code
  (`where`, `create`, relations, pagination) runs against MongoDB.
- IDs are MongoDB ObjectIds, handled as strings (`user_id`, `account_id`, …).
- There is no schema and there are no foreign keys. The single migration only creates
  indexes (unique email, unique reference, unique category name per user, lookups).
- What SQL did with foreign keys is done in the models: deleting an account deletes its
  transactions; deleting a category leaves its transactions uncategorised.
- `amount` is stored as a number and `occurred_on` as a real date, so MongoDB can sum
  and sort them.
- Sessions and cache use files, so the project needs no SQL database at all.

## 4. اللغات — Languages

English, العربية, Français, Español, Deutsch, Italiano, Português, Türkçe, Русский,
简体中文, 日本語, اردو.

- The list lives in `config/mizan.php` (`locales`), with the text direction of each.
- Text lives in `lang/<code>.json`. English needs no file: the English sentence is the key.
- `app/Http/Middleware/SetLocale.php` picks the language: the visitor's choice, then the
  language saved on their account, then the browser language.
- The switcher (top of every page) calls `/locale/<code>`, which saves the choice in the
  session and on the user.
- Arabic and Urdu switch the whole layout to right-to-left; amounts stay left-to-right.
- Month names and dates follow the language. Digits stay 0-9.

**Add a 13th language:** add one row to `locales` in `config/mizan.php`, copy
`lang/fr.json` to `lang/<code>.json` and translate the values.

Not translated: Laravel's own validation messages (for example "The name field is
required") appear in English, and the demo data (merchant and category names from the
seeder) is English. New accounts get their default categories in the language in use.

## 5. What is inside

| Path | Purpose |
| --- | --- |
| `routes/web.php` | All routes |
| `app/Models` | `User`, `Account`, `Category`, `Transaction` (MongoDB models) |
| `app/Http/Controllers` | Auth, Dashboard, Transactions (CRUD + CSV), Accounts, Settings, Locale |
| `app/Http/Middleware/SetLocale.php` | Chooses the language and direction |
| `config/database.php`, `bootstrap/providers.php` | MongoDB connection and provider |
| `config/mizan.php` | Currency symbol and language list |
| `database/migrations` | MongoDB indexes |
| `database/seeders/DatabaseSeeder.php` | Demo user with 12 months of data |
| `lang/*.json` | 11 translation files |
| `resources/views` | Blade pages and partials |

## 6. Rules the code follows

- Every query starts from the signed-in user, and edit/delete check ownership.
- `amount` is always positive; `type` (income / expense / transfer) gives the direction.
- Account balance = opening balance + income − expenses − transfers out + transfers in.
  Failed transactions are ignored; pending ones count.
