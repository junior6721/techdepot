<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('technical_notes')) {
            Schema::create('technical_notes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('repair_id')->constrained()->onDelete('cascade');
                $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
                $table->text('content');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('technical_notes');
    }
};
