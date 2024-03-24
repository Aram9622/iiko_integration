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
        Schema::create('project_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->unique();
            # --------------------------- #
            $table->integer('sector')->nullable();
            $table->string('signature')->nullable();
            # Ставка НДС
            $table->tinyInteger('tax')->nullable();
            # Система налогообложения
            $table->tinyInteger('taxation_system')->nullable();
            # --------------------------- #
            $table->boolean('show_call_waiter')->default(0);
            # показывается только при наличии ссылки
            $table->boolean('show_tips')->default(0);
            # работает совместно с подключенным тарифом №2 (комиссия с оборота)
            $table->boolean('online_payment')->default(0);
            # только для тарифов с помесячной оплатой
            $table->boolean('online_order')->default(0);
            # для публичных QR-кодов
            $table->boolean('prepayment')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('project_settings');
    }
};
