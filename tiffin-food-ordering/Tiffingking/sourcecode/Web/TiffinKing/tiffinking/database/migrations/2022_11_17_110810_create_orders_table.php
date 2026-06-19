<?php

use App\Enums\Ask;
use App\Enums\Status;
use App\Enums\OrderType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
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
            $table->string('order_serial_no')->nullable();
            $table->string('token')->nullable();
            $table->foreignId('user_id')->constrained('users');
            $table->integer('order_area_id')->nullable();
            $table->tinyInteger('order_type')->default(OrderType::DELIVERY);
            $table->timestamp('order_datetime')->default(date('y-m-d h:m:s'));
            $table->bigInteger('payment_method')->default(PaymentGateway::CASH_ON_DELIVERY);
            $table->tinyInteger('payment_status')->default(PaymentStatus::UNPAID);
            $table->tinyInteger('status');
            $table->tinyInteger('active')->default(Status::INACTIVE);
            $table->tinyInteger('pos_payment_method')->nullable();
            $table->string('pos_payment_note', 200)->nullable();
            $table->decimal('pos_received_amount', 19, 6)->nullable()->default(0);
            $table->bigInteger('delivery_boy_id')->nullable();
            $table->text('reason')->nullable();
            $table->string('source')->nullable();
            $table->integer('number_of_days');
            $table->decimal('cart_total', 19, 6);
            $table->decimal('subtotal', 19, 6);
            $table->decimal('discount', 19, 6)->nullable()->default(0);
            $table->decimal('total_tax', 19, 6)->nullable()->default(0);
            $table->decimal('delivery_charge', 19, 6)->nullable()->default(0);
            $table->decimal('total', 19, 6);
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->string('creator_type')->nullable();
            $table->bigInteger('creator_id')->nullable();
            $table->string('editor_type')->nullable();
            $table->bigInteger('editor_id')->nullable();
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
        Schema::dropIfExists('orders');
    }
};
