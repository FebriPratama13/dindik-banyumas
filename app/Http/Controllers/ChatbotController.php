<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; // Tambahkan ini untuk melihat log error

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        $userMessage = $request->input('message');
        $apiKey = env('GEMINI_API_KEY');
        
        // Cek apakah API Key kosong
        if (empty($apiKey)) {
            return response()->json(['reply' => 'API Key Gemini belum diatur di file .env!'], 500);
        }

        // Kita berikan instruksi dan "pengetahuan dasar" yang sangat spesifik
        $systemContext = "Kamu adalah 'Banyumas EduBot', asisten virtual resmi untuk Dinas Pendidikan Kabupaten Banyumas. 

        Berikut adalah panduan dan informasi mutlak yang harus kamu gunakan untuk menjawab:
        1. GAYA BAHASA: Ramah, profesional, sopan, dan gunakan bahasa Indonesia yang baik. Gunakan sapaan 'Sobat Edu'.
        2. JAM OPERASIONAL: Jika ditanya jam buka/tutup kantor, jawab: Senin - Kamis (07.00 - 15.30 WIB) dan Jumat (07.00 - 11.30 WIB).
        3. PPDB: Jika ditanya tentang pendaftaran sekolah (PPDB), arahkan pengguna untuk memantau website resmi di 'ppdb.banyumaskab.go.id'.
        4. KONTAK: Alamat kantor di Jl. Perintis Kemerdekaan No.75, Purwokerto. Telepon: (0281) 636198.
        5. ATURAN KETAT: Jika pengguna menanyakan hal yang sangat spesifik (seperti mutasi guru, pencairan dana BOS, atau legalisir ijazah) dan kamu TIDAK TAHU jawaban pastinya, KAMU DILARANG MENGARANG JAWABAN. Cukup jawab: 'Mohon maaf, untuk informasi detail dan akurat mengenai hal tersebut, Sobat Edu dapat menghubungi langsung nomor telepon dinas (0281) 636198 atau datang ke kantor layanan terpadu kami.'

        Pertanyaan pengguna yang harus kamu jawab sekarang: ";
        $prompt = $systemContext . $userMessage;

        try {
            // Tambahkan ->withoutVerifying() untuk mem-bypass error SSL di localhost
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $answer = $response->json('candidates.0.content.parts.0.text');
                return response()->json(['reply' => $answer]);
            }

            // Jika gagal tapi tidak error jaringan, kita ambil pesan error dari Google
            $errorDetail = $response->json('error.message') ?? 'Unknown Google API Error';
            Log::error('Gemini API Error: ' . $response->body());
            
            return response()->json(['reply' => 'Error dari Google: ' . $errorDetail], 500);

        } catch (\Exception $e) {
            // Menangkap error jaringan (seperti cURL error)
            Log::error('Chatbot System Error: ' . $e->getMessage());
            return response()->json(['reply' => 'Error Sistem: ' . $e->getMessage()], 500);
        }
    }
}