<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extract_runs', function (Blueprint $table): void {
            $table->id();
            $table->longText('raw_text');
            $table->string('status')->default('needs_review');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extract_runs');
    }
};
