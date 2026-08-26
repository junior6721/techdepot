<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('device_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('set null');
            $table->string('depot_number')->unique();
            $table->string('status')->default('depose');
            $table->date('date_reception');
            $table->string('etat_reception')->nullable();
            $table->text('probleme_declare')->nullable();
            $table->json('accessoires')->nullable();
            $table->text('diagnostic_notes')->nullable();
            $table->text('repair_notes')->nullable();
            $table->decimal('estimated_cost', 10, 2)->nullable();
            $table->decimal('final_cost', 10, 2)->nullable();
            $table->string('payment_status')->default('unpaid');
            $table->string('quotation_status')->default('pending');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'date_reception']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
