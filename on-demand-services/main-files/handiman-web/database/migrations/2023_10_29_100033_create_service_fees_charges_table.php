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
        Schema::create('service_fees_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->decimal('vendor_fixed_charge',8,2,true)->default(0);
            $table->decimal('vendor_percent_charge',8,2,true)->default(0);
            $table->decimal('user_fixed_charge',8,2,true)->default(0);
            $table->decimal('user_percent_charge',8,2,true)->default(0);
            $table->timestamps();
            $table->foreign('category_id')->references('id')->on('service_categories')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('admin_id')->references('id')->on('admins')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_fees_charges');
    }
};
