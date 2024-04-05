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
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('menu_id')->constrained('menus');
            $table->foreignId('category_id')->constrained('categories')->nullable();
            $table->string('name');
            $table->string('description', 1000)->nullable();
            $table->string('photo')->nullable();

            $table->boolean('active')->default(1)->index();
            // TODO: добавить поле количество (по окончании нельзя купить)
            $table->smallInteger('order')->default(0)->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dishes');
    }
};
