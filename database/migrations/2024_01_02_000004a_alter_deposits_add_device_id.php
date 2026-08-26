<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // All columns already added in create_deposits_table migration.
        // This migration is kept for backward compatibility.
    }

    public function down()
    {
        //
    }
};
