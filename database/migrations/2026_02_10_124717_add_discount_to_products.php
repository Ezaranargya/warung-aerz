<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('discount_percentage',5,2)->default(0)->after('price')->comment('Persentase diskon (0-100)');
            $table->decimal('discount_amount',15,2)->default(0)->after('discount_percentage')->comment('Jumlah diskon dalam rupiah');
            $table->string('discount_type',20)->default('none')->after('discount_amount')->comment('none, percentage, fixed');
            $table->decimal('final_price',15,2)->nullable()->after('discount_type')->comment('Harga setelah diskon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['discount_percentage','discount_amount','discount_type','final_price']);
        });
    }
};
