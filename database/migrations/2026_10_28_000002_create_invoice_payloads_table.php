<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_payloads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('extract_run_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('vendor')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('issue_date')->nullable();
            $table->string('currency', 3)->nullable();
            $table->decimal('total', 12, 2)->nullable();
            $table->json('line_items');
            $table->boolean('valid')->default(false);
            $table->json('errors');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_payloads');
    }
};
