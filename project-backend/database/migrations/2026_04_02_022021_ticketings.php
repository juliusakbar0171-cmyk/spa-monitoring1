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
        Schema::create('ticketing', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('umkm_id')->constrained('umkm');
            $table->foreignUuid('bantuan_id')->nullable();
            $table->foreignUuid('surveyor_id')->nullable()->constrained('users');
            $table->foreignUuid('admin_id')->nullable()->constrained('users');
            $table->decimal('nominal_diajukan', 15, 2 );
            $table->integer('tenor_bulan');
            $table->decimal('cicilan_perbulan', 15, 2);
            $table->string('status')->default('pending');
            $table->decimal('omset_aktual', 15, 2)->nullable();
            $table->date('tgl_survey')->nullable();
            $table->date('tgl_pencairan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * 
     */
    public function down(): void
    {
        Schema::dropIfExists('ticketing');
    }
};
