<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
    }

    public function generateContent($prompt)
    {
        if (!$this->apiKey) {
            Log::error('Gemini API key is missing.');
            return 'AI service is currently unavailable.';
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No response generated.';
            }

            Log::error('Gemini API Error: ' . $response->body());
            return 'Failed to generate response.';

        } catch (\Exception $e) {
            Log::error('Gemini Service Exception: ' . $e->getMessage());
            return 'An error occurred while communicating with AI.';
        }
    }

    public function getPcRecommendation($budget, $usage, $preferences = '')
    {
        // Construct a structured prompt for PC recommendations
        $prompt = "You are a PC building expert. I need a PC build recommendation.
        
        Budget: \${$budget}
        Primary Usage: {$usage}
        Preferences: {$preferences}
        
        Please provide a list of recommended components (CPU, GPU, RAM, Motherboard, Storage, PSU, Case) with estimated prices. 
        Also explain why these parts were chosen for the specific usage.
        Format the output as JSON with keys: 'build' (array of components with 'name', 'type', 'price'), 'explanation' (string), 'total_estimated_price' (number).";

        // For JSON structure, we might need a different model or prompt engineering, 
        // but for now, let's ask for text or try to parse. 
        // Gemini Pro supports JSON mode in newer versions, but let's stick to text prompt engineering.
        
        return $this->generateContent($prompt);
    }
}
