<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'price_min')) {
                $table->decimal('price_min', 10, 2)->nullable()->after('new_price');
            }
            if (! Schema::hasColumn('products', 'price_max')) {
                $table->decimal('price_max', 10, 2)->nullable()->after('price_min');
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'price_min')) {
                $table->dropColumn('price_min');
            }
            if (Schema::hasColumn('products', 'price_max')) {
                $table->dropColumn('price_max');
            }
        });
    }
};
