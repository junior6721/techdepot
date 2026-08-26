<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('fedapay_transaction_id')->nullable()->after('status');
            $table->string('fedapay_reference')->nullable()->after('fedapay_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['fedapay_transaction_id', 'fedapay_reference']);
        });
    }
};
