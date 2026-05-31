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
        schema::table('pengaduan', function (Blueprint $table) {
             $table->foreign('kategori_id')->references('id')->on('kategoripengaduan')->onUpdateCasecade()->onDeleteCaseCade();
            $table->foreign('masyarakat_id')->references('id')->on('users')->onUpdatecaseCade()->onDeleteCasecade();
        });

        schema::table('tanggapan', function (Blueprint $table) {
            $table->foreign('users_id')->references('id')->on('users')->onUpdateCasecade()->onDeleteCasecade();
            $table->foreign('pengaduan_id')->references('id')->on('pengaduan')->onUpdateCasecade()->onDeleteCasecade();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
