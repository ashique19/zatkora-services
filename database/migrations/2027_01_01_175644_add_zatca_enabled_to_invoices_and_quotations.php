<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table): void {
            $table->boolean('zatca_enabled')->default(true)->after('status');
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->boolean('zatca_enabled')->default(true)->after('invoice_mode');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table): void {
            $table->dropColumn('zatca_enabled');
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropColumn('zatca_enabled');
        });
    }
};
