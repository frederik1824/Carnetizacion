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
            $table->foreignId('routing_sheet_id')->nullable()->after('payment_id')->constrained()->onDelete('set null');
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
            $table->dropForeign(['routing_sheet_id']);
            $table->dropColumn('routing_sheet_id');
        });
    }
};
