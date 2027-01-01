<?php

namespace App\Http\Controllers;

use App\Support\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Pembantu AI di halaman FAQ.
 * Menggunakan Gemini API jika GEMINI_API_KEY ditetapkan; jika tidak (atau gagal),
 * jawapan dipadankan terus daripada senarai FAQ supaya pengguna masih mendapat bantuan.
 */
class FaqAssistantController extends Controller
{
    public function ask(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'history' => 'nullable|array|max:6',
            'history.*.role' => 'required_with:history|in:user,model',
            'history.*.text' => 'required_with:history|string|max:2000',
        ]);

        $question = trim($data['question']);

        if (config('services.gemini.key')) {
            $answer = $this->askGemini($question, $data['history'] ?? []);
            if ($answer) {
                return response()->json(['answer' => $answer, 'source' => 'ai']);
            }
        }

        return response()->json(['answer' => $this->fallback($question), 'source' => 'faq']);
    }

    private function askGemini(string $question, array $history): ?string
    {
        $system = "Anda ialah Pembantu AI untuk Sistem Pengurusan Latihan Industri (Sistem LI), projek kumpulan IMS566 di UiTM.\n"
            ."Jawab dalam bahasa yang digunakan pengguna (lazimnya Bahasa Melayu), ringkas (maksimum 4 ayat), mesra dan tepat.\n"
            ."Gunakan HANYA maklumat FAQ di bawah. Jika jawapan tiada dalam FAQ, katakan anda tidak pasti dan cadangkan pengguna menghubungi koordinator LI.\n"
            ."Jangan reka fungsi, tarikh, nama atau polisi baharu. Tolak dengan sopan soalan yang tiada kaitan dengan Sistem LI atau latihan industri.\n"
            ."Jangan gunakan format Markdown.\n\n=== FAQ ===\n".Faq::asContext();

        $contents = collect($history)
            ->map(fn ($h) => ['role' => $h['role'], 'parts' => [['text' => $h['text']]]])
            ->push(['role' => 'user', 'parts' => [['text' => $question]]])
            ->values()->all();

        try {
            $model = config('services.gemini.model');
            $res = Http::timeout(20)
                ->withHeaders(['x-goog-api-key' => config('services.gemini.key')])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'systemInstruction' => ['parts' => [['text' => $system]]],
                    'contents' => $contents,
                    'generationConfig' => ['temperature' => 0.3, 'maxOutputTokens' => 400],
                ]);

            if ($res->failed()) {
                Log::warning('Pembantu AI FAQ gagal', ['status' => $res->status(), 'body' => mb_substr($res->body(), 0, 500)]);

                return null;
            }

            $text = collect($res->json('candidates.0.content.parts', []))->pluck('text')->implode('');

            return trim($text) !== '' ? trim($text) : null;
        } catch (Throwable $e) {
            Log::warning('Pembantu AI FAQ ralat: '.$e->getMessage());

            return null;
        }
    }

    private function fallback(string $question): string
    {
        $match = Faq::bestMatch($question);

        return $match
            ? $match[1]
            : 'Maaf, saya belum menemui jawapan untuk soalan itu. Cuba gunakan kata kunci lain (contoh: logbook, surat LI, SV) atau hubungi koordinator LI anda.';
    }
}
