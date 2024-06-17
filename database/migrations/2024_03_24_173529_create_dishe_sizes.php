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
        Schema::create('dishe_sizes', function (Blueprint $table) {
            $table->id();
            $table->string('external_uuid')->nullable();
            $table->foreignId('dishe_id')->constrained('dishes')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->integer('price');
            $table->unsignedSmallInteger('quantity')->nullable();

            $table->decimal('weight', 12, 2)->nullable();
            $table->decimal('kcal', 12, 2)->nullable();
            $table->decimal('proteins', 12, 2)->nullable();
            $table->decimal('fats', 12, 2)->nullable();
            $table->decimal('carbohydrates', 12, 2)->nullable();

            $table->boolean('is_default')->default(false);
            $table->tinyInteger('order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['external_uuid', 'dishe_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dishe_sizes');
    }
};
