<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiChatController extends Controller
{
    /**
     * Mengirim pesan ke AI Training server dan mengembalikan respon.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:300',
            'session_id' => 'nullable|string',
        ]);

        $apiKey = config('services.aitraining.api_key');
        
        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'API Key AI Training belum dikonfigurasi di server.'
            ], 500);
        }

        $userId = auth()->check() ? auth()->user()->id : null;

        $payload = [
            'query' => $request->input('query'),
            'session_id' => $request->input('session_id'),
        ];

        // Hanya tambahkan user_id jika ada
        if ($userId) {
            $payload['user_id'] = (string) $userId;
        }

        try {
            $response = Http::withToken($apiKey)
                ->timeout(30)
                ->post('https://aitraining.ardata.co.id/api/v1/chat', $payload);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            Log::error('AI Chatbot Request returned non-200 status: ' . $response->status(), ['response' => $response->body()]);

            // Jika status error HTTP (seperti 429 quota exceeded atau lainnya)
            return response()->json($response->json(), $response->status());

        } catch (\Exception $e) {
            Log::error('AI Chatbot Request Failed: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghubungi server AI. Silakan coba lagi.'
            ], 500);
        }
    }
}
