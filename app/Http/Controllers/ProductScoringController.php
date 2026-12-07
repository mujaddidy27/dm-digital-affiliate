<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ProductScoringController extends Controller
{
    public function score(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (!$apiKey) {
            return back()->with('error', 'Gemini API Key belum tersedia.');
        }

        $prompt = "
Anda adalah AI Affiliate Product Analyst DM DIGITAL.

Nilai produk berikut:

Nama: {$product->name}
Kategori: {$product->category}
Platform: {$product->platform}
Harga: {$product->price}
Komisi: {$product->commission_rate}%
Catatan riset: {$product->notes}

Berikan penilaian berdasarkan informasi yang tersedia.
Jangan mengarang data penjualan, tren, ulasan, atau harga pasar.

Kembalikan JSON valid saja dengan format:

{
  \"score\": 75,
  \"product_appeal\": 75,
  \"target_market\": 75,
  \"content_opportunity\": 75,
  \"commercial_potential\": 75,
  \"strengths\": [\"Kekuatan produk\"],
  \"risks\": [\"Risiko produk\"],
  \"recommendation\": \"Layak diuji\",
  \"analysis\": \"Penjelasan penilaian produk\"
}

Semua skor harus berupa bilangan bulat 0 sampai 100.

recommendation hanya boleh:
Layak diuji, Perlu evaluasi, atau Tidak direkomendasikan.

Jika informasi tidak cukup, nyatakan keterbatasannya.
";

        try {
            $response = Http::timeout(90)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                    [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt]
                                ]
                            ]
                        ],
                        'generationConfig' => [
                            'temperature' => 0.3,
                            'maxOutputTokens' => 2000,
                            'responseMimeType' => 'application/json',
                        ],
                    ]
                );

            if (!$response->successful()) {
                \Log::error('Gemini Scoring Error', [
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);

                return back()->with(
                    'error',
                    'AI gagal melakukan penilaian. Periksa log Laravel.'
                );
            }

            $text = $response->json(
                'candidates.0.content.parts.0.text'
            );

            $result = json_decode($text, true);

            $valid = is_array($result)
                && isset(
                    $result['score'],
                    $result['product_appeal'],
                    $result['target_market'],
                    $result['content_opportunity'],
                    $result['commercial_potential'],
                    $result['strengths'],
                    $result['risks'],
                    $result['recommendation'],
                    $result['analysis']
                )
                && is_numeric($result['score'])
                && $result['score'] >= 0
                && $result['score'] <= 100
                && in_array($result['recommendation'], [
                    'Layak diuji',
                    'Perlu evaluasi',
                    'Tidak direkomendasikan',
                ]);

            if (!$valid) {
                return back()->with(
                    'error',
                    'Format hasil penilaian AI tidak valid.'
                );
            }

            $product->update([
                'ai_score' => (int) $result['score'],
                'ai_score_analysis' => json_encode(
                    $result,
                    JSON_UNESCAPED_UNICODE
                ),
            ]);

            return back()->with(
                'success',
                'Penilaian AI berhasil disimpan untuk ' . $product->name
            );

        } catch (\Throwable $e) {
            \Log::error('Product Scoring Exception', [
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Terjadi kesalahan ketika melakukan penilaian AI.'
            );
        }
    }
}
