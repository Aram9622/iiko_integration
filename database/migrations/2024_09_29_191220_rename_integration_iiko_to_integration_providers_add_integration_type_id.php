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
        Schema::rename('integration_iiko', 'integration_providers');
        Schema::table('integration_providers', function (Blueprint $table) {
            $table->unsignedBigInteger('integration_type_id')->nullable()->after('id');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */

    public function down()
    {
        Schema::table('integration_providers', function (Blueprint $table) {
            $table->dropColumn('integration_type_id');
        });
        Schema::rename('integration_providers', 'integration_iiko');
    }
};
