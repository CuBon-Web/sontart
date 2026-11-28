<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use App\models\website\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function createOrUpdate(Request $request)
    {
        $items = $request->items ?? [];
        Faq::truncate();

        foreach ($items as $i => $item) {
            $question = $this->storeText($item['question'] ?? '');
            if ($this->primaryText($item['question'] ?? '') === '') {
                continue;
            }

            Faq::create([
                'question' => $question,
                'answer'   => $this->storeText($item['answer'] ?? ''),
                'sort'     => $item['sort'] ?? $i,
                'status'   => $item['status'] ?? 1,
            ]);
        }

        return response()->json(['message' => 'success'], 200);
    }

    public function list()
    {
        $data = Faq::orderBy('sort')->orderBy('id')->get();

        return response()->json(['data' => $data, 'message' => 'success'], 200);
    }

    private function storeText($value)
    {
        if (is_array($value)) {
            return json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $value;
    }

    private function primaryText($value)
    {
        if (is_array($value)) {
            return trim((string) ($value[0]['content'] ?? ''));
        }

        return trim((string) $value);
    }
}
