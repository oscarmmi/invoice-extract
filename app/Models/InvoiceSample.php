<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** @property int $id */
#[Fillable(['title', 'raw_text'])]
class InvoiceSample extends Model {}
