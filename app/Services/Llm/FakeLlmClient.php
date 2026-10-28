<?php

namespace App\Services\Llm;

/** Deterministic local extractor used when Gemini is not configured. */
class FakeLlmClient implements LlmClient
{
    /** @return array<string, mixed> */
    public function extractInvoice(string $rawText): array
    {
        return [
            'vendor' => $this->match('/^\s*Vendor\s*:\s*(.+)$/mi', $rawText),
            'invoice_number' => $this->match('/^\s*Invoice\s*(?:Number|#)\s*:\s*(.+)$/mi', $rawText),
            'issue_date' => $this->match('/^\s*(?:Issue\s*Date|Date)\s*:\s*(.+)$/mi', $rawText),
            'currency' => $this->currency($rawText),
            'total' => $this->amount($rawText),
            'line_items' => $this->lineItems($rawText),
        ];
    }

    private function match(string $pattern, string $rawText): ?string
    {
        if (preg_match($pattern, $rawText, $matches) !== 1) {
            return null;
        }

        return trim($matches[1]);
    }

    private function currency(string $rawText): ?string
    {
        $currency = $this->match('/^\s*Currency\s*:\s*([A-Za-z]{3})\s*$/mi', $rawText);

        if ($currency !== null) {
            return strtoupper($currency);
        }

        return str_contains($rawText, '€') ? 'EUR' : (str_contains($rawText, '$') ? 'USD' : null);
    }

    private function amount(string $rawText): ?string
    {
        $value = $this->match('/^\s*Total\s*:\s*([^\r\n]+)$/mi', $rawText);

        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/[^0-9.\-]/', '', $value);

        return is_string($normalized) && $normalized !== '' ? $normalized : $value;
    }

    /** @return list<array{description: string, quantity: float|null, unit_price: float|null, amount: float|null}> */
    private function lineItems(string $rawText): array
    {
        preg_match_all('/^\s*Item\s*:\s*(.*?)\s*\|\s*Qty\s*:\s*([^|]+)\s*\|\s*Unit\s*:\s*([^|]+)\s*\|\s*Amount\s*:\s*([^\r\n]+)$/mi', $rawText, $rows, PREG_SET_ORDER);

        $items = [];

        foreach ($rows as $row) {
            $items[] = [
                'description' => trim($row[1]),
                'quantity' => is_numeric(trim($row[2])) ? (float) trim($row[2]) : null,
                'unit_price' => is_numeric(trim($row[3])) ? (float) trim($row[3]) : null,
                'amount' => is_numeric(trim($row[4])) ? (float) trim($row[4]) : null,
            ];
        }

        return $items;
    }
}
