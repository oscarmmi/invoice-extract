<?php

namespace App\Http\Controllers;

use App\Models\ExtractRun;
use App\Models\InvoicePayload;
use App\Models\InvoiceSample;
use App\Services\Invoice\InvoiceExtractor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InvoiceExtractionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Desk', [
            'samples' => InvoiceSample::query()->orderBy('id')->get(['id', 'title', 'raw_text']),
        ]);
    }

    public function store(Request $request, InvoiceExtractor $extractor): JsonResponse
    {
        $validated = $request->validate([
            'raw_text' => ['required', 'string', 'min:10', 'max:20000'],
        ]);

        $result = $extractor->extract($validated['raw_text']);
        $run = ExtractRun::query()->create([
            'raw_text' => $validated['raw_text'],
            'status' => $result['valid'] ? 'complete' : 'needs_review',
        ]);
        $payload = InvoicePayload::query()->create([
            'extract_run_id' => $run->id,
            ...$result,
        ]);

        return response()->json([
            'run' => ['id' => $run->id, 'status' => $run->status],
            'payload' => $payload,
        ]);
    }
}
