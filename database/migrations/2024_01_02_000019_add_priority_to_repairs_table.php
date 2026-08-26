<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            $table->string('priority')->default('normal')->after('status');
            $table->date('due_date')->nullable()->after('priority');
            $table->string('quality_check')->nullable()->after('due_date');
        });
    }

    public function down(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            $table->dropColumn(['priority', 'due_date', 'quality_check']);
        });
    }
};
