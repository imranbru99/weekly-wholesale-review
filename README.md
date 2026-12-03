# Willowbarn

Willowbarn's Weekly Wholesale Review is the wholesale record: a customer, a job, a price, and the person who did the work.

![Dashboard of Willowbarn](docs/screenshots/dashboard.svg)

Weekly Wholesale Review is the wholesale desk Willowbarn runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowbarn
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0799`
- Three roles: owner, lead, and floor
- Sample rows that name Willowbarn and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 899 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowbarn uses Weekly Wholesale Review to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0799`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowbarn only.

## Books

### Weekly Wholesale Review

Table `b0799_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Priority** (`priority_band`, select)
- **Approved** (`approved_flag`, bool)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Weekly Wholesale Review record 1 · Elena Costa Willowbarn · Willowbarn · 821.00
- Weekly Wholesale Review record 2 · Jonas Moreau Willowbarn · Willowbarn · 845.00
- Weekly Wholesale Review record 3 · Ines Costa Willowbarn · Willowbarn · 869.00
- Weekly Wholesale Review record 4 · Hugo Moreau Willowbarn · Willowbarn · 893.00

### Accounts · Weekly Wholesale Review

Table `b0799_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Weekly Wholesale Review party 1 · Greta Costa Willowbarn · Willowbarn · 832.00
- Weekly Wholesale Review party 2 · Luca Moreau Willowbarn · Willowbarn · 856.00
- Weekly Wholesale Review party 3 · Freya Costa Willowbarn · Willowbarn · 880.00
- Weekly Wholesale Review party 4 · Mateo Moreau Willowbarn · Willowbarn · 904.00

### Money · Willowbarn

Table `b0799_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Weekly Wholesale Review cash 1 · Clara Costa Willowbarn · Willowbarn · 843.00
- Weekly Wholesale Review cash 2 · Soren Moreau Willowbarn · Willowbarn · 867.00
- Weekly Wholesale Review cash 3 · Petra Costa Willowbarn · Willowbarn · 891.00
- Weekly Wholesale Review cash 4 · Nolan Moreau Willowbarn · Willowbarn · 915.00

### Crew · Madrid

Table `b0799_crew`.

- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Weekly Wholesale Review crew 1 · Elena Costa Willowbarn · Willowbarn · 854.00
- Weekly Wholesale Review crew 2 · Jonas Moreau Willowbarn · Willowbarn · 878.00
- Weekly Wholesale Review crew 3 · Ines Costa Willowbarn · Willowbarn · 902.00
- Weekly Wholesale Review crew 4 · Hugo Moreau Willowbarn · Willowbarn · 926.00

### Suppliers · Weekly Wholesale Review

Table `b0799_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Weekly Wholesale Review supply 1 · Greta Costa Willowbarn · Willowbarn · 865.00
- Weekly Wholesale Review supply 2 · Luca Moreau Willowbarn · Willowbarn · 889.00
- Weekly Wholesale Review supply 3 · Freya Costa Willowbarn · Willowbarn · 913.00
- Weekly Wholesale Review supply 4 · Mateo Moreau Willowbarn · Willowbarn · 937.00

### Diary · Willowbarn

Table `b0799_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Weekly Wholesale Review diary 1 · Clara Costa Willowbarn · Willowbarn · 876.00
- Weekly Wholesale Review diary 2 · Soren Moreau Willowbarn · Willowbarn · 900.00
- Weekly Wholesale Review diary 3 · Petra Costa Willowbarn · Willowbarn · 924.00
- Weekly Wholesale Review diary 4 · Nolan Moreau Willowbarn · Willowbarn · 948.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowbarn Owner | admin@example.com | password | Every book, settings, and users |
| Elena Costa Willowbarn | manager@weekly-wholesale-review.test | password | Money, crew, and suppliers |
| Jonas Moreau Willowbarn | staff@weekly-wholesale-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly Wholesale Review**. The first sample already there is “Weekly Wholesale Review record 1 · Elena Costa Willowbarn · Willowbarn”.
3. The lead checks **Money · Willowbarn** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · Weekly Wholesale Review**.
5. The day closes with a line on **Diary · Willowbarn**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowbarn uses it for the desk assistant: draft a reply, summarize **Diary · Willowbarn**, or turn a wholesale note into a customer message in the language of Spain.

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

Willowbarn uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `WILL-0799`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly Wholesale Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly Wholesale Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowbarn in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

