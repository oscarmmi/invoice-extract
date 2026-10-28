<?php

namespace Database\Seeders;

use App\Models\InvoiceSample;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        InvoiceSample::query()->delete();

        InvoiceSample::query()->create([
            'title' => 'Northstar Studio — design sprint',
            'raw_text' => <<<'INVOICE'
HARBOR DESK SAMPLE INVOICE
Vendor: Northstar Studio
Invoice Number: NS-2048
Issue Date: 2025-04-08
Currency: USD

Item: Product design sprint | Qty: 2 | Unit: 850.00 | Amount: 1700.00
Item: Prototype review | Qty: 1 | Unit: 420.00 | Amount: 420.00

Subtotal: 2120.00
Total: 2120.00
INVOICE,
        ]);

        InvoiceSample::query()->create([
            'title' => 'Copper Finch Supply — office goods',
            'raw_text' => <<<'INVOICE'
HARBOR DESK SAMPLE INVOICE
Vendor: Copper Finch Supply
Invoice Number: CFS-771
Issue Date: 2025-04-14
Currency: USD

Item: Recycled notebooks | Qty: 12 | Unit: 8.50 | Amount: 102.00
Item: Desk organizers | Qty: 4 | Unit: 24.00 | Amount: 96.00

Total: 198.00
INVOICE,
        ]);

        InvoiceSample::query()->create([
            'title' => 'Juniper Cloudworks — hosting',
            'raw_text' => <<<'INVOICE'
HARBOR DESK SAMPLE INVOICE
Vendor: Juniper Cloudworks
Invoice Number: JC-3092
Issue Date: 2025-05-01
Currency: EUR

Item: Managed hosting | Qty: 1 | Unit: 145.00 | Amount: 145.00
Item: Backup storage | Qty: 3 | Unit: 12.00 | Amount: 36.00

Total: 181.00
INVOICE,
        ]);

        InvoiceSample::query()->create([
            'title' => 'Paper Kite Logistics — total missing',
            'raw_text' => <<<'INVOICE'
HARBOR DESK SAMPLE INVOICE
Vendor: Paper Kite Logistics
Invoice Number: PKL-118
Issue Date: 2025-05-09
Currency: USD

Item: Local delivery | Qty: 3 | Unit: 18.00 | Amount: 54.00
Item: Handling | Qty: 1 | Unit: 9.50 | Amount: 9.50

Subtotal: 63.50
INVOICE,
        ]);
    }
}
