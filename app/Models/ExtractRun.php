<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** @property int $id */
#[Fillable(['raw_text', 'status'])]
class ExtractRun extends Model
{
    /** @return HasOne<InvoicePayload, $this> */
    public function payload(): HasOne
    {
        return $this->hasOne(InvoicePayload::class);
    }
}
