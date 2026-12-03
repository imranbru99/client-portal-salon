# Willowfield

Willowfield keeps Client Portal Salon on one screen so a salon and wellness team in Sao Paulo can see jobs, stock, and cash together.

![Dashboard of Willowfield](docs/screenshots/dashboard.svg)

Client Portal Salon is the salon and wellness desk Willowfield runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowfield
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0699`
- Three roles: owner, lead, and floor
- Sample rows that name Willowfield and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 799 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowfield uses Client Portal Salon to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0699`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowfield only.

## Books

### Client Portal Salon

Table `b0699_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Owner** (`owner_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Client Portal Salon record 1 · Mateo Oliveira Willowfield · Willowfield · 3721.00
- Client Portal Salon record 2 · Sofia Santos Willowfield · Willowfield · 3745.00
- Client Portal Salon record 3 · Camila Oliveira Willowfield · Willowfield · 3769.00
- Client Portal Salon record 4 · Andre Santos Willowfield · Willowfield · 3793.00

### Accounts · Client Portal Salon

Table `b0699_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Client Portal Salon party 1 · Lucia Oliveira Willowfield · Willowfield · 3732.00
- Client Portal Salon party 2 · Diego Santos Willowfield · Willowfield · 3756.00
- Client Portal Salon party 3 · Valentina Oliveira Willowfield · Willowfield · 3780.00
- Client Portal Salon party 4 · Noah Santos Willowfield · Willowfield · 3804.00

### Money · Willowfield

Table `b0699_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Client Portal Salon cash 1 · Isabella Oliveira Willowfield · Willowfield · 3743.00
- Client Portal Salon cash 2 · Leo Santos Willowfield · Willowfield · 3767.00
- Client Portal Salon cash 3 · Maya Oliveira Willowfield · Willowfield · 3791.00
- Client Portal Salon cash 4 · Owen Santos Willowfield · Willowfield · 3815.00

### Crew · Sao Paulo

Table `b0699_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Client Portal Salon crew 1 · Mateo Oliveira Willowfield · Willowfield · 3754.00
- Client Portal Salon crew 2 · Sofia Santos Willowfield · Willowfield · 3778.00
- Client Portal Salon crew 3 · Camila Oliveira Willowfield · Willowfield · 3802.00
- Client Portal Salon crew 4 · Andre Santos Willowfield · Willowfield · 3826.00

### Suppliers · Client Portal Salon

Table `b0699_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Client Portal Salon supply 1 · Lucia Oliveira Willowfield · Willowfield · 3765.00
- Client Portal Salon supply 2 · Diego Santos Willowfield · Willowfield · 3789.00
- Client Portal Salon supply 3 · Valentina Oliveira Willowfield · Willowfield · 3813.00
- Client Portal Salon supply 4 · Noah Santos Willowfield · Willowfield · 3837.00

### Diary · Willowfield

Table `b0699_diary`.

- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Client Portal Salon diary 1 · Isabella Oliveira Willowfield · Willowfield · 3776.00
- Client Portal Salon diary 2 · Leo Santos Willowfield · Willowfield · 3800.00
- Client Portal Salon diary 3 · Maya Oliveira Willowfield · Willowfield · 3824.00
- Client Portal Salon diary 4 · Owen Santos Willowfield · Willowfield · 3848.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowfield Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Oliveira Willowfield | manager@client-portal-salon.test | password | Money, crew, and suppliers |
| Sofia Santos Willowfield | staff@client-portal-salon.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Portal Salon**. The first sample already there is “Client Portal Salon record 1 · Mateo Oliveira Willowfield · Willowfield”.
3. The lead checks **Money · Willowfield** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Client Portal Salon**.
5. The day closes with a line on **Diary · Willowfield**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowfield uses it for the desk assistant: draft a reply, summarize **Diary · Willowfield**, or turn a salon and wellness note into a customer message in the language of Brazil.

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

Willowfield uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `WILL-0699`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Portal Salon stay readable in the local script. A post, a knowledge article, or a record title from **Client Portal Salon** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowfield in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

