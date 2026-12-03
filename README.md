# Keelgate

Open Keelgate when the office in Singapore needs Professional White Label handled beside payroll, vendors, and the week's cash.

![Dashboard of Keelgate](docs/screenshots/dashboard.svg)

Professional White Label is the professional services desk Keelgate runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Keelgate
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KEEL-0637`
- Three roles: owner, lead, and floor
- Sample rows that name Keelgate and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 737 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Keelgate uses Professional White Label to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KEEL-0637`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Keelgate only.

## Books

### Professional White Label

Table `b0637_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Fee** (`fee_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Professional White Label record 1 · Hana Tran Keelgate · Keelgate · 2543.00
- Professional White Label record 2 · Kenji Nguyen Keelgate · Keelgate · 2567.00
- Professional White Label record 3 · Mei Tran Keelgate · Keelgate · 2591.00
- Professional White Label record 4 · Sora Nguyen Keelgate · Keelgate · 2615.00

### Accounts · Professional White Label

Table `b0637_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Professional White Label party 1 · Minh Tran Keelgate · Keelgate · 2554.00
- Professional White Label party 2 · Aya Nguyen Keelgate · Keelgate · 2578.00
- Professional White Label party 3 · Wei Tran Keelgate · Keelgate · 2602.00
- Professional White Label party 4 · Haruto Nguyen Keelgate · Keelgate · 2626.00

### Money · Keelgate

Table `b0637_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional White Label cash 1 · Linh Tran Keelgate · Keelgate · 2565.00
- Professional White Label cash 2 · Jiwoo Nguyen Keelgate · Keelgate · 2589.00
- Professional White Label cash 3 · An Tran Keelgate · Keelgate · 2613.00
- Professional White Label cash 4 · Riku Nguyen Keelgate · Keelgate · 2637.00

### Crew · Singapore

Table `b0637_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Professional White Label crew 1 · Hana Tran Keelgate · Keelgate · 2576.00
- Professional White Label crew 2 · Kenji Nguyen Keelgate · Keelgate · 2600.00
- Professional White Label crew 3 · Mei Tran Keelgate · Keelgate · 2624.00
- Professional White Label crew 4 · Sora Nguyen Keelgate · Keelgate · 2648.00

### Suppliers · Professional White Label

Table `b0637_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional White Label supply 1 · Minh Tran Keelgate · Keelgate · 2587.00
- Professional White Label supply 2 · Aya Nguyen Keelgate · Keelgate · 2611.00
- Professional White Label supply 3 · Wei Tran Keelgate · Keelgate · 2635.00
- Professional White Label supply 4 · Haruto Nguyen Keelgate · Keelgate · 2659.00

### Diary · Keelgate

Table `b0637_diary`.

- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Professional White Label diary 1 · Linh Tran Keelgate · Keelgate · 2598.00
- Professional White Label diary 2 · Jiwoo Nguyen Keelgate · Keelgate · 2622.00
- Professional White Label diary 3 · An Tran Keelgate · Keelgate · 2646.00
- Professional White Label diary 4 · Riku Nguyen Keelgate · Keelgate · 2670.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Keelgate Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tran Keelgate | manager@professional-white-label.test | password | Money, crew, and suppliers |
| Kenji Nguyen Keelgate | staff@professional-white-label.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional White Label**. The first sample already there is “Professional White Label record 1 · Hana Tran Keelgate · Keelgate”.
3. The lead checks **Money · Keelgate** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Professional White Label**.
5. The day closes with a line on **Diary · Keelgate**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Keelgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Keelgate uses it for the desk assistant: draft a reply, summarize **Diary · Keelgate**, or turn a professional services note into a customer message in the language of Singapore.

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

Keelgate uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `KEEL-0637`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional White Label stay readable in the local script. A post, a knowledge article, or a record title from **Professional White Label** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Keelgate in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

