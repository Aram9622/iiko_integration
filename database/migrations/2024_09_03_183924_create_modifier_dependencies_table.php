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
        Schema::create('modifier_dependencies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('modifier_id')->constrained('modifiers')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('dependent_modifier_id')->constrained('modifiers')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedTinyInteger('dependency_type')->comment('1 - required, 2 - incompatible');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('modifier_dependencies');
    }
};
