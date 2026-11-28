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
            'q' => 'dance fitness nashville pulsegroove',
            'a' => 'Pulsegroove books dance fitness classes in Nashville. Call (615) 555-0163 or use the contact form.',
        ],
        [
            'q' => 'cardio dance choreography cues',
            'a' => 'Cardio dance layers choreography with clear coach cues.',
        ],
        [
            'q' => 'latin groove salsa inspired',
            'a' => 'Latin groove is salsa-inspired cardio with footwork focus.',
        ],
        [
            'q' => 'rhythm hiit playlist intervals',
            'a' => 'Rhythm HIIT locks intervals to playlist peaks.',
        ],
        [
            'q' => 'beginner shine first timers',
            'a' => 'Beginner shine welcomes first-timers without spotlight pressure.',
        ],
        [
            'q' => 'bridal party workshop nashville',
            'a' => 'Bridal workshops are private group sessions for wedding parties.',
        ],
        [
            'q' => 'east nashville germantown brentwood',
            'a' => 'We serve Nashville, East Nashville, Germantown, and Brentwood.',
        ],
        [
            'q' => 'class pass pricing booking',
            'a' => 'Ask about passes during booking; staff note scope on the member record.',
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
            'blog' => "Write a concise SEO blog post outline and intro for dance fitness / cardio choreography about: {$prompt}",
            'description' => "Write a compelling service description for dance fitness class or pass: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a dance fitness studio SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this dance fitness studio operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Pulsegroove Studio. We run dance fitness in Nashville. Ask about a class pass — or call (615) 555-0163.';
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
                        'content' => 'You are the Pulsegroove Studio assistant for a Nashville, TN dance fitness studio. Be concise about formats, passes, and booking. Never invent medical claims.',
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
                            ['text' => "You are the Pulsegroove Studio assistant for a Nashville, TN dance fitness studio. Be concise about formats, passes, and booking. Never invent medical claims.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}