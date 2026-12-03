# Brightyard

For construction in Riyadh, Brightyard uses Construction Notification instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Brightyard](docs/screenshots/dashboard.svg)

Construction Notification is the construction desk Brightyard runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightyard
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0256`
- Three roles: owner, lead, and floor
- Sample rows that name Brightyard and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 356 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightyard uses Construction Notification to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0256`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightyard only.

## Books

### Construction Notification

Table `b0256_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Report date** (`report_on`, date)
- **Safe to work** (`safe_to_work`, bool)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Construction Notification record 1 · Omar Qureshi Brightyard · Brightyard · 104.00
- Construction Notification record 2 · Layla Haddad Brightyard · Brightyard · 128.00
- Construction Notification record 3 · Hassan Qureshi Brightyard · Brightyard · 152.00
- Construction Notification record 4 · Yara Haddad Brightyard · Brightyard · 176.00

### Accounts · Construction Notification

Table `b0256_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Construction Notification party 1 · Karim Qureshi Brightyard · Brightyard · 115.00
- Construction Notification party 2 · Hiba Haddad Brightyard · Brightyard · 139.00
- Construction Notification party 3 · Samir Qureshi Brightyard · Brightyard · 163.00
- Construction Notification party 4 · Dina Haddad Brightyard · Brightyard · 187.00

### Money · Brightyard

Table `b0256_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Construction Notification cash 1 · Rashid Qureshi Brightyard · Brightyard · 126.00
- Construction Notification cash 2 · Salma Haddad Brightyard · Brightyard · 150.00
- Construction Notification cash 3 · Farid Qureshi Brightyard · Brightyard · 174.00
- Construction Notification cash 4 · Amira Haddad Brightyard · Brightyard · 198.00

### Crew · Riyadh

Table `b0256_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Construction Notification crew 1 · Omar Qureshi Brightyard · Brightyard · 137.00
- Construction Notification crew 2 · Layla Haddad Brightyard · Brightyard · 161.00
- Construction Notification crew 3 · Hassan Qureshi Brightyard · Brightyard · 185.00
- Construction Notification crew 4 · Yara Haddad Brightyard · Brightyard · 209.00

### Suppliers · Construction Notification

Table `b0256_supply`.

- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Construction Notification supply 1 · Karim Qureshi Brightyard · Brightyard · 148.00
- Construction Notification supply 2 · Hiba Haddad Brightyard · Brightyard · 172.00
- Construction Notification supply 3 · Samir Qureshi Brightyard · Brightyard · 196.00
- Construction Notification supply 4 · Dina Haddad Brightyard · Brightyard · 220.00

### Diary · Brightyard

Table `b0256_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Construction Notification diary 1 · Rashid Qureshi Brightyard · Brightyard · 159.00
- Construction Notification diary 2 · Salma Haddad Brightyard · Brightyard · 183.00
- Construction Notification diary 3 · Farid Qureshi Brightyard · Brightyard · 207.00
- Construction Notification diary 4 · Amira Haddad Brightyard · Brightyard · 231.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightyard Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Brightyard | manager@construction-notification.test | password | Money, crew, and suppliers |
| Layla Haddad Brightyard | staff@construction-notification.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Construction Notification**. The first sample already there is “Construction Notification record 1 · Omar Qureshi Brightyard · Brightyard”.
3. The lead checks **Money · Brightyard** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Construction Notification**.
5. The day closes with a line on **Diary · Brightyard**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightyard uses it for the desk assistant: draft a reply, summarize **Diary · Brightyard**, or turn a construction note into a customer message in the language of Saudi Arabia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Brightyard uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `BRIG-0256`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Construction Notification stay readable in the local script. A post, a knowledge article, or a record title from **Construction Notification** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightyard in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

