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
        if (!Schema::hasTable('material_stocks')) {
            Schema::create('material_stocks', function (Blueprint $table) {
                $table->id();
                $table->string('item_code')->nullable()->unique();
                $table->string('item_name');
                $table->string('category')->nullable();
                $table->string('unit')->default('Nos');
                $table->decimal('current_stock', 12, 2)->default(0);
                $table->decimal('min_stock_level', 12, 2)->default(0);
                $table->string('location')->nullable()->default('Central Warehouse');
                $table->text('description')->nullable();
                $table->string('created_by')->nullable();
                $table->timestamps();

                $table->index('item_name');
                $table->index('category');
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
        Schema::dropIfExists('material_stocks');
    }
};
