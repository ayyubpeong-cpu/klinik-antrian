<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dokters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('poli_id')->constrained()->onDelete('cascade');
            $table->string('schedule_day'); // Contoh: Monday, Tuesday
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('dokters');
    }
};
