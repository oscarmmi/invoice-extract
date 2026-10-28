<?php

use App\Models\ExtractRun;
use App\Models\InvoicePayload;
use App\Models\InvoiceSample;
use App\Services\Llm\FakeLlmClient;
use App\Services\Llm\LlmClient;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

it('extracts the vendor and numeric total from a complete invoice', function (): void {
    $sample = InvoiceSample::query()->where('title', 'like', '%Northstar%')->firstOrFail();

    $response = $this->postJson(route('extract'), ['raw_text' => $sample->raw_text]);

    $response->assertOk()
        ->assertJsonPath('run.status', 'complete')
        ->assertJsonPath('payload.vendor', 'Northstar Studio')
        ->assertJsonPath('payload.total', '2120.00')
        ->assertJsonPath('payload.valid', true);

    expect(ExtractRun::query()->count())->toBe(1)
        ->and(InvoicePayload::query()->count())->toBe(1);
});

it('marks an invoice without a total as needing review', function (): void {
    $sample = InvoiceSample::query()->where('title', 'like', '%total missing')->firstOrFail();

    $response = $this->postJson(route('extract'), ['raw_text' => $sample->raw_text]);

    $response->assertOk()
        ->assertJsonPath('run.status', 'needs_review')
        ->assertJsonPath('payload.vendor', 'Paper Kite Logistics')
        ->assertJsonPath('payload.total', null)
        ->assertJsonPath('payload.valid', false)
        ->assertJsonPath('payload.errors.0', 'Total is missing or is not a valid number.');
});

it('binds the fake LLM client when Gemini is not configured', function (): void {
    config(['services.gemini.key' => null]);

    expect(app(LlmClient::class))->toBeInstanceOf(FakeLlmClient::class);
});

it('allows a guest to post invoice text and receive a successful response', function (): void {
    $response = $this->postJson(route('extract'), [
        'raw_text' => <<<'INVOICE'
Vendor: Copper Finch Supply
Invoice Number: CFS-771
Issue Date: 2025-04-14
Currency: USD
Item: Recycled notebooks | Qty: 12 | Unit: 8.50 | Amount: 102.00
Total: 102.00
INVOICE,
    ]);

    $response->assertOk()->assertJsonPath('payload.vendor', 'Copper Finch Supply');
});

it('returns a reviewable result when the LLM client throws', function (): void {
    $this->app->instance(LlmClient::class, new class implements LlmClient
    {
        public function extractInvoice(string $rawText): array
        {
            throw new RuntimeException('Provider timeout');
        }
    });

    $this->postJson(route('extract'), ['raw_text' => 'Invoice text long enough to submit.'])
        ->assertOk()
        ->assertJsonPath('run.status', 'needs_review')
        ->assertJsonPath('payload.valid', false)
        ->assertJsonPath('payload.errors.0', 'Extraction could not complete. Check the text and try again.');
});
