<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('device_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deposit_id')->constrained()->onDelete('cascade');
            $table->text('ecran')->nullable();
            $table->text('coque')->nullable();
            $table->text('arriere')->nullable();
            $table->text('dessous')->nullable();
            $table->text('boutons')->nullable();
            $table->text('port_charge')->nullable();
            $table->string('battery_level')->nullable();
            $table->text('system_password')->nullable();
            $table->text('other_notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('device_conditions');
    }
};