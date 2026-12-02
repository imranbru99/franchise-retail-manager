# Lanternlane

Taipei is where Lanternlane put Franchise Retail Manager. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Lanternlane](docs/screenshots/dashboard.svg)

Franchise Retail Manager is the retail desk Lanternlane runs in Taipei, Taiwan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TWD. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanternlane
- Admin at `/admin` with a dashboard that counts every book in TWD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0038`
- Three roles: owner, lead, and floor
- Sample rows that name Lanternlane and are not the rows of another app
- Chat on the public site
- Taiwan profile: TWD, VAT 5%, timezone Asia/Taipei, locale zh_TW, address 138 Zhongxiao East Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanternlane uses Franchise Retail Manager to keep the day's work in Taipei: the main record, the people who pay, the money in TWD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0038`

This copy is seeded for Taiwan (TWD, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanternlane only.

## Books

### Franchise Retail Manager

Table `b0038_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Franchise Retail Manager record 1 · Hana Kim · Lanternlane · 762.00
- Franchise Retail Manager record 2 · Kenji Park · Lanternlane · 786.00
- Franchise Retail Manager record 3 · Mei Kim · Lanternlane · 810.00
- Franchise Retail Manager record 4 · Sora Park · Lanternlane · 834.00

### Accounts · Franchise Retail Manager

Table `b0038_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Account note** (`account_note`, text)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Franchise Retail Manager party 1 · Minh Kim · Lanternlane · 773.00
- Franchise Retail Manager party 2 · Aya Park · Lanternlane · 797.00
- Franchise Retail Manager party 3 · Wei Kim · Lanternlane · 821.00
- Franchise Retail Manager party 4 · Haruto Park · Lanternlane · 845.00

### Money · Lanternlane

Table `b0038_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Franchise Retail Manager cash 1 · Linh Kim · Lanternlane · 784.00
- Franchise Retail Manager cash 2 · Jiwoo Park · Lanternlane · 808.00
- Franchise Retail Manager cash 3 · An Kim · Lanternlane · 832.00
- Franchise Retail Manager cash 4 · Riku Park · Lanternlane · 856.00

### Crew · Taipei

Table `b0038_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Franchise Retail Manager crew 1 · Hana Kim Lanternlane · Lanternlane · 795.00
- Franchise Retail Manager crew 2 · Kenji Park Lanternlane · Lanternlane · 819.00
- Franchise Retail Manager crew 3 · Mei Kim Lanternlane · Lanternlane · 843.00
- Franchise Retail Manager crew 4 · Sora Park Lanternlane · Lanternlane · 867.00

### Suppliers · Franchise Retail Manager

Table `b0038_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Franchise Retail Manager supply 1 · Minh Kim Lanternlane · Lanternlane · 806.00
- Franchise Retail Manager supply 2 · Aya Park Lanternlane · Lanternlane · 830.00
- Franchise Retail Manager supply 3 · Wei Kim Lanternlane · Lanternlane · 854.00
- Franchise Retail Manager supply 4 · Haruto Park Lanternlane · Lanternlane · 878.00

### Diary · Lanternlane

Table `b0038_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Franchise Retail Manager diary 1 · Linh Kim Lanternlane · Lanternlane · 817.00
- Franchise Retail Manager diary 2 · Jiwoo Park Lanternlane · Lanternlane · 841.00
- Franchise Retail Manager diary 3 · An Kim Lanternlane · Lanternlane · 865.00
- Franchise Retail Manager diary 4 · Riku Park Lanternlane · Lanternlane · 889.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanternlane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Lanternlane | manager@franchise-retail-manager.test | password | Money, crew, and suppliers |
| Kenji Park Lanternlane | staff@franchise-retail-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Franchise Retail Manager**. The first sample already there is “Franchise Retail Manager record 1 · Hana Kim · Lanternlane”.
3. The lead checks **Money · Lanternlane** and marks what was paid.
4. Crew changes go on **Crew · Taipei**. Supplier changes go on **Suppliers · Franchise Retail Manager**.
5. The day closes with a line on **Diary · Lanternlane**.
6. Settings is where the owner changes the logo, the Taiwan tax, or the TWD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanternlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanternlane uses it for the desk assistant: draft a reply, summarize **Diary · Lanternlane**, or turn a retail note into a customer message in the language of Taiwan.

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

Lanternlane uses it when a TWD document has to print in the script Taipei actually uses. An invoice prefix `LANT-0038`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Franchise Retail Manager stay readable in the local script. A post, a knowledge article, or a record title from **Franchise Retail Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanternlane in Taipei
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in TWD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Taiwan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

