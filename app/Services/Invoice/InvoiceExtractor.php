<?php

namespace App\Services\Invoice;

use App\Services\Llm\LlmClient;
use Throwable;

class InvoiceExtractor
{
    public function __construct(private readonly LlmClient $llmClient) {}

    /** @return array{vendor: string|null, invoice_number: string|null, issue_date: string|null, currency: string|null, total: float|null, line_items: list<array<string, mixed>>, valid: bool, errors: list<string>} */
    public function extract(string $rawText): array
    {
        try {
            $candidate = $this->llmClient->extractInvoice($rawText);
        } catch (Throwable) {
            return $this->needsReview('Extraction could not complete. Check the text and try again.');
        }

        $vendor = $this->stringValue($candidate['vendor'] ?? null);
        $invoiceNumber = $this->stringValue($candidate['invoice_number'] ?? null);
        $issueDate = $this->stringValue($candidate['issue_date'] ?? null);
        $currency = $this->stringValue($candidate['currency'] ?? null);
        $totalValue = $candidate['total'] ?? null;
        $total = is_numeric($totalValue) ? (float) $totalValue : null;
        $lineItems = $this->sanitizeLineItems($candidate['line_items'] ?? null);
        $errors = [];

        foreach ([
            'Vendor' => $vendor,
            'Invoice number' => $invoiceNumber,
            'Issue date' => $issueDate,
            'Currency' => $currency,
        ] as $label => $value) {
            if ($value === null) {
                $errors[] = "{$label} is missing.";
            }
        }

        if ($total === null) {
            $errors[] = 'Total is missing or is not a valid number.';
        } elseif ($total < 0) {
            $errors[] = 'Total must be zero or greater.';
            $total = null;
        }

        return [
            'vendor' => $vendor,
            'invoice_number' => $invoiceNumber,
            'issue_date' => $issueDate,
            'currency' => $currency === null ? null : strtoupper($currency),
            'total' => $total,
            'line_items' => $lineItems,
            'valid' => $errors === [],
            'errors' => $errors,
        ];
    }

    /** @return array{vendor: null, invoice_number: null, issue_date: null, currency: null, total: null, line_items: list<array<string, mixed>>, valid: false, errors: list<string>} */
    private function needsReview(string $error): array
    {
        return [
            'vendor' => null,
            'invoice_number' => null,
            'issue_date' => null,
            'currency' => null,
            'total' => null,
            'line_items' => [],
            'valid' => false,
            'errors' => [$error],
        ];
    }

    private function stringValue(mixed $value): ?string
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return null;
        }

        $normalized = trim((string) $value);

        return $normalized === '' ? null : $normalized;
    }

    /** @return list<array<string, mixed>> */
    private function sanitizeLineItems(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $items = [];

        foreach ($value as $item) {
            if (! is_array($item)) {
                continue;
            }

            $items[] = [
                'description' => $this->stringValue($item['description'] ?? null),
                'quantity' => is_numeric($item['quantity'] ?? null) ? (float) $item['quantity'] : null,
                'unit_price' => is_numeric($item['unit_price'] ?? null) ? (float) $item['unit_price'] : null,
                'amount' => is_numeric($item['amount'] ?? null) ? (float) $item['amount'] : null,
            ];
        }

        return $items;
    }
}
