<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('jenis_surat_id')->constrained('jenis_surats');
            $table->string('catatan', 200);
            $table->string('status', 20)->default('menunggu');
            $table->string('catatan_admin', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaans');
    }
};
