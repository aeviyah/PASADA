<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/** Optional public-information LLM adapter. Private account records are never supplied. */
class OnlineAssistant
{
    public function answer(string $question): ?string
    {
        $provider = config('ai.provider', 'local');
        $providers = $provider === 'auto' ? ['openai', 'gemini', 'anthropic'] : [$provider];

        foreach ($providers as $name) {
            $key = config("ai.keys.{$name}");
            if (! $key || ! in_array($name, ['openai', 'gemini', 'anthropic'], true)) continue;
            $safe = $this->sanitize($question);
            if ($safe === '') return null;
            try {
                $answer = match ($name) {
                    'openai' => $this->openAi($key, $safe),
                    'gemini' => $this->gemini($key, $safe),
                    'anthropic' => $this->anthropic($key, $safe),
                };
                if (is_string($answer) && trim($answer) !== '') return Str::limit(trim($answer), 3000, '');
            } catch (\Throwable $e) {
                Log::warning('PASADA online assistant provider unavailable', ['provider' => $name]);
            }
        }
        return null;
    }

    private function sanitize(string $text): string
    {
        $text = preg_replace('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', '[email removed]', $text);
        $text = preg_replace('/(?:\+?63|0)\d[\d\s-]{8,}/', '[phone removed]', $text);
        $text = preg_replace('/\b(?:PSG|DRV|BKG|TRP|RCT|TKT|SKT)-[A-Z0-9-]+\b/i', '[reference removed]', $text);
        return trim(Str::limit(strip_tags($text), 500, ''));
    }

    private function systemPrompt(): string
    {
        return 'You are PASADA public-information assistant. Answer in English, Filipino or Taglish. Only explain general booking steps, public fares, public schedules and public advisories. Never claim to access accounts, payments, QR tokens, names, contact details, private bookings, earnings, collections or admin records. Do not invent fare or schedule data; if unknown, say to ask the station office.';
    }

    private function openAi(string $key, string $question): ?string
    {
        $r = Http::timeout(config('ai.timeout', 8))->withToken($key)->post('https://api.openai.com/v1/chat/completions', [
            'model' => config('ai.models.openai'), 'messages' => [
                ['role' => 'system', 'content' => $this->systemPrompt()], ['role' => 'user', 'content' => $question],
            ], 'temperature' => 0.2,
        ])->throw()->json();
        return data_get($r, 'choices.0.message.content');
    }

    private function gemini(string $key, string $question): ?string
    {
        $model = config('ai.models.gemini');
        $r = Http::timeout(config('ai.timeout', 8))->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=".urlencode($key), [
            'systemInstruction' => ['parts' => [['text' => $this->systemPrompt()]]],
            'contents' => [['parts' => [['text' => $question]]]],
        ])->throw()->json();
        return data_get($r, 'candidates.0.content.parts.0.text');
    }

    private function anthropic(string $key, string $question): ?string
    {
        $r = Http::timeout(config('ai.timeout', 8))->withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => config('ai.models.anthropic'), 'max_tokens' => 700,
                'system' => $this->systemPrompt(), 'messages' => [['role' => 'user', 'content' => $question]],
            ])->throw()->json();
        return data_get($r, 'content.0.text');
    }
}
