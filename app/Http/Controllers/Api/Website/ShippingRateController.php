<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use App\Library\ShippingQuote;
use App\models\website\ShippingContinent;
use App\models\website\ShippingCountry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function continents()
    {
        $rows = ShippingContinent::withCount('countries')->orderBy('sort')->orderBy('id')->get();

        return response()->json([
            'message' => 'success',
            'data' => $rows,
        ], 200);
    }

    public function saveContinent(Request $request)
    {
        $id = (int) $request->input('id');
        $request->validate([
            'name' => 'required|string|max:120',
            'fee' => 'required|integer|min:0',
        ]);

        $row = $id > 0 ? ShippingContinent::findOrFail($id) : new ShippingContinent();
        if (!$row->exists) {
            $row->is_fallback = 0;
            $row->sort = (int) ShippingContinent::max('sort') + 1;
        }
        $row->name = trim($request->input('name'));
        $row->fee = max(0, (int) $request->input('fee'));
        $row->save();

        return response()->json([
            'message' => 'success',
            'data' => $row,
        ], 200);
    }

    public function deleteContinent($id)
    {
        $row = ShippingContinent::withCount('countries')->findOrFail($id);
        if ((int) $row->is_fallback === 1) {
            return response()->json(['message' => 'Không xóa được mức phí dùng khi chưa chọn quốc gia'], 422);
        }
        if ((int) $row->countries_count > 0) {
            return response()->json(['message' => 'Hãy chuyển hoặc xóa quốc gia thuộc châu lục này trước'], 422);
        }
        $row->delete();

        return response()->json(['message' => 'success'], 200);
    }

    public function countries()
    {
        $rows = ShippingCountry::with('continent')->orderBy('name')->get()->map(function ($row) {
            return [
                'id' => $row->id,
                'code' => $row->code,
                'name' => $row->name,
                'continent_id' => $row->continent_id,
                'continent' => optional($row->continent)->name ?: '',
            ];
        })->values();

        return response()->json([
            'message' => 'success',
            'data' => $rows,
        ], 200);
    }

    public function saveCountry(Request $request)
    {
        $id = (int) $request->input('id');
        $code = strtoupper(trim((string) $request->input('code')));
        $request->merge(['code' => $code]);
        $request->validate([
            'name' => 'required|string|max:160',
            'code' => [
                'required',
                'string',
                'max:8',
                'regex:/^[A-Z0-9]+$/',
                Rule::unique('shipping_countries', 'code')->ignore($id),
            ],
            'continent_id' => 'required|integer|exists:shipping_continents,id',
        ]);

        $row = $id > 0 ? ShippingCountry::findOrFail($id) : new ShippingCountry();
        $row->code = $code;
        $row->name = trim($request->input('name'));
        $row->continent_id = (int) $request->input('continent_id');
        $row->save();

        return response()->json([
            'message' => 'success',
            'data' => $row,
        ], 200);
    }

    public function deleteCountry($id)
    {
        ShippingCountry::findOrFail($id)->delete();

        return response()->json(['message' => 'success'], 200);
    }
}
