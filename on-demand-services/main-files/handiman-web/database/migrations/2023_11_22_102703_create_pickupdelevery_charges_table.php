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
        Schema::create('pickupdelevery_charges', function (Blueprint $table) {
            $table->id();
            $table->integer('admin_id')->nullable();
            $table->decimal('pickup_fixed_charge',8,2,true)->default(0);
            $table->decimal('pickup_percent_charge',8,2,true)->default(0);
            $table->decimal('delivery_fixed_charge',8,2,true)->default(0);
            $table->decimal('delivery_percent_charge',8,2,true)->default(0);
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
        Schema::dropIfExists('pickupdelevery_charges');
    }
};
