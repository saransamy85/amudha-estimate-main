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
        if (Schema::hasTable('material_dispatch_items') && !Schema::hasColumn('material_dispatch_items', 'material_stock_id')) {
            Schema::table('material_dispatch_items', function (Blueprint $table) {
                $table->unsignedBigInteger('material_stock_id')->nullable()->after('dispatch_id');
                $table->index('material_stock_id');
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
        if (Schema::hasTable('material_dispatch_items') && Schema::hasColumn('material_dispatch_items', 'material_stock_id')) {
            Schema::table('material_dispatch_items', function (Blueprint $table) {
                $table->dropIndex(['material_stock_id']);
                $table->dropColumn('material_stock_id');
            });
        }
    }
};
