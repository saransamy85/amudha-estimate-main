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
        if (!Schema::hasTable('material_stock_movements')) {
            Schema::create('material_stock_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_stock_id')
                    ->constrained('material_stocks')
                    ->onDelete('cascade');
                $table->string('movement_type'); // in, out, return, adjustment
                $table->decimal('quantity', 12, 2);
                $table->decimal('previous_stock', 12, 2)->default(0);
                $table->decimal('new_stock', 12, 2)->default(0);
                $table->string('reference_type')->nullable(); // opening, manual, dispatch, return, adjustment
                $table->unsignedBigInteger('reference_id')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->text('remarks')->nullable();
                $table->date('movement_date');
                $table->string('user_name')->nullable();
                $table->timestamps();

                $table->index(['material_stock_id', 'movement_date']);
                $table->index('movement_type');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('material_stock_movements');
    }
};
