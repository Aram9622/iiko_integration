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
        Schema::create('iiko_terminals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('external_uuid');
            $table->string('name');
            $table->tinyInteger('type')->default(0)->comment('1 - main, 2 - reserve, 0 - other');
            $table->boolean('active');
            $table->timestamps();

            $table->index(['project_id', 'external_uuid']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('iiko_terminals');
    }
};