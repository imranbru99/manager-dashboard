# Metrowest

Manager Dashboard is the operating desk Metrowest uses in Karachi for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Metrowest](docs/screenshots/dashboard.svg)

Manager Dashboard is the local business desk Metrowest runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Metrowest
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `METR-0969`
- Three roles: owner, lead, and floor
- Sample rows that name Metrowest and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 1069 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Metrowest uses Manager Dashboard to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `METR-0969`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Metrowest only.

## Books

### Manager Dashboard

Table `b0969_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Manager Dashboard record 1 · Amina Begum Metrowest · Metrowest · 4051.00
- Manager Dashboard record 2 · Yusuf Islam Metrowest · Metrowest · 4075.00
- Manager Dashboard record 3 · Noor Begum Metrowest · Metrowest · 4099.00
- Manager Dashboard record 4 · Farid Islam Metrowest · Metrowest · 4123.00

### Accounts · Manager Dashboard

Table `b0969_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Channel** (`channel_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Manager Dashboard party 1 · Hana Begum Metrowest · Metrowest · 4062.00
- Manager Dashboard party 2 · Imran Islam Metrowest · Metrowest · 4086.00
- Manager Dashboard party 3 · Sadia Begum Metrowest · Metrowest · 4110.00
- Manager Dashboard party 4 · Rahim Islam Metrowest · Metrowest · 4134.00

### Money · Metrowest

Table `b0969_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Manager Dashboard cash 1 · Lamia Begum Metrowest · Metrowest · 4073.00
- Manager Dashboard cash 2 · Kabir Islam Metrowest · Metrowest · 4097.00
- Manager Dashboard cash 3 · Nusrat Begum Metrowest · Metrowest · 4121.00
- Manager Dashboard cash 4 · Tariq Islam Metrowest · Metrowest · 4145.00

### Crew · Karachi

Table `b0969_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Manager Dashboard crew 1 · Amina Begum Metrowest · Metrowest · 4084.00
- Manager Dashboard crew 2 · Yusuf Islam Metrowest · Metrowest · 4108.00
- Manager Dashboard crew 3 · Noor Begum Metrowest · Metrowest · 4132.00
- Manager Dashboard crew 4 · Farid Islam Metrowest · Metrowest · 4156.00

### Suppliers · Manager Dashboard

Table `b0969_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Manager Dashboard supply 1 · Hana Begum Metrowest · Metrowest · 4095.00
- Manager Dashboard supply 2 · Imran Islam Metrowest · Metrowest · 4119.00
- Manager Dashboard supply 3 · Sadia Begum Metrowest · Metrowest · 4143.00
- Manager Dashboard supply 4 · Rahim Islam Metrowest · Metrowest · 4167.00

### Diary · Metrowest

Table `b0969_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Manager Dashboard diary 1 · Lamia Begum Metrowest · Metrowest · 4106.00
- Manager Dashboard diary 2 · Kabir Islam Metrowest · Metrowest · 4130.00
- Manager Dashboard diary 3 · Nusrat Begum Metrowest · Metrowest · 4154.00
- Manager Dashboard diary 4 · Tariq Islam Metrowest · Metrowest · 4178.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Metrowest Owner | admin@example.com | password | Every book, settings, and users |
| Amina Begum Metrowest | manager@manager-dashboard.test | password | Money, crew, and suppliers |
| Yusuf Islam Metrowest | staff@manager-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manager Dashboard**. The first sample already there is “Manager Dashboard record 1 · Amina Begum Metrowest · Metrowest”.
3. The lead checks **Money · Metrowest** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Manager Dashboard**.
5. The day closes with a line on **Diary · Metrowest**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Metrowest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Metrowest uses it for the desk assistant: draft a reply, summarize **Diary · Metrowest**, or turn a local business note into a customer message in the language of Pakistan.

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

Metrowest uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `METR-0969`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manager Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Manager Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Metrowest in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

