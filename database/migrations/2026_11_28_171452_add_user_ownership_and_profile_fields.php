<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('address', 255)->nullable()->after('email');
            $table->string('service_center', 100)->nullable()->after('address');
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        Schema::table('bill_line_items', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        $defaultUserId = DB::table('users')->orderBy('id')->value('id');

        if ($defaultUserId) {
            DB::table('bills')->whereNull('user_id')->update(['user_id' => $defaultUserId]);
            DB::table('bill_line_items')->whereNull('user_id')->update(['user_id' => $defaultUserId]);
        }
    }

    public function down(): void
    {
        Schema::table('bill_line_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['address', 'service_center']);
        });
    }
};