<?php

use App\Constants\GlobalConst;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_onboard_screens', function (Blueprint $table) {
            $table->enum("type",[
                GlobalConst::USER,
                GlobalConst::VENDOR,
            ]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_onboard_screens', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
