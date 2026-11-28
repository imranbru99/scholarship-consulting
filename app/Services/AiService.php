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
            'q' => 'scholarship match audit austin meritspan',
            'a' => 'Meritspan books scholarship match audits in Austin. Call (512) 555-0144 or use the contact form.',
        ],
        [
            'q' => 'essay intensive coaching drafts',
            'a' => 'Essay intensives move drafts from outline to polished submission.',
        ],
        [
            'q' => 'fafsa css profile guidance',
            'a' => 'We walk families through FAFSA and CSS with document checklists.',
        ],
        [
            'q' => 'interview prep scholarship awards',
            'a' => 'Mock panels prepare students for competitive award interviews.',
        ],
        [
            'q' => 'award appeal strategy negotiation',
            'a' => 'Appeal packages document need and competing offers.',
        ],
        [
            'q' => 'family strategy multi year calendar',
            'a' => 'Strategy sessions align multi-year award calendars with course load.',
        ],
        [
            'q' => 'round rock cedar park central texas',
            'a' => 'We serve Austin, Round Rock, Cedar Park, and Central Texas.',
        ],
        [
            'q' => 'pricing packages booking',
            'a' => 'Ask about packages during booking; staff note scope on the advising case.',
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
            'blog' => "Write a concise SEO blog post outline and intro for scholarship consulting / student awards about: {$prompt}",
            'description' => "Write a compelling service description for scholarship advising: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a scholarship consulting SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this scholarship advising operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Meritspan Advisors. We help Austin students with scholarship matching, essays, and award strategy. Ask about booking — or call (512) 555-0144.';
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
                        'content' => 'You are the Meritspan Advisors assistant for an Austin, TX scholarship consulting practice. Be concise about matching, essays, and deadlines. Never invent award guarantees.',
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
                            ['text' => "You are the Meritspan Advisors assistant for an Austin, TX scholarship consulting practice. Be concise about matching, essays, and deadlines. Never invent award guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}