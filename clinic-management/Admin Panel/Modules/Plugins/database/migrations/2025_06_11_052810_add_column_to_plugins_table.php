<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('plugins', function (Blueprint $table) {
            $table->string('version')->nullable()->after('old_plugin_id');
        });

        // DB::table('plugins')->updateOrInsert(
        //     ['filename' => 'Pharma'], // Unique condition to check
        //     [
        //         'plugin_name'    => 'Pharma',
        //         'description'    => 'Pharma',
        //         'status'         => 1,
        //         'version'        => '1.0.0',
        //         'old_plugin_id'  => null,
        //         'created_at'     => now(),
        //         'updated_at'     => now(),
        //     ]
        // );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plugins', function (Blueprint $table) {
            $table->dropColumn('version');
        });
    }
};
