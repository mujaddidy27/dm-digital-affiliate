<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ProductResearchController extends Controller
{
    public function index()
    {
        return view('product-research.index');
    }

    public function research(Request $request)
    {
        $data = $request->validate([
            'keyword' => 'required|string|max:150',
            'platform' => 'required|in:Shopee,TikTok,Tokopedia,Semua Platform',
            'category' => 'nullable|string|max:100',
        ]);

        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (!$apiKey) {
            return back()->withInput()
                ->withErrors(['keyword' => 'Gemini API Key belum dikonfigurasi.']);
        }

        $prompt = "
Anda adalah AI Product Researcher perusahaan DM DIGITAL.

Analisis produk affiliate berdasarkan:
Kata kunci: {$data['keyword']}
Platform: {$data['platform']}
Kategori: " . ($data['category'] ?? 'Bebas') . "

Buat tepat 5 rekomendasi produk.

Kembalikan hanya JSON valid dengan struktur:

{
  \"products\": [
    {
      \"name\": \"Nama produk\",
      \"category\": \"Kategori\",
      \"target_buyer\": \"Target pembeli\",
      \"reason_to_test\": \"Alasan produk layak diuji\",
      \"content_idea\": \"Ide konten promosi\",
      \"potential\": \"Tinggi\"
    }
  ]
}

Ketentuan:
- potential hanya boleh Rendah, Sedang, atau Tinggi.
- Gunakan bahasa Indonesia.
- Jangan mengarang angka penjualan, harga, komisi, atau tren real-time.
- Rekomendasi adalah hipotesis yang perlu divalidasi.
- Jangan sertakan Markdown atau teks di luar JSON.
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
                            'temperature' => 0.7,
                            'maxOutputTokens' => 2500,
                            'responseMimeType' => 'application/json',
                        ],
                    ]
                );

            if (!$response->successful()) {
                \Log::error('Gemini API error', [
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);

                return back()->withInput()
                    ->withErrors([
                        'keyword' => 'Gemini API gagal memproses permintaan.'
                    ]);
            }

            $result = $response->json(
                'candidates.0.content.parts.0.text'
            );

            $decoded = json_decode($result, true);

            if (
                !is_array($decoded) ||
                !isset($decoded['products']) ||
                !is_array($decoded['products']) ||
                count($decoded['products']) === 0
            ) {
                return back()->withInput()
                    ->withErrors([
                        'keyword' => 'Format hasil AI tidak valid. Silakan ulangi riset.'
                    ]);
            }

            return back()
                ->withInput()
                ->with('researchResult', $decoded['products'])
                ->with('researchPlatform', $data['platform']);

        } catch (\Throwable $e) {
            \Log::error('Product Research exception', [
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()
                ->withErrors([
                    'keyword' => 'Terjadi kesalahan saat menghubungi AI.'
                ]);
        }
    }

    public function saveProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'platform' => 'nullable|in:Shopee,TikTok,Tokopedia,Semua Platform',
            'target_buyer' => 'required|string|max:1000',
            'reason_to_test' => 'required|string|max:2000',
            'content_idea' => 'required|string|max:2000',
            'potential' => 'required|in:Rendah,Sedang,Tinggi',
        ]);

        $notes = "Target pembeli: {$data['target_buyer']}\n\n"
            . "Alasan pengujian: {$data['reason_to_test']}\n\n"
            . "Ide konten: {$data['content_idea']}\n\n"
            . "Potensi menurut AI: {$data['potential']}\n\n"
            . "Sumber: AI Product Research DM DIGITAL";

        Product::create([
            'user_id' => Auth::id(),
            'name' => $data['name'],
            'category' => $data['category'] ?? null,
            'platform' => ($data['platform'] === 'Semua Platform')
                ? null
                : ($data['platform'] ?? null),
            'price' => 0,
            'commission_rate' => 0,
            'affiliate_url' => null,
            'image_url' => null,
            'status' => 'draft',
            'notes' => $notes,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk hasil riset AI berhasil disimpan. Silakan lengkapi harga dan link affiliate.');
    }
}
