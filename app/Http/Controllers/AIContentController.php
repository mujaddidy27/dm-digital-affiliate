<?php

namespace App\Http\Controllers;


use App\Models\Product;
use App\Models\ProductContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AIContentController extends Controller
{
    public function index(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $contents = $product->contents()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('ai-content.index', compact(
            'product',
            'contents'
        ));
    }

    public function generate(Request $request, Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $data = $request->validate([
            'platform' => 'required|in:TikTok,Instagram,YouTube',
            'tone' => 'required|in:Persuasif,Santai,Profesional,Edukatif',
            'audience' => 'required|string|max:255',
            'content_type' => 'required|in:Video,Caption,Review',
        ]);

        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (!$apiKey) {
            return back()->with('error', 'Gemini API Key belum tersedia.');
        }

        $prompt = "
Anda adalah AI Social Media Marketing Specialist
dari perusahaan DM DIGITAL.

Buat konten affiliate marketing berdasarkan produk:

Nama produk: {$product->name}
Kategori: {$product->category}
Harga: Rp{$product->price}
Komisi: {$product->commission_rate}%

Platform: {$data['platform']}
Gaya bahasa: {$data['tone']}
Target audiens: {$data['audience']}
Jenis konten: {$data['content_type']}

Hasilkan konten dalam bahasa Indonesia.

Kembalikan JSON valid dengan struktur:

{
  \"hook\": \"Kalimat pembuka yang menarik\",
  \"title\": \"Judul konten\",
  \"caption\": \"Caption promosi lengkap\",
  \"hashtags\": [\"hashtag1\", \"hashtag2\"],
  \"video_script\": \"Naskah video atau isi konten\",
  \"call_to_action\": \"Ajakan untuk membeli\"
}

Ketentuan:
- Buat konten yang menarik dan natural.
- Sesuaikan gaya dengan platform.
- Jangan mengarang pengalaman pribadi, testimoni,
  diskon, stok, atau klaim produk.
- Jangan menjamin hasil atau manfaat yang tidak diketahui.
- Jangan menyebut harga atau komisi sebagai fakta promosi
  jika belum diverifikasi.
- Jangan membuat klaim berlebihan.
- Gunakan hashtag yang relevan.
- Kembalikan JSON saja tanpa Markdown.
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
                \Log::error('AI Content Error', [
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);

                return back()->with(
                    'error',
                    'Gemini gagal membuat konten. Periksa log Laravel.'
                );
            }

            $text = $response->json(
                'candidates.0.content.parts.0.text'
            );

            $result = json_decode($text, true);

            if (
                !is_array($result) ||
                !isset(
                    $result['hook'],
                    $result['title'],
                    $result['caption'],
                    $result['hashtags'],
                    $result['video_script'],
                    $result['call_to_action']
                ) ||
                !is_array($result['hashtags']) ||
                !is_string($result['hook']) ||
                !is_string($result['title']) ||
                !is_string($result['caption']) ||
                !is_string($result['video_script']) ||
                !is_string($result['call_to_action'])
            ) {
                return back()->with(
                    'error',
                    'Format konten AI tidak valid. Silakan ulangi.'
                );
            }

            $content = ProductContent::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'platform' => $data['platform'],
                'content_type' => $data['content_type'],
                'hook' => $result['hook'],
                'title' => $result['title'],
                'caption' => $result['caption'],
                'hashtags' => $result['hashtags'],
                'video_script' => $result['video_script'],
                'call_to_action' => $result['call_to_action'],
                'status' => 'draft',
            ]);

            return redirect()
                ->route('ai-content.index', $product)
                ->with('success', 'Konten AI berhasil dibuat dan disimpan.');

        } catch (\Throwable $e) {
            \Log::error('AI Content Exception', [
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Terjadi kesalahan saat membuat konten AI.'
            );
        }
    }


    // MENAMPILKAN HALAMAN EDIT
    public function edit(Product $product, ProductContent $content)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        abort_unless(
            $content->user_id === Auth::id() &&
            $content->product_id === $product->id,
            404
        );

        return view('ai-content.edit', compact(
            'product',
            'content'
        ));
    }

    // MENYIMPAN PERUBAHAN KONTEN
    public function update(
        Request $request,
        Product $product,
        ProductContent $content
    ) {
        abort_unless($product->user_id === Auth::id(), 403);

        abort_unless(
            $content->user_id === Auth::id() &&
            $content->product_id === $product->id,
            404
        );

        $request->merge([
            'hashtags' => collect(
                explode(',', $request->input('hashtags_text', ''))
            )->map(fn ($tag) => trim($tag))
             ->filter()
             ->values()
             ->all(),
        ]);

        $data = $request->validate([
            'platform' => 'required|in:TikTok,Instagram,YouTube',
            'content_type' => 'required|in:Video,Caption,Review',
            'hook' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
            'hashtags' => 'nullable|array',
            'hashtags.*' => 'string|max:100',
            'video_script' => 'nullable|string',
            'call_to_action' => 'nullable|string',
            'status' => 'required|in:draft,review,published',
        ]);

        $content->update($data);

        return redirect()
            ->route('ai-content.index', $product)
            ->with('success', 'Konten berhasil diperbarui.');
    }

    // MENGHAPUS KONTEN
    public function destroy(
        Product $product,
        ProductContent $content
    ) {
        abort_unless($product->user_id === Auth::id(), 403);

        abort_unless(
            $content->user_id === Auth::id() &&
            $content->product_id === $product->id,
            404
        );

        $content->delete();

        return redirect()
            ->route('ai-content.index', $product)
            ->with('success', 'Konten berhasil dihapus.');
    }

}
