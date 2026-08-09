<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sivil_nina_registry', function (Blueprint $table) {
            $table->id();
            $table->string('nina', 20)->unique();
            $table->string('nim', 50);
            $table->string('nama_mahasiswa');
            $table->string('perguruan_tinggi');
            $table->string('program_studi');
            $table->string('jenjang', 20)->default('S1');
            $table->date('tanggal_lulus')->nullable();
            $table->string('status')->default('aktif'); // aktif | direvoke
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('synced_at')->useCurrent();
            $table->timestamps();

            $table->index('nim');
            $table->index('nina');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sivil_nina_registry');
    }
};
