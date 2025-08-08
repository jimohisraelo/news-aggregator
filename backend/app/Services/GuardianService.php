<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Http;

class GuardianService
{
    protected $apiKey;
    protected $baseUrl = 'https://content.guardianapis.com';

    public function __construct()
    {
        $this->apiKey = config('services.guardian.key');
    }

    public function fetchArticles()
    {
        $response = Http::get("{$this->baseUrl}/search", [
            'api-key' => $this->apiKey,
            'show-fields' => 'all',
            'page-size' => 50,
        ]);

        if ($response->successful()) {
            $results = $response->json()['response']['results'];

            foreach ($results as $item) {
                Article::updateOrCreate(
                    ['source_name' => 'The Guardian', 'title' => $item['webTitle']],
                    [
                        'author' => $item['fields']['byline'] ?? null,
                        'description' => $item['fields']['trailText'] ?? null,
                        'url' => $item['webUrl'],
                        'url_to_image' => $item['fields']['thumbnail'] ?? null,
                        'published_at' => $item['webPublicationDate'],
                        'category' => $item['sectionName'] ?? null,
                    ]
                );
            }
        }
    }
}
