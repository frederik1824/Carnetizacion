<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
    public function up()
    {
        Schema::table('carnets', function (Blueprint $table) {
            $table->unique('recipient_cedula');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('carnets', function (Blueprint $table) {
            $table->dropUnique(['recipient_cedula']);
        });
    }
};
