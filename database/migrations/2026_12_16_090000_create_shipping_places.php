<?php

use App\Library\ShippingQuote;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateShippingPlaces extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('shipping_continents')) {
            Schema::create('shipping_continents', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name');
                $table->unsignedInteger('fee')->default(0);
                $table->unsignedTinyInteger('is_fallback')->default(0);
                $table->unsignedInteger('sort')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('shipping_countries')) {
            Schema::create('shipping_countries', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('continent_id');
                $table->string('code', 8);
                $table->string('name');
                $table->timestamps();
                $table->unique('code');
                $table->index('continent_id');
            });
        }

        if (DB::table('shipping_continents')->exists()) {
            return;
        }

        $fees = [];
        if (Schema::hasTable('shipping_rates')) {
            foreach (DB::table('shipping_rates')->get() as $row) {
                $fees[$row->zone] = (int) $row->fee;
            }
        }

        $zones = [
            ['vn', 'Việt Nam', 1],
            ['asia', 'Châu Á', 2],
            ['europe', 'Châu Âu', 3],
            ['africa', 'Châu Phi', 4],
            ['north_america', 'Bắc Mỹ', 5],
            ['south_america', 'Nam Mỹ', 6],
            ['oceania', 'Châu Đại Dương', 7],
            ['unknown', 'Chưa xác định', 8],
        ];
        $now = now();
        $ids = [];
        foreach ($zones as $zone) {
            $fee = array_key_exists($zone[0], $fees)
                ? max(0, (int) $fees[$zone[0]])
                : (($zone[0] === 'vn' || $zone[0] === 'unknown') ? 30000 : 0);
            $ids[$zone[0]] = DB::table('shipping_continents')->insertGetId([
                'name' => $zone[1],
                'fee' => $fee,
                'is_fallback' => $zone[0] === 'unknown' ? 1 : 0,
                'sort' => $zone[2],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach (ShippingQuote::catalog() as $row) {
            $zone = $row[2];
            if (!isset($ids[$zone])) {
                continue;
            }
            $code = strtoupper($row[0]);
            $exists = DB::table('shipping_countries')->where('code', $code)->exists();
            if ($exists) {
                continue;
            }
            DB::table('shipping_countries')->insert([
                'continent_id' => $ids[$zone],
                'code' => $code,
                'name' => $row[1],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('shipping_countries');
        Schema::dropIfExists('shipping_continents');
    }
}
