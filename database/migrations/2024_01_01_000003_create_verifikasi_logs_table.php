<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_logs', function (Blueprint $table) {
            $table->id();
            $table->string('nina', 20)->nullable();
            $table->string('query_type')->default('nina'); // nina | qrcode
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Hasil verifikasi SIVIL
            $table->boolean('sivil_valid')->default(false);
            $table->string('sivil_status')->nullable(); // found | not_found | revoked
            $table->json('sivil_data')->nullable();

            // Hasil verifikasi Blockchain
            $table->boolean('blockchain_valid')->default(false);
            $table->string('token_id')->nullable();
            $table->string('owner_address', 42)->nullable();
            $table->boolean('is_non_transferable')->nullable();
            $table->json('blockchain_data')->nullable();

            // Hasil akhir
            $table->boolean('dual_verified')->default(false);
            $table->timestamps();

            $table->index('nina');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_logs');
    }
};
