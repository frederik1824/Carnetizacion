<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carnets', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code')->unique();
            $table->string('recipient_name');
            $table->string('recipient_cedula')->nullable();
            $table->text('recipient_phone')->nullable();
            $table->text('address_full');
            $table->string('sector')->nullable();
            $table->string('city')->nullable();
            $table->integer('carnet_count')->default(1);
            $table->text('notes')->nullable();
            $table->string('status')->default('pending');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carnets');
    }
};
