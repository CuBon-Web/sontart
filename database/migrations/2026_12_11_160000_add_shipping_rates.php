<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddShippingRates extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('shipping_rates')) {
            Schema::create('shipping_rates', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('zone', 32)->unique();
                $table->string('label');
                $table->unsignedInteger('fee')->default(0);
                $table->timestamps();
            });
        }

        $now = now();
        $rows = [
            ['vn', 'Việt Nam', 30000],
            ['asia', 'Châu Á', 0],
            ['europe', 'Châu Âu', 0],
            ['africa', 'Châu Phi', 0],
            ['north_america', 'Bắc Mỹ', 0],
            ['south_america', 'Nam Mỹ', 0],
            ['oceania', 'Châu Đại Dương', 0],
            ['unknown', 'Chưa xác định', 30000],
        ];
        foreach ($rows as $row) {
            $exists = DB::table('shipping_rates')->where('zone', $row[0])->exists();
            if ($exists) {
                continue;
            }
            DB::table('shipping_rates')->insert([
                'zone' => $row[0],
                'label' => $row[1],
                'fee' => $row[2],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (Schema::hasTable('bill') && !Schema::hasColumn('bill', 'cus_country')) {
            Schema::table('bill', function (Blueprint $table) {
                $table->string('cus_country', 120)->nullable()->after('cus_address');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('shipping_rates');
        if (Schema::hasTable('bill') && Schema::hasColumn('bill', 'cus_country')) {
            Schema::table('bill', function (Blueprint $table) {
                $table->dropColumn('cus_country');
            });
        }
    }
}
