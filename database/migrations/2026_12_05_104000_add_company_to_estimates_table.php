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
        if (Schema::hasTable('estimates') && !Schema::hasColumn('estimates', 'company')) {
            Schema::table('estimates', function (Blueprint $table) {
                $table->string('company', 100)->default('Amudha Decors')->after('lead_id');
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
        if (Schema::hasTable('estimates') && Schema::hasColumn('estimates', 'company')) {
            Schema::table('estimates', function (Blueprint $table) {
                $table->dropColumn('company');
            });
        }
    }
};
