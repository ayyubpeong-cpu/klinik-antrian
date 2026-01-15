<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('dokter_id')->constrained()->onDelete('cascade');
            $table->date('tanggal');
            $table->text('keluhan');
            $table->integer('nomor');
            $table->enum('status',['WAITING','CALLED','DONE','CANCELED'])->default('WAITING');
            $table->timestamps();
            $table->unique(['user_id','dokter_id','tanggal']); // prevent double booking
        });
    }

    public function down(): void {
        Schema::dropIfExists('antrians');
    }
};
