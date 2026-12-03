# Brightbarn

Approval Auto at Brightbarn is how a Amsterdam garage opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Brightbarn](docs/screenshots/dashboard.svg)

Approval Auto is the automotive desk Brightbarn runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightbarn
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0756`
- Three roles: owner, lead, and floor
- Sample rows that name Brightbarn and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 856 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightbarn uses Approval Auto to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0756`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightbarn only.

## Books

### Approval Auto

Table `b0756_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Approval Auto record 1 · Elena Rossi Brightbarn · Brightbarn · 4804.00
- Approval Auto record 2 · Jonas Berg Brightbarn · Brightbarn · 4828.00
- Approval Auto record 3 · Ines Rossi Brightbarn · Brightbarn · 52.00
- Approval Auto record 4 · Hugo Berg Brightbarn · Brightbarn · 76.00

### Accounts · Approval Auto

Table `b0756_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Approval Auto party 1 · Greta Rossi Brightbarn · Brightbarn · 4815.00
- Approval Auto party 2 · Luca Berg Brightbarn · Brightbarn · 4839.00
- Approval Auto party 3 · Freya Rossi Brightbarn · Brightbarn · 63.00
- Approval Auto party 4 · Mateo Berg Brightbarn · Brightbarn · 87.00

### Money · Brightbarn

Table `b0756_cash`.

- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Approval Auto cash 1 · Clara Rossi Brightbarn · Brightbarn · 4826.00
- Approval Auto cash 2 · Soren Berg Brightbarn · Brightbarn · 50.00
- Approval Auto cash 3 · Petra Rossi Brightbarn · Brightbarn · 74.00
- Approval Auto cash 4 · Nolan Berg Brightbarn · Brightbarn · 98.00

### Crew · Amsterdam

Table `b0756_crew`.

- **Badge** (`badge_code`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Approval Auto crew 1 · Elena Rossi Brightbarn · Brightbarn · 4837.00
- Approval Auto crew 2 · Jonas Berg Brightbarn · Brightbarn · 61.00
- Approval Auto crew 3 · Ines Rossi Brightbarn · Brightbarn · 85.00
- Approval Auto crew 4 · Hugo Berg Brightbarn · Brightbarn · 109.00

### Suppliers · Approval Auto

Table `b0756_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Approval Auto supply 1 · Greta Rossi Brightbarn · Brightbarn · 48.00
- Approval Auto supply 2 · Luca Berg Brightbarn · Brightbarn · 72.00
- Approval Auto supply 3 · Freya Rossi Brightbarn · Brightbarn · 96.00
- Approval Auto supply 4 · Mateo Berg Brightbarn · Brightbarn · 120.00

### Diary · Brightbarn

Table `b0756_diary`.

- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Approval Auto diary 1 · Clara Rossi Brightbarn · Brightbarn · 59.00
- Approval Auto diary 2 · Soren Berg Brightbarn · Brightbarn · 83.00
- Approval Auto diary 3 · Petra Rossi Brightbarn · Brightbarn · 107.00
- Approval Auto diary 4 · Nolan Berg Brightbarn · Brightbarn · 131.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightbarn Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Brightbarn | manager@approval-auto.test | password | Money, crew, and suppliers |
| Jonas Berg Brightbarn | staff@approval-auto.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Approval Auto**. The first sample already there is “Approval Auto record 1 · Elena Rossi Brightbarn · Brightbarn”.
3. The lead checks **Money · Brightbarn** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Approval Auto**.
5. The day closes with a line on **Diary · Brightbarn**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightbarn uses it for the desk assistant: draft a reply, summarize **Diary · Brightbarn**, or turn a automotive note into a customer message in the language of Netherlands.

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

Brightbarn uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `BRIG-0756`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Approval Auto stay readable in the local script. A post, a knowledge article, or a record title from **Approval Auto** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightbarn in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

