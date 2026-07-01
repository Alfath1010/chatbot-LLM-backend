<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class AIController extends Controller
{
    public function chat(Request $request)
    {
        // 1. Ambil input pesan dari aplikasi Flutter
        $message = $request->input('message');
        $apiKey = env('GROQ_API_KEY'); 

        // =================================================================
        // 2. SIMPAN PESAN USER TERLEBIH DAHULU (ANTI-BLOCK API TIMEOUT)
        // =================================================================
        try {
            DB::table('chat_histories')->insert([
                'user_id'    => 1,
                'message'    => $message,
                'role'       => 'user',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $dbError) {
            logger('Gagal menyimpan pesan user: ' . $dbError->getMessage());
        }

        // 3. Proses Request ke API Groq Cloud
        try {
            $url = "https://api.groq.com/openai/v1/chat/completions";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'model' => 'llama-3.1-8b-instant', 
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $message
                    ]
                ]
            ]);

            $data = $response->json();
            $jawaban_dari_ai = $data['choices'][0]['message']['content'] ?? null;

            if (empty($jawaban_dari_ai)) {
                $jawaban_dari_ai = "Maaf, koneksi ke Groq AI sedang sibuk. Silakan coba beberapa saat lagi.";
            }

            // =================================================================
            // 4. SIMPAN BALASAN MODEL AI KE phpMyAdmin
            // =================================================================
            DB::table('chat_histories')->insert([
                'user_id'    => 1,
                'message'    => $jawaban_dari_ai,
                'role'       => 'model',
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return response()->json([
                'status' => 'success',
                'reply' => $jawaban_dari_ai
            ]);

        } catch (\Exception $e) {
            $jawabanGagal = "Sistem sibuk (Timeout). Pesan Anda sudah tersimpan di database.";
            
            DB::table('chat_histories')->insert([
                'user_id'    => 1,
                'message'    => $jawabanGagal,
                'role'       => 'model',
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return response()->json([
                'status' => 'error',
                'reply' => $jawabanGagal
            ]);
        }
    }
}