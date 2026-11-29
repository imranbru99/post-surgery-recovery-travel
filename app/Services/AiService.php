<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'post surgery recovery travel houston aftercare companion lodging',
            'a' => 'Recoverlane runs intake briefs, aftercare-match desks, recovery itinerary stacks, companion lodging logistics, transfer packet routing, and travel-week support for Houston travelers.',
        ],
        [
            'q' => 'intake brief surgery aftercare transfer',
            'a' => 'Recoverlane stores aftercare windows and the first lodging hold with the brief.',
        ],
        [
            'q' => 'aftercare match desk consult aftercare notes',
            'a' => 'Match jobs publish consult times and aftercare notes.',
        ],
        [
            'q' => 'recovery itinerary discharge schedule backup',
            'a' => 'Recovery jobs store discharge notes and schedule backups.',
        ],
        [
            'q' => 'houston sugar land woodlands medical center service area',
            'a' => 'We serve Houston, Greater Texas, and U.S. post-surgery recovery travel corridors.',
        ],
        [
            'q' => 'cost price post surgery recovery travel estimate',
            'a' => 'Fees depend on nights and aftercare depth. Recoverlane quotes after the intake.',
        ],
        [
            'q' => 'whatsapp recoverlane travel status',
            'a' => 'Message Recoverlane on WhatsApp or call (713) 555-4925 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a post-surgery recovery travel about: {$prompt}",
            'description' => "Write a compelling service description for a post-surgery recovery travel: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a post-surgery recovery travel ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this post-surgery recovery travel operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Recoverlane Travel Desk. We plan Houston post-surgery recovery travel and aftercare lodging. Ask about planning - or call (713) 555-4925.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Recoverlane Travel Desk assistant for a Houston, TX post-surgery recovery travel specialist. Be concise about intakes, aftercare lodging, and transfers. Never invent medical outcomes, surgical guarantees, or legal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Recoverlane Travel Desk assistant for a Houston, TX post-surgery recovery travel specialist. Be concise about intakes, aftercare lodging, and transfers. Never invent medical outcomes, surgical guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
