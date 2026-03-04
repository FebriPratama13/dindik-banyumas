<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        // Validasi input dari user
        $request->validate([
            'message' => 'required|string'
        ]);

        $userMessage = $request->input('message');
        $apiKey = env('GEMINI_API_KEY');
        
        // Kita berikan "System Prompt" agar AI tahu perannya
        // Ini memastikan AI menjawab dalam konteks Dinas Pendidikan
        $systemContext = "Kamu adalah asisten virtual resmi untuk Dinas Pendidikan Kabupaten Banyumas. Tugasmu menjawab pertanyaan seputar layanan pendidikan, sekolah, dan dinas dengan ramah, singkat, dan berbahasa Indonesia yang baik. Pertanyaan pengguna: ";
        
        $prompt = $systemContext . $userMessage;

        // Mengirim request ke API Gemini (menggunakan model gemini-1.5-flash yang cepat)
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ]);

        if ($response->successful()) {
            // Mengambil teks jawaban dari struktur JSON API Gemini
            $answer = $response->json('candidates.0.content.parts.0.text');
            return response()->json(['reply' => $answer]);
        }

        // Menangani jika terjadi error (misal API key salah atau kuota habis)
        return response()->json(['reply' => 'Maaf, sistem sedang sibuk. Silakan coba beberapa saat lagi.'], 500);
    }
}