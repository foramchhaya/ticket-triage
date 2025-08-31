<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class TicketClassifier
{
    public function classify(string $subject, string $body): array
    {
        if (!config('openai.classify_enabled')) {
            // Dummy response
            return [
                'category' => ['Billing','Tech Support','Sales'][rand(0,2)],
                'explanation' => 'Dummy explanation (OpenAI disabled)',
                'confidence' => rand(60, 99)/100
            ];
        }

        $prompt = "Classify this support ticket. Return JSON with keys: category, explanation, confidence. Subject: $subject Body: $body";

        $response = OpenAI::responses()->create([
            'model' => 'gpt-4.1-mini',
            'input' => $prompt,
        ]);

        // Parse output here — for simplicity, we assume JSON in text
        $text = $response->output[0]->content[0]->text ?? '{}';
        $data = json_decode($text, true);

        return [
            'category' => $data['category'] ?? 'Uncategorized',
            'explanation' => $data['explanation'] ?? '',
            'confidence' => $data['confidence'] ?? 0,
        ];
    }
}
