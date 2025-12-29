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
            $table->string('delivery_type')->nullable()->after('status'); // documented, simple
            $table->decimal('delivery_cost', 8, 2)->default(0)->after('delivery_type');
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
            $table->dropColumn(['delivery_type', 'delivery_cost']);
        });
    }
};
