<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kategoripengaduan', function (Blueprint $table) {
            $table->renameColumn('namakategori, 100','namakategori');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategoripengaduan', function (Blueprint $table) {
            $table->renameColumn('namakategori','namakategori, 100');
        });
    }
};
