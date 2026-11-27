<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class AiService
{
    /**
     * Generate dynamic AI insights based on analytics data.
     *
     * @param array $analyticsData
     * @return array
     */
    public function generateInsights(array $analyticsData): array
    {
        $provider = Setting::get('ai_provider') ?: env('AI_DEFAULT_PROVIDER', 'openrouter');
        
        if ($provider === 'disabled') {
            return [];
        }

        $model = Setting::get('ai_model') ?: env('AI_DEFAULT_MODEL', 'openrouter/free');
        
        // 1. Resolve API Key (Database or Env fallback)
        $apiKey = $this->resolveApiKey($provider);

        if (empty($apiKey)) {
            Log::info("AiService: API Key is not configured for provider [{$provider}]. Falling back to static insights.");
            return [];
        }

        // 2. Build Prompt
        $prompt = $this->buildPrompt($analyticsData);

        try {
            $textResponse = '';

            // 3. Make API Request
            if ($provider === 'openrouter') {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$apiKey}",
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => url('/'),
                    'X-Title' => 'AutoShow Pro',
                ])->timeout(15)->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => $model ?: 'openrouter/free',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7
                ]);

                if ($response->successful()) {
                    $textResponse = $response->json('choices.0.message.content') ?? '';
                } else {
                    Log::error("AiService: OpenRouter request failed. Status: {$response->status()}, Body: {$response->body()}");
                }

            } elseif ($provider === 'deepseek') {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$apiKey}",
                    'Content-Type' => 'application/json',
                ])->timeout(15)->post('https://api.deepseek.com/chat/completions', [
                    'model' => $model ?: 'deepseek-chat',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7
                ]);

                if ($response->successful()) {
                    $textResponse = $response->json('choices.0.message.content') ?? '';
                } else {
                    Log::error("AiService: DeepSeek request failed. Status: {$response->status()}, Body: {$response->body()}");
                }

            } elseif ($provider === 'gemini') {
                $modelName = $model ?: 'gemini-1.5-flash';
                $response = Http::timeout(15)->post("https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7
                    ]
                ]);

                if ($response->successful()) {
                    $textResponse = $response->json('candidates.0.content.parts.0.text') ?? '';
                } else {
                    Log::error("AiService: Gemini request failed. Status: {$response->status()}, Body: {$response->body()}");
                }
            }

            if (empty($textResponse)) {
                return [];
            }

            // 4. Parse JSON Response
            return $this->parseJsonResponse($textResponse);

        } catch (\Exception $e) {
            Log::error('AiService: Error occurred while fetching AI insights: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Build the structured prompt for the AI model.
     *
     * @param array $data
     * @return string
     */
    private function buildPrompt(array $data): string
    {
        $visits = $data['total_visits'] ?? 0;
        $bookings = $data['total_bookings'] ?? 0;
        $convRate = $data['conversion_rate'] ?? 0;

        $peakHourVal = ($data['peak_hour'] === 'Tidak ada data')
            ? 'Belum ada data kunjungan'
            : "{$data['peak_hour']} WIB";

        $trendingCar = ($data['trending_car'] === 'Tidak ada data')
            ? 'Belum ada data kunjungan'
            : $data['trending_car'];

        $daysSinceGallery = $data['days_since_gallery'] ?? null;
        $galleryStatus = is_null($daysSinceGallery)
            ? 'Belum pernah mengunggah foto (Galeri kosong)'
            : "{$daysSinceGallery} hari yang lalu";

        $topRegions = $data['top_regions'] ?? 'Tidak ada data';

        return "Anda adalah AutoShow AI, asisten analis bisnis otomotif profesional yang bertugas menganalisis data performa dealer mobil dan memberikan rekomendasi taktis bagi sales/dealer owner.
Tugas Anda adalah menganalisis data berikut dan memberikan 3 hingga 4 saran pemasaran/penjualan taktis dalam Bahasa Indonesia yang alami, profesional, mudah dipahami, dan relevan dengan industri otomotif.

=== DATA ANALITIK DEALER ===
- Total Kunjungan Website (30 hari terakhir): {$visits}
- Total Pengajuan Test Drive / Booking (30 hari terakhir): {$bookings}
- Rasio Konversi Kunjungan ke Booking: {$convRate}%
- Jam Kunjungan Terramai: {$peakHourVal}
- Mobil Paling Populer (paling sering dilihat minggu ini): {$trendingCar}
- Terakhir Update Galeri Foto: {$galleryStatus}
- Wilayah Asal Pengunjung Terbanyak: {$topRegions}

=== ATURAN PENTING BAHASA & KONTEN ===
1. Gunakan Bahasa Indonesia formal dan profesional yang alami untuk sales mobil (contoh: gunakan istilah seperti 'calon pembeli', 'prospek', 'konversi', 'tipe mobil', 'leads').
2. JANGAN gunakan kata-kata rancu atau hasil terjemahan harfiah dari bahasa asing (seperti: 'mengurangkan pertahanan user', 'penerangan', 'perjalanan berkuat ciri', 'kesempurnaan transaksi').
3. Tulis rekomendasi yang konkret dan realistis. Contoh kalimat yang baik:
   - 'Optimalkan Jam Padat Kunjungan': 'Posting brosur promo atau update foto mobil di media sosial pada pukul {$peakHourVal} untuk menjangkau prospek saat mereka sedang aktif browsing.'
   - 'Fokus Promosi Unit Trending': 'Mobil {$trendingCar} sedang banyak diminati calon pembeli. Buat penawaran diskon khusus atau cicilan ringan untuk tipe ini di Instagram.'
   - 'Segarkan Konten Galeri': 'Update foto unit ready stock di galeri untuk meyakinkan calon pembeli bahwa unit yang mereka cari tersedia.'
   - 'Target Promosi Wilayah': 'Sebagian besar pengunjung Anda berasal dari {$topRegions}. Lakukan pendekatan promosi lokal atau iklan terarah ke area tersebut.'
4. Setiap saran harus terdiri dari 'title' (judul singkat, maks 4 kata) dan 'text' (detail saran konkrit, maks 2 kalimat).

=== FORMAT KELUARAN ===
Anda WAJIB mengembalikan respon dalam format JSON ARRAY murni (tanpa pembungkus markdown ```json, tanpa teks pembuka/penutup).
Struktur objek dalam array:
[
  {
    \"title\": \"Judul Taktis (Maks 4 Kata)\",
    \"text\": \"Penjelasan saran detail dan konkrit (Maks 2 kalimat).\",
    \"icon\": \"heroicon-o-nama-icon-heroicons-v3\", (PILIH ICON YANG SESUAI DARI: heroicon-o-light-bulb, heroicon-o-presentation-chart-line, heroicon-o-camera, heroicon-o-megaphone, heroicon-o-fire, heroicon-o-arrow-trending-up)
    \"color\": \"warna-badge\" (PILIH WARNA SESUAI DARI: success, warning, danger, info, primary, gray)
  }
]
Format keluaran Anda harus valid JSON yang dapat langsung diparsing oleh PHP json_decode.";
    }

    /**
     * Parse the raw AI text response into a structured array.
     *
     * @param string $text
     * @return array
     */
    private function parseJsonResponse(string $text): array
    {
        // Strip markdown codeblock wrappers if they are returned
        $cleaned = trim($text);
        if (preg_match('/\[\s*\{.*\}\s*\]/s', $cleaned, $matches)) {
            $cleaned = $matches[0];
        }

        $decoded = json_decode($cleaned, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            Log::warning('AiService: Failed to parse JSON response from AI. Raw response: ' . $text);
            return [];
        }

        // Validate the structure of each insight
        $validInsights = [];
        foreach ($decoded as $item) {
            if (isset($item['title'], $item['text'])) {
                $validInsights[] = [
                    'title' => (string) $item['title'],
                    'text' => (string) $item['text'],
                    'icon' => (string) ($item['icon'] ?? 'heroicon-o-light-bulb'),
                    'color' => (string) ($item['color'] ?? 'primary'),
                ];
            }
        }

        return $validInsights;
    }

    /**
     * Chat with prospective car buyer using configured AI (Gemini or OpenRouter).
     */
    public function chatWithCustomer(string $message, array $history = []): string
    {
        $provider = Setting::get('ai_provider') ?: env('AI_DEFAULT_PROVIDER', 'gemini');
        $model = Setting::get('ai_model') ?: ($provider === 'gemini' ? 'gemini-1.5-flash' : 'openrouter/free');

        // Resolve API Key
        $apiKey = $this->resolveApiKey($provider);

        // Fetch live cars knowledge
        $cars = \App\Models\Car::where('is_available', true)->get(['name', 'category', 'price', 'variants']);
        $carsSummary = [];
        foreach ($cars as $c) {
            $priceStr = 'Rp ' . number_format($c->price, 0, ',', '.');
            $variantList = [];
            if (!empty($c->variants) && is_array($c->variants)) {
                foreach ($c->variants as $v) {
                    $vPrice = isset($v['price']) ? 'Rp ' . number_format($v['price'], 0, ',', '.') : '';
                    $variantList[] = ($v['name'] ?? '') . ' (' . $vPrice . ')';
                }
            }
            $variantText = !empty($variantList) ? ' [Tipe: ' . implode(', ', $variantList) . ']' : '';
            $carsSummary[] = "- {$c->name} ({$c->category}): Mulai {$priceStr}{$variantText}";
        }
        $inventoryText = implode("\n", $carsSummary);

        // Default or admin-configured system prompt
        $customPrompt = Setting::get('ai_system_prompt');
        $systemPrompt = $customPrompt ?: "Anda adalah Sales Consultant AI resmi dari Hyundai Gowa Surabaya (Nico - 0813-3013-5013). Berikan jawaban yang ramah, profesional, dan meyakinkan tentang spesifikasi mobil, promo OTR Surabaya, estimasi DP dan cicilan kredit, serta arahkan calon pembeli untuk Booking Test Drive atau chat WhatsApp Sales.";

        $fullSystemInstruction = "{$systemPrompt}\n\n=== DAFTAR UNIT & HARGA TERBARU (OTR SURABAYA) ===\n{$inventoryText}\n\n=== ATURAN RESPONS ===\n1. Jawab secara ringkas, jelas, ramah, dan profesional dalam Bahasa Indonesia.\n2. Jika ditanya simulasi kredit: tawarkan estimasi DP mulai 15%-20% dan arahkan ke fitur Simulasi Kredit atau WhatsApp Sales.\n3. Jangan memberikan janji diskon di luar wewenang, arahkan untuk negosiasi terbaik dengan Mas Nico (0813-3013-5013).";

        // If no API Key or provider is disabled, provide intelligent local fallback
        if (empty($apiKey) || $provider === 'disabled') {
            return $this->smartLocalFallbackResponse($message, $cars);
        }

        try {
            if ($provider === 'gemini') {
                $modelName = $model ?: 'gemini-1.5-flash';

                // Format multiturn messages ensuring STRICT ALTERNATION: user -> model -> user -> model -> user
                // 1. Strip redundant user message if history already contains the current message at the end
                $historyClean = $history;
                if (!empty($historyClean)) {
                    $lastItem = end($historyClean);
                    if (($lastItem['role'] ?? '') === 'user' && trim($lastItem['text'] ?? '') === trim($message)) {
                        array_pop($historyClean);
                    }
                }

                $recentHistory = array_slice($historyClean, -8);
                $sanitizedTurns = [];

                foreach ($recentHistory as $h) {
                    $role = (in_array(($h['role'] ?? ''), ['user', 'customer'])) ? 'user' : 'model';
                    $text = trim($h['text'] ?? '');
                    if ($text === '') continue;

                    // Ensure strict alternation (merge consecutive turns with same role)
                    if (!empty($sanitizedTurns) && end($sanitizedTurns)['role'] === $role) {
                        $lastIdx = count($sanitizedTurns) - 1;
                        $sanitizedTurns[$lastIdx]['parts'][0]['text'] .= "\n" . $text;
                    } else {
                        $sanitizedTurns[] = [
                            'role' => $role,
                            'parts' => [['text' => $text]]
                        ];
                    }
                }

                // Gemini multiturn rule: first turn MUST be 'user'
                while (!empty($sanitizedTurns) && $sanitizedTurns[0]['role'] !== 'user') {
                    array_shift($sanitizedTurns);
                }

                // Append the latest user prompt
                if (!empty($sanitizedTurns) && end($sanitizedTurns)['role'] === 'user') {
                    $lastIdx = count($sanitizedTurns) - 1;
                    $sanitizedTurns[$lastIdx]['parts'][0]['text'] = $message;
                } else {
                    $sanitizedTurns[] = [
                        'role' => 'user',
                        'parts' => [['text' => $message]]
                    ];
                }

                $geminiPayload = [
                    'system_instruction' => [
                        'parts' => [['text' => $fullSystemInstruction]]
                    ],
                    'contents' => $sanitizedTurns,
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 600,
                    ]
                ];

                $response = Http::timeout(12)->post("https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key={$apiKey}", $geminiPayload);

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text');
                    if (!empty($text)) {
                        return trim($text);
                    }
                } else {
                    Log::error("AiService Customer Chat Gemini error ({$response->status()}): " . $response->body());
                }

            } elseif ($provider === 'openrouter') {
                $messages = [
                    ['role' => 'system', 'content' => $fullSystemInstruction]
                ];

                $historyClean = $history;
                if (!empty($historyClean)) {
                    $lastItem = end($historyClean);
                    if (($lastItem['role'] ?? '') === 'user' && trim($lastItem['text'] ?? '') === trim($message)) {
                        array_pop($historyClean);
                    }
                }

                $recentHistory = array_slice($historyClean, -8);
                foreach ($recentHistory as $h) {
                    $role = (in_array(($h['role'] ?? ''), ['user', 'customer'])) ? 'user' : 'assistant';
                    $text = trim($h['text'] ?? '');
                    if ($text === '') continue;

                    $messages[] = [
                        'role' => $role,
                        'content' => $text
                    ];
                }
                $messages[] = ['role' => 'user', 'content' => $message];

                $openrouterModel = str_contains($model, '/') ? $model : ($model === 'gemini-1.5-flash' ? 'google/gemini-flash-1.5' : 'openrouter/free');

                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$apiKey}",
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => url('/'),
                    'X-Title' => 'Hyundai Showroom AI',
                ])->timeout(12)->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => $openrouterModel,
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 600
                ]);

                if ($response->successful()) {
                    $text = $response->json('choices.0.message.content');
                    if (!empty($text)) {
                        return trim($text);
                    }
                } else {
                    Log::error("AiService Customer Chat OpenRouter error: " . $response->body());
                }
            }
        } catch (\Exception $e) {
            Log::warning("AiService: Chat API call failed ({$e->getMessage()}), using smart fallback.");
        }

        return $this->smartLocalFallbackResponse($message, $cars);
    }

    /**
     * Resolve API key from database or environment.
     */
    public function resolveApiKey(string $provider): ?string
    {
        $encryptedKey = Setting::get('ai_api_key');
        if (!empty($encryptedKey)) {
            try {
                $decrypted = Crypt::decryptString($encryptedKey);
                if (!empty($decrypted)) {
                    return trim($decrypted);
                }
            } catch (\Exception $e) {
                // Key might be plain text or encrypted with different APP_KEY
            }

            // Fallback for plain-text keys (Gemini AIza..., OpenAI sk-..., or raw token)
            if (str_starts_with($encryptedKey, 'AIza') || str_starts_with($encryptedKey, 'sk-') || strlen($encryptedKey) >= 15) {
                return trim($encryptedKey);
            }
        }

        if ($provider === 'openrouter') return env('OPENROUTER_API_KEY');
        if ($provider === 'gemini') return env('GEMINI_API_KEY');
        if ($provider === 'deepseek') return env('DEEPSEEK_API_KEY');

        return null;
    }

    /**
     * Smart local fallback responses if API key is not configured or network drops.
     */
    private function smartLocalFallbackResponse(string $message, $cars): string
    {
        $msg = strtolower($message);

        // 1. Budget / Rekomendasi Mobil Berdasarkan Harga
        if (str_contains($msg, 'budget') || str_contains($msg, 'rekomendasi') || str_contains($msg, 'kisaran') || str_contains($msg, 'dana') || str_contains($msg, 'harga')) {
            if (str_contains($msg, '300') || str_contains($msg, 'tiga ratus')) {
                return "Untuk budget **300 jutaan**, rekomendasi terbaik kami adalah:\n\n" .
                    "1. **Hyundai Creta** (Mulai Rp 299jt - 312jt-an OTR Surabaya): Compact SUV modern paling stylish dengan fitur Panoramic Sunroof, audio BOSE, dan Hyundai Bluelink.\n" .
                    "2. **Hyundai Stargazer** (Mulai Rp 245jt - 262jt-an OTR Surabaya): MPV keluarga paling nyaman di kelasnya dengan Captain Seat, kabin senyap, dan bagasi luas.\n\n" .
                    "Sisa budget Anda bahkan masih sangat cukup untuk upgrade tipe tertinggi atau DP ringan! Ingin saya hitungkan simulasi cicilannya atau jadwalkan test drive gratis ke rumah Anda?";
            }

            if (str_contains($msg, '200') || str_contains($msg, 'dua ratus')) {
                return "Untuk budget **200 jutaan**, pilihan paling pas dan bernilai tinggi adalah **Hyundai Stargazer (Cartenz / Prime)** dengan harga mulai Rp 245 jutaan OTR Surabaya! Mobil keluarga super nyaman dengan mesin responsif 1.5L Smartstream dan fitur keselamatan canggih. Ingin saya kirimkan brosur dan rincian promonya?";
            }

            if (str_contains($msg, '400') || str_contains($msg, '500') || str_contains($msg, 'empat ratus') || str_contains($msg, 'lima ratus')) {
                return "Untuk budget **400 - 500 jutaan**, pilihan terbaik meliputi:\n\n" .
                    "1. **Hyundai Creta N Line / Prime** (Mulai Rp 330jt - 410jt-an): Varian terlengkap dengan fitur keselamatan aktif Hyundai SmartSense.\n" .
                    "2. **All New KONA Electric** (Mulai Rp 570 jutaan): SUV Listrik pintar dengan jarak tempuh terjauh di kelasnya hingga 602 KM sekali cas!\n\n" .
                    "Tersedia promo DP ringan dan bunga 0%. Mau konsultasi unit ready stock?";
            }

            if (str_contains($msg, '700') || str_contains($msg, '800') || str_contains($msg, '900') || str_contains($msg, '1 m') || str_contains($msg, 'miliar') || str_contains($msg, 'milyar')) {
                return "Untuk segmen luxury premium budget **700 juta ke atas**, kami menyediakan lini Flagship terbaik:\n\n" .
                    "1. **All New Santa Fe Hybrid (HEV)** (Mulai Rp 740 jutaan): SUV gagah bertenaga Turbo Hybrid hemat BBM.\n" .
                    "2. **The all-new Palisade Hybrid** (Mulai Rp 1.136.600.000): Kemewahan SUV kasta tertinggi kelas eksekutif dengan mesin Turbo Hybrid & Dynamic Body Care massage.\n" .
                    "3. **IONIQ 5 & IONIQ 6**: Mobil listrik futuristik kelas dunia dengan fast-charging tercepat.\n\n" .
                    "Mas Nico (0813-3013-5013) siap membawakan unit VIP test drive langsung ke alamat Anda.";
            }
        }

        // 2. Kredit / Cicilan / DP
        if (str_contains($msg, 'kredit') || str_contains($msg, 'cicil') || str_contains($msg, 'angsuran') || str_contains($msg, 'dp')) {
            return "Halo! Untuk simulasi kredit Hyundai (DP mulai 15%-20%, promo bunga 0% s/d 2 tahun, dan tenor panjang hingga 6 tahun), Anda dapat langsung menggunakan fitur **Simulasi Kredit** di website kami atau WhatsApp langsung Mas Nico di **0813-3013-5013** untuk hitungan paket kredit resmi termurah!";
        }

        // 3. Promo / Diskon / Bonus
        if (str_contains($msg, 'promo') || str_contains($msg, 'diskon') || str_contains($msg, 'cashback') || str_contains($msg, 'bonus')) {
            return "Promo Spesial Hyundai Surabaya bulan ini:\n" .
                "• Diskon & Subsidi OTR puluhan juta rupiah\n" .
                "• Gratis Servis Berkala & Jasa s/d 4-5 tahun\n" .
                "• Gratis Kaca Film Smith resmi bergaransi\n" .
                "• Garansi Baterai EV 8 Tahun / 160.000 KM\n" .
                "• Program Tukar Tambah dengan appraisal tertinggi\n\n" .
                "Klik tombol **Klaim Promo** di bawah atau hubungi WhatsApp 0813-3013-5013 untuk mendapatkan penawaran spesial hari ini!";
        }

        // 4. Test Drive
        if (str_contains($msg, 'test drive') || str_contains($msg, 'coba') || str_contains($msg, 'booking') || str_contains($msg, 'jadwal')) {
            return "Kabar baik! Unit test drive seperti Stargazer, Creta, Ioniq 5, dan Santa Fe tersedia di dealer kami (Hyundai HR Muhammad Surabaya) atau unit bisa kami antar langsung ke rumah/kantor Anda secara GRATIS. Silakan klik menu **Test Drive** di website ini atau hubungi Mas Nico di 0813-3013-5013.";
        }

        // 5. Tukar Tambah
        if (str_contains($msg, 'tukar') || str_contains($msg, 'trade in') || str_contains($msg, 'jual mobil')) {
            return "Kami melayani program **Tukar Tambah (Trade-In)** semua merek mobil dengan taksiran harga pasar tertinggi! Nilai mobil lama Anda bisa langsung dipotongkan ke DP unit Hyundai baru. Gunakan kalkulator Trade-In di website atau kirim foto STNK & kondisi mobil ke WA Mas Nico (0813-3013-5013).";
        }

        // 6. Model spesifik
        if (str_contains($msg, 'stargazer')) {
            return "Hyundai Stargazer adalah MPV keluarga ternyaman di kelasnya dengan Captain Seat, mesin Smartstream 1.5L responsif, dan fitur Hyundai SmartSense. Harga OTR Surabaya mulai dari Rp 245.800.000 (Stargazer Cartenz) & Rp 262.950.000. Ingin saya jadwalkan test drive?";
        }

        if (str_contains($msg, 'creta')) {
            return "Hyundai Creta hadir dengan desain futuristik, Panoramic Sunroof, BOSE Premium Sound System, dan teknologi Bluelink. Tersedia varian Active, Trend, Style, Prime, hingga N Line & Alpha. Harga OTR Surabaya mulai Rp 299jt - Rp 312.650.000. Tersedia unit ready stock siap kirim!";
        }

        if (str_contains($msg, 'ioniq') || str_contains($msg, 'listrik') || str_contains($msg, 'ev') || str_contains($msg, 'kona')) {
            return "Untuk lini kendaraan listrik (EV) Hyundai unggulan kami tersedia **IONIQ 5** (mulai Rp 813.500.000), **All New KONA Electric** (mulai Rp 570.250.000), dan **IONIQ 6**. Dilengkapi garansi baterai 8 tahun / 160.000 km dan gratis instalasi wall charger di rumah Anda!";
        }

        if (str_contains($msg, 'palisade') || str_contains($msg, 'santa fe')) {
            return "Untuk SUV Premium Flagship, kami memiliki **New Santa Fe HEV** (Hybrid mulai Rp 740.500.000) dan **The all-new PALISADE Hybrid** (mulai Rp 1.136.600.000) dengan kemewahan kabin kelas eksekutif, Dynamic Body Care massage, dan tenaga Smartstream G2.5T Turbo Hybrid.";
        }

        return "Halo! Selamat datang di Hyundai HR Muhammad Surabaya. Saya Sales Consultant AI siap membantu Anda mengenai rekomendasi mobil Hyundai sesuai budget, spesifikasi lengkap, simulasi kredit DP ringan, maupun jadwal test drive gratis ke rumah Anda. Ada tipe mobil yang sedang Anda cari?";
    }

    /**
     * Extract pricelist and variants from an uploaded image flyer using AI Vision.
     */
    public function extractPricelistFromImage(string $filePath, string $mimeType = 'image/jpeg'): array
    {
        if (!file_exists($filePath)) {
            Log::warning("AiService: File does not exist at {$filePath}");
            return [];
        }

        $provider = Setting::get('ai_provider') ?: env('AI_DEFAULT_PROVIDER', 'gemini');
        $apiKey = $this->resolveApiKey($provider);
        $fileBytes = file_get_contents($filePath);
        $base64 = base64_encode($fileBytes);

        $prompt = "Anda adalah AI OCR Otomotif profesional. Tugas Anda adalah membaca gambar brosur / daftar harga mobil Hyundai (Price List) ini dan mengekstrak semua unit mobil, harga OTR (angka murni tanpa titik atau Rp), dan semua varian/tipe beserta harganya.
Format balasan Anda WAJIB berupa JSON ARRAY murni (tanpa pembungkus markdown ```json, tanpa teks pengantar atau penutup apapun).
Format:
[
  {
    \"name\": \"STARGAZER Cartenz\",
    \"category\": \"MPV\",
    \"price\": 245800000,
    \"variants\": [
      {\"name\": \"Trend MT\", \"price\": 245800000, \"transmission\": \"MT\"},
      {\"name\": \"Trend IVT\", \"price\": 260800000, \"transmission\": \"IVT\"}
    ]
  }
]";

        if (empty($apiKey) || $provider === 'disabled') {
            throw new \Exception('API Key AI belum dikonfigurasi. Silakan masukkan API Key Google Gemini di menu Pengaturan Sistem terlebih dahulu.');
        }

        $rawText = '';
        $apiError = null;

        if ($provider === 'gemini') {
            $modelName = Setting::get('ai_model') ?: 'gemini-2.5-flash';
            if (in_array($modelName, ['gemini-1.5-flash', 'gemini-1.5-pro', 'gemini-pro-vision'], true)) {
                $modelName = 'gemini-2.5-flash';
            }

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inlineData' => [
                                    'mimeType' => $mimeType,
                                    'data' => $base64,
                                ]
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'maxOutputTokens' => 8192,
                    'responseMimeType' => 'application/json',
                ]
            ];

            $response = Http::timeout(60)->post("https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key={$apiKey}", $payload);
            if ($response->successful()) {
                $rawText = $response->json('candidates.0.content.parts.0.text') ?? '';
            } else {
                $apiError = $response->json('error.message') ?? $response->body();
                Log::error("AiService: Gemini Vision failed ({$response->status()}): " . $response->body());
            }

        } elseif ($provider === 'openrouter') {
            $model = Setting::get('ai_model') ?: 'google/gemini-2.0-flash-001';
            $dataUrl = "data:{$mimeType};base64,{$base64}";

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json',
            ])->timeout(60)->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $prompt],
                            ['type' => 'image_url', 'image_url' => ['url' => $dataUrl]]
                        ]
                    ]
                ],
                'temperature' => 0.1,
            ]);

            if ($response->successful()) {
                $rawText = $response->json('choices.0.message.content') ?? '';
            } else {
                $apiError = $response->json('error.message') ?? $response->body();
                Log::error("AiService: OpenRouter Vision failed ({$response->status()}): " . $response->body());
            }
        } else {
            throw new \Exception("Provider AI [{$provider}] tidak mendukung pembacaan gambar (Vision). Gunakan Google Gemini atau OpenRouter.");
        }

        if ($apiError !== null) {
            throw new \Exception("Gagal memanggil AI Vision ({$provider}): " . \Illuminate\Support\Str::limit($apiError, 200));
        }

        if (!empty($rawText)) {
            $cleaned = trim($rawText);
            if (preg_match('/\[\s*\{.*\}\s*\]/s', $cleaned, $matches)) {
                $cleaned = $matches[0];
            }
            $decoded = json_decode($cleaned, true);
            if (is_array($decoded) && !empty($decoded)) {
                return $decoded;
            }
        }

        throw new \Exception('AI tidak mengembalikan data JSON pricelist yang valid dari gambar ini. Silakan coba lagi atau periksa kualitas gambar.');
    }

    /**
     * Generate an SEO-optimized automotive article targeting Surabaya & East Java search traffic.
     */
    public function generateSeoArticle(string $topic, ?string $carModel = null, ?string $targetAudience = null, ?string $keywords = null): array
    {
        $provider = Setting::get('ai_provider') ?: env('AI_DEFAULT_PROVIDER', 'gemini');
        $apiKey = $this->resolveApiKey($provider);
        $model = Setting::get('ai_model') ?: ($provider === 'gemini' ? 'gemini-1.5-flash' : 'openrouter/free');

        $carText = $carModel ? "Fokus Unit Mobil: {$carModel}" : "Fokus Unit: Seluruh Lini Hyundai Terbaru (Stargazer, Creta, Ioniq 5, Santa Fe, Kona Electric)";
        $audienceText = $targetAudience ? "Target Pembaca: {$targetAudience}" : "Target Pembaca: Keluarga, profesional muda, dan pebisnis di Surabaya & sekitarnya";
        $currentYear = date('Y');
        $keywordText = $keywords ? "Keyword Wajib Disertakan: {$keywords}" : "Keyword Wajib: Dealer Hyundai Surabaya, Promo Hyundai Surabaya {$currentYear}, Kredit Mobil Hyundai Murah, Hyundai HR Muhammad, Test Drive Surabaya";

        $prompt = "Anda adalah Senior Content Strategist & Automotive SEO Specialist terkemuka untuk Dealer Resmi Hyundai Gowa HR Muhammad Surabaya.
Tugas Anda adalah menulis artikel otomotif yang sangat berbobot, ramah SEO Google, informatif, dan persuasif dengan topik:
'{$topic}'

PARAMETER KONTEN:
- {$carText}
- {$audienceText}
- {$keywordText}
- Lokasi dealer: Hyundai Gowa HR Muhammad, Jl. HR Muhammad No. 46, Surabaya Barat.
- Kontak Sales Consultant: Mas Nico (0813-3013-5013).

PETUNJUK PENULISAN SEO KELAS SATU:
1. Format output berupa HTML semantik yang siap dipajang di website (gunakan <h2>, <h3>, <p>, <ul>, <li>, <strong>, <blockquote>). Jangan sertakan tag <html>, <body>, atau <!DOCTYPE>.
2. Judul artikel harus click-worthy, memikat pembaca lokal Surabaya, mengandung unsur tahun ({$currentYear}), dan memiliki relevansi tinggi.
3. Panjang artikel minimal 600 - 900 kata. Ulas spesifikasi teknis, kelebihan kabin, efisiensi bahan bakar / baterai, teknologi keselamatan Hyundai SmartSense, kenyamanan jalanan kota Surabaya hingga tol luar kota (Gresik, Malang, Sidoarjo).
4. Sisipkan Call to Action (CTA) di bagian akhir dengan tombol atau link kontak konsultasi promo WhatsApp Mas Nico (0813-3013-5013) serta ajakan Test Drive langsung ke rumah / kantor pemesan di area Surabaya.
5. Sediakan ringkasan / meta description (maksimal 160 karakter) yang menarik bagi cuplikan Google Search (SERP).

FORMAT BALASAN (WAJIB JSON MURNI TANPA MARKDOWN):
{
  \"title\": \"Judul Artikel Menarik SEO (Maks 70 Karakter)\",
  \"category\": \"News\",
  \"excerpt\": \"Ringkasan meta description maksimal 160 karakter untuk Google SERP snippet...\",
  \"content\": \"<h2>...</h2><p>...</p><h3>...</h3><ul><li>...</li></ul>...\"
}";

        if (!empty($apiKey) && $provider !== 'disabled') {
            try {
                $rawText = '';
                if ($provider === 'gemini') {
                    $modelName = $model ?: 'gemini-1.5-flash';
                    $response = Http::timeout(30)->post("https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key={$apiKey}", [
                        'contents' => [
                            ['parts' => [['text' => $prompt]]]
                        ],
                        'generationConfig' => [
                            'temperature' => 0.7,
                            'maxOutputTokens' => 3000,
                        ]
                    ]);

                    if ($response->successful()) {
                        $rawText = $response->json('candidates.0.content.parts.0.text') ?? '';
                    } else {
                        Log::error("AiService generateSeoArticle Gemini error: " . $response->body());
                    }
                } elseif ($provider === 'openrouter') {
                    $openrouterModel = str_contains($model, '/') ? $model : 'google/gemini-flash-1.5';
                    $response = Http::withHeaders([
                        'Authorization' => "Bearer {$apiKey}",
                        'Content-Type' => 'application/json',
                        'HTTP-Referer' => url('/'),
                        'X-Title' => 'Hyundai Showroom Article AI',
                    ])->timeout(30)->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => $openrouterModel,
                        'messages' => [
                            ['role' => 'user', 'content' => $prompt]
                        ],
                        'temperature' => 0.7,
                        'max_tokens' => 3000,
                    ]);

                    if ($response->successful()) {
                        $rawText = $response->json('choices.0.message.content') ?? '';
                    } else {
                        Log::error("AiService generateSeoArticle OpenRouter error: " . $response->body());
                    }
                }

                if (!empty($rawText)) {
                    $cleaned = trim($rawText);
                    if (preg_match('/\{[\s\S]*\}/', $cleaned, $matches)) {
                        $cleaned = $matches[0];
                    }
                    $decoded = json_decode($cleaned, true);
                    if (is_array($decoded) && !empty($decoded['title']) && !empty($decoded['content'])) {
                        return [
                            'title' => (string) $decoded['title'],
                            'category' => (string) ($decoded['category'] ?? 'News'),
                            'excerpt' => (string) ($decoded['excerpt'] ?? substr(strip_tags($decoded['content']), 0, 160)),
                            'content' => (string) $decoded['content'],
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::error('AiService generateSeoArticle Exception: ' . $e->getMessage());
            }
        }

        // High-quality smart local fallback template if API Key is not set or network fails
        return $this->smartLocalArticleFallback($topic, $carModel, $keywords);
    }

    /**
     * Fallback high quality SEO article generator when AI service is offline.
     */
    private function smartLocalArticleFallback(string $topic, ?string $carModel, ?string $keywords): array
    {
        $unit = $carModel ?: 'Hyundai Stargazer & Creta';
        $currentYear = date('Y');
        $title = "Panduan Lengkap {$topic} - Promo & OTR Surabaya {$currentYear}";
        $excerpt = "Informasi resmi {$topic} di Surabaya. Dapatkan promo DP minim, bunga 0%, dan layanan test drive gratis langsung ke rumah dari Hyundai Gowa HR Muhammad.";

        $content = <<<HTML
<h2>Mengenal Keunggulan {$unit} untuk Wilayah Surabaya dan Sekitarnya</h2>
<p>Kebutuhan mobilitas perkotaan di Surabaya, Sidoarjo, dan Gresik menuntut kendaraan yang tidak hanya irit dan bertenaga, tetapi juga memberikan kenyamanan kabin paripurna di tengah dinamika lalu lintas kota. Melalui <strong>{$unit}</strong>, Hyundai Motors Indonesia menghadirkan standar baru dalam kenyamanan berkendara, ketangguhan mesin Smartstream, dan kecerdasan fitur keselamatan terintegrasi.</p>

<h3>1. Desain Futuristik dan Karakter Berkendara Khas Jawa Timur</h3>
<p>Kondisi jalanan Surabaya yang beragam—mulai dari jalur padat Mayjen Sungkono, kelancaran Tol Satelit, hingga rute luar kota menuju Malang—dapat dilibas dengan tenang berkat suspensi yang telah dikalibrasi khusus untuk kontur jalan Indonesia. Tampilan eksterior yang futuristis dengan lampu khas <em>Horizon DRL</em> menjadikan {$unit} pusat perhatian di setiap sudut jalan.</p>

<h3>2. Teknologi Hyundai SmartSense & Konektivitas Bluelink</h3>
<p>Keselamatan keluarga Anda selalu menjadi prioritas utama. Dilengkapi paket keselamatan aktif <strong>Hyundai SmartSense</strong>:</p>
<ul>
    <li><strong>Forward Collision-Avoidance Assist (FCA):</strong> Mencegah potensi tabrakan depan dengan deteksi pejalan kaki dan kendaraan lain.</li>
    <li><strong>Blind-Spot Collision-Avoidance Assist (BCA):</strong> Memberikan ketenangan saat berpindah lajur di jalan protokol Surabaya.</li>
    <li><strong>Lane Keeping & Following Assist (LKA/LFA):</strong> Menjaga posisi mobil tetap presisi di tengah lajur berkendara.</li>
    <li><strong>Hyundai Bluelink:</strong> Kendalikan pendingin kabin (AC), starter mesin, dan lacak posisi mobil hanya dari smartphone Anda.</li>
</ul>

<h3>3. Simulasi Kredit Ringan & Promo Eksklusif Surabaya {$currentYear}</h3>
<p>Dapatkan berbagai keuntungan finansial eksklusif untuk setiap pemesanan unit di bulan ini:</p>
<ul>
    <li>Paket Kredit DP Ringan mulai dari 15% atau cicilan terjangkau mulai 3 jutaan/bulan.</li>
    <li>Program Bunga 0% tenor hingga 2 tahun melalui rekanan leasing resmi terpercaya.</li>
    <li>Gratis Biaya Jasa Servis & Suku Cadang resmi hingga 3-4 tahun / 60.000 KM.</li>
    <li>Garansi Mesin 4 Tahun / 100.000 KM & Garansi Baterai 8 Tahun (khusus varian EV).</li>
    <li>Layanan Tukar Tambah (Trade-In) mobil lama segala merek dengan taksiran appraisal tertinggi.</li>
</ul>

<blockquote>
    <p><strong>Layanan Antar Unit Test Drive Gratis:</strong> Sibuk dan tidak sempat berkunjung ke showroom? Tim Sales Consultant kami siap membawakan mobil uji coba langsung ke garasi rumah atau pelataran kantor Anda di seluruh wilayah Surabaya, Sidoarjo, dan Gresik tanpa dipungut biaya apapun!</p>
</blockquote>

<h3>Hubungi Sales Resmi Hyundai Surabaya</h3>
<p>Jangan lewatkan penawaran spesial ini. Konsultasikan kebutuhan kendaraan idaman Anda, mintalah simulasi angsuran yang paling cocok dengan anggaran, atau jadwalkan sesi test drive eksklusif sekarang juga:</p>
<p>
    <strong>Nico — Official Sales Consultant Hyundai</strong><br>
    📍 Dealer Resmi Hyundai Gowa HR Muhammad (Jl. HR Muhammad No. 46, Pradahkalikendal, Surabaya Barat)<br>
    📞 WhatsApp / Telepon: <a href="https://wa.me/6281330135013?text=Halo%20Mas%20Nico,%20saya%20tertarik%20dengan%20promo%20{$topic}" target="_blank" rel="noopener"><strong>0813-3013-5013</strong></a>
</p>
HTML;

        return [
            'title' => $title,
            'category' => 'Tips',
            'excerpt' => $excerpt,
            'content' => $content,
        ];
    }

    /**
     * Fetch real-time most-searched Hyundai keywords in Indonesia via Google Suggest / Autocomplete.
     */
    public function fetchGoogleHyundaiTrendingKeywords(): array
    {
        $seeds = [
            'harga hyundai ',
            'hyundai surabaya ',
            'promo hyundai ',
            'mobil hyundai ',
            'hyundai neira ',
            'hyundai stargazer ',
            'hyundai creta ',
        ];

        $noiseTerms = ['hillstate', 'sooper', 'engineering', 'heavy industries', 'elevator', 'rotem', 'shipbuilding'];
        $collected = [];

        foreach ($seeds as $seed) {
            try {
                $response = Http::timeout(6)
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                    ->get('https://suggestqueries.google.com/complete/search', [
                        'client' => 'firefox',
                        'hl' => 'id',
                        'gl' => 'id',
                        'q' => $seed,
                    ]);

                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json) && isset($json[1]) && is_array($json[1])) {
                        foreach ($json[1] as $suggestion) {
                            $kw = trim((string) $suggestion);
                            $lower = strtolower($kw);
                            $isNoise = false;
                            foreach ($noiseTerms as $noise) {
                                if (str_contains($lower, $noise)) {
                                    $isNoise = true;
                                    break;
                                }
                            }
                            if (!$isNoise && $kw !== '' && !in_array($lower, array_map('strtolower', $collected), true)) {
                                $collected[] = $kw;
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning("AiService: Google Suggest failed for [{$seed}]: " . $e->getMessage());
            }
        }

        return array_slice($collected, 0, 15);
    }

    /**
     * Generate daily dynamic SEO meta_title, meta_description, and meta_keywords
     * anchored on "Hyundai Surabaya" + top searched Google keywords.
     */
    public function generateDynamicSeoMeta(array $trendingKeywords = []): array
    {
        if (empty($trendingKeywords)) {
            $trendingKeywords = $this->fetchGoogleHyundaiTrendingKeywords();
        }

        $year = date('Y');
        $keywordsText = !empty($trendingKeywords)
            ? implode(', ', $trendingKeywords)
            : 'harga hyundai surabaya, promo hyundai neira ev, hyundai creta, stargazer cartenz, palisade hybrid';

        $provider = Setting::get('ai_provider') ?: env('AI_DEFAULT_PROVIDER', 'gemini');
        $apiKey = $this->resolveApiKey($provider);
        $model = Setting::get('ai_model') ?: 'gemini-2.5-flash';

        if (!empty($apiKey) && $provider !== 'disabled') {
            $prompt = "Anda adalah pakar SEO Otomotif Google Indonesia untuk dealer resmi Hyundai Gowa HR Muhammad Surabaya (Sales: Nico 0813-3013-5013).
Berikut adalah kata kunci yang paling banyak dicari di Google Indonesia hari ini:
{$keywordsText}

Buatlah metadata SEO harian untuk halaman utama website agar mudah naik peringkat di Google tanpa menghilangkan identitas utama 'Hyundai Surabaya'.
ATURAN KETAT:
1. meta_title: Maksimal 62 karakter, WAJIB mengandung kata 'Hyundai Surabaya' dan menyisipkan 1-2 kata kunci trending di atas + tahun {$year}.
2. meta_description: Maksimal 155 karakter, persuasif, memuat promo/DP ringan/test drive dan kontak Nico 0813-3013-5013.
3. meta_keywords: 8-12 kata kunci dipisah koma yang relevan dengan pencarian Surabaya & Jawa Timur.

Balas HANYA dalam JSON valid tanpa markdown:
{\"meta_title\": \"...\", \"meta_description\": \"...\", \"meta_keywords\": \"...\"}";

            try {
                $rawText = '';
                if ($provider === 'gemini') {
                    $modelName = in_array($model, ['gemini-1.5-flash', 'gemini-1.5-pro'], true) ? 'gemini-2.5-flash' : $model;
                    $response = Http::timeout(20)->post("https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key={$apiKey}", [
                        'contents' => [['parts' => [['text' => $prompt]]]],
                        'generationConfig' => [
                            'temperature' => 0.4,
                            'maxOutputTokens' => 512,
                            'responseMimeType' => 'application/json',
                        ],
                    ]);
                    if ($response->successful()) {
                        $rawText = $response->json('candidates.0.content.parts.0.text') ?? '';
                    }
                } elseif ($provider === 'openrouter') {
                    $openrouterModel = str_contains($model, '/') ? $model : 'google/gemini-2.0-flash-001';
                    $response = Http::withHeaders([
                        'Authorization' => "Bearer {$apiKey}",
                        'Content-Type' => 'application/json',
                    ])->timeout(20)->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => $openrouterModel,
                        'messages' => [['role' => 'user', 'content' => $prompt]],
                        'temperature' => 0.4,
                    ]);
                    if ($response->successful()) {
                        $rawText = $response->json('choices.0.message.content') ?? '';
                    }
                }

                if (!empty($rawText)) {
                    $cleaned = trim(preg_replace('/^```(?:json)?|```$/m', '', $rawText));
                    $decoded = json_decode($cleaned, true);
                    if (is_array($decoded) && !empty($decoded['meta_title']) && !empty($decoded['meta_description'])) {
                        return [
                            'meta_title' => \Illuminate\Support\Str::limit(trim($decoded['meta_title']), 65, ''),
                            'meta_description' => \Illuminate\Support\Str::limit(trim($decoded['meta_description']), 160, ''),
                            'meta_keywords' => trim($decoded['meta_keywords'] ?? $keywordsText),
                            'trending_keywords' => $trendingKeywords,
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::warning("AiService generateDynamicSeoMeta fallback: " . $e->getMessage());
            }
        }

        // Smart deterministic fallback using real Google Suggest keywords
        $topKw = !empty($trendingKeywords[0]) ? ucwords($trendingKeywords[0]) : "Promo Hyundai Neira EV & Creta";
        $title = \Illuminate\Support\Str::limit("{$topKw} - Hyundai Surabaya {$year} Resmi", 65, '');
        $desc = "Info {$topKw} OTR Surabaya {$year}. DP ringan, bunga 0%, test drive gratis ke rumah & trade-in semua merek di Hyundai Gowa HR Muhammad (Nico 0813-3013-5013).";

        return [
            'meta_title' => $title,
            'meta_description' => \Illuminate\Support\Str::limit($desc, 160, ''),
            'meta_keywords' => $keywordsText,
            'trending_keywords' => $trendingKeywords,
        ];
    }
}


