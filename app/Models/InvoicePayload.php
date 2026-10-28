<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @property int $id */
#[Fillable(['extract_run_id', 'vendor', 'invoice_number', 'issue_date', 'currency', 'total', 'line_items', 'valid', 'errors'])]
class InvoicePayload extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'line_items' => 'array',
            'valid' => 'boolean',
            'errors' => 'array',
            'total' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<ExtractRun, $this> */
    public function extractRun(): BelongsTo
    {
        return $this->belongsTo(ExtractRun::class);
    }
}
