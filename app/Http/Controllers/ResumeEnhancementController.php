<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ResumeEnhancementController extends Controller
{
    public function enhance(Request $request)
    {
        Log::info('Attempting to enhance resume.', ['data' => $request->all()]);

        $validated = $request->validate([
            'summary' => 'nullable|string',
            'experienceDescriptions' => 'nullable|array',
            'experienceDescriptions.*' => 'string',
            'projectDescriptions' => 'nullable|array',
            'projectDescriptions.*' => 'string',
        ]);

        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'AI service is not configured.'], 500);
        }

        try {
            $prompts = [];

            // Enhance Summary
            if (!empty($validated['summary'])) {
                $prompts['summary'] = "Enhance this professional summary: \"{$validated['summary']}\"";
            }

            // Enhance Experience Descriptions
            if (!empty($validated['experienceDescriptions'])) {
                foreach ($validated['experienceDescriptions'] as $index => $desc) {
                    $prompts["exp_{$index}"] = "Enhance this job responsibility/achievement: \"{$desc}\"";
                }
            }

            // Enhance Project Descriptions
            if (!empty($validated['projectDescriptions'])) {
                foreach ($validated['projectDescriptions'] as $index => $desc) {
                    $prompts["proj_{$index}"] = "Enhance this project description: \"{$desc}\"";
                }
            }

            $responses = Http::pool(function ($pool) use ($prompts, $apiKey) {
                $model = 'gemini-1.5-flash-latest';
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                $pooledResponses = [];
                foreach ($prompts as $key => $prompt) {
                    $pooledResponses[] = $pool->as($key)->withHeaders(['Content-Type' => 'application/json'])->post($url, [
                        'contents' => [['parts' => [['text' => $prompt]]]],
                    ]);
                }
                return $pooledResponses;
            });

            $enhancedSummary = isset($responses['summary']) ? $this->extractTextFromResponse($responses['summary'], $validated['summary']) : $validated['summary'];
            $enhancedExperience = [];
            foreach (($validated['experienceDescriptions'] ?? []) as $index => $desc) {
                $enhancedExperience[] = isset($responses["exp_{$index}"]) ? $this->extractTextFromResponse($responses["exp_{$index}"], $desc) : $desc;
            }
            $enhancedProjects = [];
            foreach (($validated['projectDescriptions'] ?? []) as $index => $desc) {
                $enhancedProjects[] = isset($responses["proj_{$index}"]) ? $this->extractTextFromResponse($responses["proj_{$index}"], $desc) : $desc;
            }

            Log::info('Resume enhancement completed successfully.', [
                'enhancedSummary' => $enhancedSummary,
                'enhancedExperience' => $enhancedExperience,
                'enhancedProjects' => $enhancedProjects,
            ]);

            return response()->json([
                'enhancedSummary' => $enhancedSummary,
                'enhancedExperienceDescriptions' => $enhancedExperience,
                'enhancedProjectDescriptions' => $enhancedProjects,
            ]);
        } catch (\Exception $e) {
            Log::error('Gemini API call failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to enhance resume with AI.'], 500);
        }
    }

    private function extractTextFromResponse($response, string $fallback = ''): string
    {
        if ($response->failed()) {
            Log::error('Gemini API request failed.', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);
            return $fallback;
        }

        $result = $response->json();

        return $result['candidates'][0]['content']['parts'][0]['text'] ?? $fallback;
    }
}