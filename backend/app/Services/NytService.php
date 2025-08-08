<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NytService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.nytimes.com/svc/topstories/v2';

    public function __construct()
    {
        $this->apiKey = config('services.nyt.key');
    }

    public function fetchArticles(string $section = 'home')
    {
        $response = Http::get("{$this->baseUrl}/{$section}.json", [
            'api-key' => $this->apiKey,
        ]);

        if ($response->successful()) {
            $results = $response->json()['results'] ?? [];

            foreach ($results as $item) {
                // Extract the thumbnail or image URL if exists
                $imageUrl = null;
                if (isset($item['multimedia']) && is_array($item['multimedia'])) {
                    // Pick the first multimedia item of type image
                    foreach ($item['multimedia'] as $media) {
                        if (isset($media['type']) && $media['type'] === 'image') {
                            $imageUrl = $media['url'];
                            break;
                        }
                    }
                }

                Article::updateOrCreate(
                    [
                        'source_name' => 'New York Times',
                        'title' => $item['title'],
                    ],
                    [
                        'author' => $item['byline'] ?? null,
                        'description' => $item['abstract'] ?? null,
                        'url' => $item['url'],
                        'url_to_image' => $imageUrl,
                        'published_at' => $item['published_date'],
                        'category' => $section, // NYT API endpoint section as category
                    ]
                );
            }
        }
    }
}
