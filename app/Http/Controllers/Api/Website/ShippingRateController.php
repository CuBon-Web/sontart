<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use App\Library\ShippingQuote;
use Illuminate\Http\Request;

class ShippingRateController extends Controller
{
    public function show()
    {
        return response()->json([
            'message' => 'success',
            'data' => ShippingQuote::adminRows(),
        ], 200);
    }

    public function save(Request $request)
    {
        $fees = [];
        foreach (($request->input('rates') ?: []) as $row) {
            if (!is_array($row) || empty($row['zone'])) {
                continue;
            }
            $fees[$row['zone']] = $row['fee'] ?? 0;
        }

        return response()->json([
            'message' => 'success',
            'data' => ShippingQuote::saveRates($fees),
        ], 200);
    }
}
