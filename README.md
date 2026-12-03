# Vividtable

Vividtable in Addis Ababa: For real estate in Addis Ababa, Vividtable uses Review Manager Property instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Vividtable](docs/screenshots/dashboard.svg)

Review Manager Property is the real estate desk Vividtable runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividtable
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0448`
- Three roles: owner, lead, and floor
- Sample rows that name Vividtable and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 548 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividtable uses Review Manager Property to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0448`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividtable only.

## Books

### Review Manager Property

Table `b0448_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Property note** (`property_note`, text)
- **Viewing** (`viewing_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Review Manager Property record 1 · Amara Bello Vividtable · Vividtable · 3752.00
- Review Manager Property record 2 · Chika Diallo Vividtable · Vividtable · 3776.00
- Review Manager Property record 3 · Kwame Bello Vividtable · Vividtable · 3800.00
- Review Manager Property record 4 · Amina Diallo Vividtable · Vividtable · 3824.00

### Accounts · Review Manager Property

Table `b0448_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **Channel** (`channel_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Review Manager Property party 1 · Jelani Bello Vividtable · Vividtable · 3763.00
- Review Manager Property party 2 · Zuri Diallo Vividtable · Vividtable · 3787.00
- Review Manager Property party 3 · Kofi Bello Vividtable · Vividtable · 3811.00
- Review Manager Property party 4 · Ayo Diallo Vividtable · Vividtable · 3835.00

### Money · Vividtable

Table `b0448_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Review Manager Property cash 1 · Imani Bello Vividtable · Vividtable · 3774.00
- Review Manager Property cash 2 · Thabo Diallo Vividtable · Vividtable · 3798.00
- Review Manager Property cash 3 · Nia Bello Vividtable · Vividtable · 3822.00
- Review Manager Property cash 4 · Sefu Diallo Vividtable · Vividtable · 3846.00

### Crew · Addis Ababa

Table `b0448_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Review Manager Property crew 1 · Amara Bello Vividtable · Vividtable · 3785.00
- Review Manager Property crew 2 · Chika Diallo Vividtable · Vividtable · 3809.00
- Review Manager Property crew 3 · Kwame Bello Vividtable · Vividtable · 3833.00
- Review Manager Property crew 4 · Amina Diallo Vividtable · Vividtable · 3857.00

### Suppliers · Review Manager Property

Table `b0448_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Review Manager Property supply 1 · Jelani Bello Vividtable · Vividtable · 3796.00
- Review Manager Property supply 2 · Zuri Diallo Vividtable · Vividtable · 3820.00
- Review Manager Property supply 3 · Kofi Bello Vividtable · Vividtable · 3844.00
- Review Manager Property supply 4 · Ayo Diallo Vividtable · Vividtable · 3868.00

### Diary · Vividtable

Table `b0448_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Review Manager Property diary 1 · Imani Bello Vividtable · Vividtable · 3807.00
- Review Manager Property diary 2 · Thabo Diallo Vividtable · Vividtable · 3831.00
- Review Manager Property diary 3 · Nia Bello Vividtable · Vividtable · 3855.00
- Review Manager Property diary 4 · Sefu Diallo Vividtable · Vividtable · 3879.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividtable Owner | admin@example.com | password | Every book, settings, and users |
| Amara Bello Vividtable | manager@review-manager-property.test | password | Money, crew, and suppliers |
| Chika Diallo Vividtable | staff@review-manager-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Review Manager Property**. The first sample already there is “Review Manager Property record 1 · Amara Bello Vividtable · Vividtable”.
3. The lead checks **Money · Vividtable** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Review Manager Property**.
5. The day closes with a line on **Diary · Vividtable**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividtable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividtable uses it for the desk assistant: draft a reply, summarize **Diary · Vividtable**, or turn a real estate note into a customer message in the language of Ethiopia.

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

Vividtable uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `VIVI-0448`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Review Manager Property stay readable in the local script. A post, a knowledge article, or a record title from **Review Manager Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividtable in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

