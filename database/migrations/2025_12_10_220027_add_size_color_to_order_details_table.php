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
        Schema::table('order_details', function (Blueprint $table) {
            $table->integer('size_id')->nullable()->after('product_name');
            $table->string('size_name')->nullable()->after('size_id');
            $table->integer('color_id')->nullable()->after('size_name');
            $table->string('color_name')->nullable()->after('color_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn(['size_id', 'size_name', 'color_id', 'color_name']);
        });
    }
};
