<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AIController extends Controller
{
    public function tanya(Request $request)
    {
        $message = strtolower($request->message);

        // default: hari ini
        $tanggal = Carbon::today();

        // parsing sederhana
        if (str_contains($message, 'besok')) {
            $tanggal = Carbon::tomorrow();
        } elseif (preg_match('/(\d{1,2})\s*(maret|april|mei)/', $message, $match)) {
            $bulanMap = [
                'maret' => 3,
                'april' => 4,
                'mei' => 5
            ];

            $tanggal = Carbon::create(
                now()->year,
                $bulanMap[$match[2]],
                $match[1]
            );
        }

        $tanggalFormat = $tanggal->toDateString();

        $jadwal = DB::table('jadwal')->where('tanggal', $tanggalFormat)->get();
        $tugas = DB::table('tugas')->where('deadline', $tanggalFormat)->get();

        $data = [
            'tanggal' => $tanggalFormat,
            'jadwal' => $jadwal,
            'tugas' => $tugas
        ];
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Kamu adalah asisten kelas yang ramah. Jawab singkat berdasarkan data ini: ' . json_encode($data)
                ],
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ]
        ]);

        $response = Http::withHeaders([
    'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
])->post('https://api.openai.com/v1/chat/completions', [
    'model' => 'gpt-4o-mini',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Kamu adalah asisten kelas. Jawab dengan rapi, gunakan emoji, dan bahasa santai berdasarkan data ini: ' . json_encode($data)
        ],
        [
            'role' => 'user',
            'content' => $message
        ]
    ]
]);

if ($response->failed()) {
    return response()->json([
        'error' => $response->body()
    ]);
}

return response()->json([
    'reply' => $response['choices'][0]['message']['content']
]);
    }
}