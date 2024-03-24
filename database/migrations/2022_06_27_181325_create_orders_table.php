<?php

use App\Models\Order;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')->constrained('projects')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('table_id')->constrained('tables');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->foreignId('b2p_id')->nullable();
            $table->smallInteger('total_person')->nullable();
            $table->tinyInteger('payment_type')->nullable();
            $table->string('status')->default(Order::NEW);
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('paid_back_at')->nullable();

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
        Schema::dropIfExists('orders');
    }
};
