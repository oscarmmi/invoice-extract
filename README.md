# Invoice Extract Desk

Invoice Extract Desk is a small Laravel + Vue demo for turning pasted invoice text into structured fields that a person can review. It extracts vendor, invoice number, issue date, currency, total, and line items; then validates required fields and the numeric total before showing a JSON payload.

The four bundled Harbor Desk samples are fictional. The demo does not send email or process payments.

## Architecture

```mermaid
flowchart LR
    A[Invoice text] --> B[InvoiceExtractor]
    B --> C[LlmClient]
    C --> D{Gemini API key?}
    D -->|Yes| E[GeminiLlmClient · 12s timeout]
    D -->|No| F[FakeLlmClient · local]
    E --> G[Schema validation]
    F --> G
    G --> H[ExtractRun + InvoicePayload]
    H --> I[Field preview + JSON]
    G --> J[Needs review errors]
```

`App\Services\Invoice\InvoiceExtractor` depends only on the `App\Services\Llm\LlmClient` interface. `GeminiLlmClient` is selected when `GEMINI_API_KEY` is present. Without a key, a deterministic local fake parses the included sample format, so the app and demo flow work offline. The same fake is used explicitly in the Pest feature tests.

## Run locally (no API key needed)

Requirements: PHP 8.3+, Composer, Node.js 22+, and npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
```

Start the Laravel server and Vite in separate terminals:

```bash
php artisan serve
npm run dev
```

Visit `http://127.0.0.1:8000`. The seeded Harbor Desk invoices appear in the left panel; select one and choose **Extract invoice**. No demo login or external credentials are needed.

The local fake understands the sample's labeled text fields and line-item rows. To enable Gemini extraction for arbitrary invoice text, put a Google Gemini API key in `.env`:

```dotenv
GEMINI_API_KEY=your-key
GEMINI_MODEL=gemini-2.0-flash
```

Gemini requests have a 12-second timeout. If the provider fails or returns unusable output, the run is saved as `needs_review` with a user-facing message rather than failing the page.

## Data model

- `InvoiceSample`: title and source invoice text for the demo samples.
- `ExtractRun`: original text and `complete` / `needs_review` status.
- `InvoicePayload`: extracted fields, JSON line items, validation state, and errors.

The required fields are vendor, invoice number, issue date, currency, and a non-negative numeric total. Missing or invalid values make a run reviewable rather than silently accepted.

## Tests and checks

```bash
php artisan test
composer lint:check
composer types:check
npm run check
npm run types:check
npm run build
```

Pest covers a complete invoice extraction (including vendor and total), a missing-total review case, the default fake-client binding, and an unauthenticated guest POST. Feature tests use the deterministic fake and never make a network request.
