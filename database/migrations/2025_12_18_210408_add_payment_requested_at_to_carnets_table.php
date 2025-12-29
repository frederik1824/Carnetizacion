<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carnets', function (Blueprint $table) {
            $table->timestamp('payment_requested_at')->nullable()->after('paid_notes');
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
            $table->dropColumn('payment_requested_at');
        });
    }
};
