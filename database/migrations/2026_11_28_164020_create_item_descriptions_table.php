<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_descriptions', function (Blueprint $table) {
            $table->string('item_no', 50)->primary();
            $table->string('description', 200);
            $table->string('unit', 10)->default('No');
            $table->decimal('rate_per_unit', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_descriptions');
    }
};