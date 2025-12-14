<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('productsizes', function (Blueprint $table) {
            if (!Schema::hasColumn('productsizes', 'price')) {
                $table->decimal('price', 10, 2)->default(0)->after('size_id');
            }
            if (!Schema::hasColumn('productsizes', 'stock')) {
                $table->integer('stock')->default(0)->after('price');
            }
        });
    }

    public function down()
    {
        Schema::table('productsizes', function (Blueprint $table) {
            if (Schema::hasColumn('productsizes', 'price')) {
                $table->dropColumn('price');
            }
            if (Schema::hasColumn('productsizes', 'stock')) {
                $table->dropColumn('stock');
            }
        });
    }
};

