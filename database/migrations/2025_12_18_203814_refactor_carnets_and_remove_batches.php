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
        // Drop batch tables
        Schema::dropIfExists('carnet_dispatch_batch');
        Schema::dropIfExists('dispatch_batches');

        // Update Carnets table
        Schema::table('carnets', function (Blueprint $table) {
            $table->foreignId('messenger_id')->nullable()->after('status')->constrained('messengers');

            // Delivery details
            $table->string('recibido_por')->nullable()->after('delivered_at');
            $table->string('motivo_no_entrega')->nullable()->after('recibido_por');
            $table->text('motivo_detalle')->nullable()->after('motivo_no_entrega');

            // Payment tracking
            $table->boolean('paid')->default(false)->after('carnet_count');
            $table->timestamp('paid_at')->nullable()->after('paid');
            $table->text('paid_notes')->nullable()->after('paid_at');
        });
    }

    public function down()
    {
        Schema::table('carnets', function (Blueprint $table) {
            $table->dropForeign(['messenger_id']);
            $table->dropColumn(['messenger_id', 'recibido_por', 'motivo_no_entrega', 'motivo_detalle', 'paid', 'paid_at', 'paid_notes']);
        });

        // Re-create batch tables (simplified for rollback)
        Schema::create('dispatch_batches', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
