# Harbormill

For hospitality in Auckland, Harbormill uses Room Inventory instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Harbormill](docs/screenshots/dashboard.svg)

Room Inventory is the hospitality desk Harbormill runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harbormill
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0552`
- Three roles: owner, lead, and floor
- Sample rows that name Harbormill and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 652 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harbormill uses Room Inventory to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0552`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harbormill only.

## Books

### Room Inventory

Table `b0552_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **On hand** (`on_hand`, int)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Room Inventory record 1 · Elena Novak Harbormill · Harbormill · 928.00
- Room Inventory record 2 · Jonas Vogel Harbormill · Harbormill · 952.00
- Room Inventory record 3 · Ines Novak Harbormill · Harbormill · 976.00
- Room Inventory record 4 · Hugo Vogel Harbormill · Harbormill · 1000.00

### Accounts · Room Inventory

Table `b0552_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Room Inventory party 1 · Greta Novak Harbormill · Harbormill · 939.00
- Room Inventory party 2 · Luca Vogel Harbormill · Harbormill · 963.00
- Room Inventory party 3 · Freya Novak Harbormill · Harbormill · 987.00
- Room Inventory party 4 · Mateo Vogel Harbormill · Harbormill · 1011.00

### Money · Harbormill

Table `b0552_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Room Inventory cash 1 · Clara Novak Harbormill · Harbormill · 950.00
- Room Inventory cash 2 · Soren Vogel Harbormill · Harbormill · 974.00
- Room Inventory cash 3 · Petra Novak Harbormill · Harbormill · 998.00
- Room Inventory cash 4 · Nolan Vogel Harbormill · Harbormill · 1022.00

### Crew · Auckland

Table `b0552_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Room Inventory crew 1 · Elena Novak Harbormill · Harbormill · 961.00
- Room Inventory crew 2 · Jonas Vogel Harbormill · Harbormill · 985.00
- Room Inventory crew 3 · Ines Novak Harbormill · Harbormill · 1009.00
- Room Inventory crew 4 · Hugo Vogel Harbormill · Harbormill · 1033.00

### Suppliers · Room Inventory

Table `b0552_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Room Inventory supply 1 · Greta Novak Harbormill · Harbormill · 972.00
- Room Inventory supply 2 · Luca Vogel Harbormill · Harbormill · 996.00
- Room Inventory supply 3 · Freya Novak Harbormill · Harbormill · 1020.00
- Room Inventory supply 4 · Mateo Vogel Harbormill · Harbormill · 1044.00

### Diary · Harbormill

Table `b0552_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Room Inventory diary 1 · Clara Novak Harbormill · Harbormill · 983.00
- Room Inventory diary 2 · Soren Vogel Harbormill · Harbormill · 1007.00
- Room Inventory diary 3 · Petra Novak Harbormill · Harbormill · 1031.00
- Room Inventory diary 4 · Nolan Vogel Harbormill · Harbormill · 1055.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harbormill Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Harbormill | manager@room-inventory.test | password | Money, crew, and suppliers |
| Jonas Vogel Harbormill | staff@room-inventory.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Room Inventory**. The first sample already there is “Room Inventory record 1 · Elena Novak Harbormill · Harbormill”.
3. The lead checks **Money · Harbormill** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Room Inventory**.
5. The day closes with a line on **Diary · Harbormill**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harbormill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harbormill uses it for the desk assistant: draft a reply, summarize **Diary · Harbormill**, or turn a hospitality note into a customer message in the language of New Zealand.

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

Harbormill uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `HARB-0552`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Room Inventory stay readable in the local script. A post, a knowledge article, or a record title from **Room Inventory** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harbormill in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in NZD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for New Zealand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

