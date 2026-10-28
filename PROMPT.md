Build Invoice Extract Desk in THIS folder: C:\xampp\htdocs\invoice-extract

A recruiter-ready demo that turns pasted invoice text into structured fields with validation.

Laravel 13 + Vue 3 starter kit is already here if present. Reuse it. Do not create a second app inside NewPortfolio.

## Must satisfy

- Models: `InvoiceSample` (title, raw_text), `ExtractRun` (raw_text, status), `InvoicePayload` (extract_run_id, vendor, invoice_number, issue_date, currency, total, line_items json, valid, errors json).
- Seed 4 fictional Harbor Desk invoices (one missing total). English only. No real vendors.
- `App\Services\Invoice\InvoiceExtractor` via `LlmClient`. Validate required fields and numeric total. Timeout 12s. Never 500.
- `FakeLlmClient` in tests and when no `GEMINI_API_KEY`. Optional Gemini when key is set.
- UI: paste or load sample, JSON + field preview, validation errors, never sends mail or charges cards.
- Pest: a complete invoice extracts vendor + total; missing total is needs_review; FakeLlm bound; guest POST 200.
- README mermaid: Invoice text → LLM extract → schema validate → preview. How to run without API key.

## GitHub

- git config user.name "Oscar Munoz" / user.email "oscarxxi@gmail.com"
- Commit: feat: add invoice extract
- Public https://github.com/oscarmmi/invoice-extract
- gh repo edit --description "Extract structured invoice fields from pasted text with schema validation (Laravel + Vue)." --add-topic laravel --add-topic vue --add-topic ai --add-topic php --add-topic nlp
- Stop. Print the URL.

No Impeccable. No Redis. No real invoices.
