<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsApiService
{
    protected $apiKey;
    protected $baseUrl = 'https://newsapi.org/v2';

    public function __construct()
    {
        $this->apiKey = config('services.newsapi.key');
    }

    public function fetchTopHeadlines()
    {
        $response = Http::get("{$this->baseUrl}/top-headlines", [
            'apiKey' => $this->apiKey,
            'language' => 'en',
            'pageSize' => 50,
        ]);

        Log::info('NewsAPI response status: ' . $response->status());
        Log::info('NewsAPI response body: ' . $response->body());

        if ($response->successful()) {
            $articles = $response->json()['articles'] ?? [];
            Log::info('NewsAPI articles count: ' . count($articles));

            foreach ($articles as $item) {
                Article::updateOrCreate(
                    ['source_name' => 'NewsAPI', 'url' => $item['url']],
                    [
                        'author' => $item['author'] ?? null,
                        'title' => $item['title'],
                        'description' => $item['description'] ?? null,
                        'url' => $item['url'],
                        'url_to_image' => $item['urlToImage'] ?? null,
                        'published_at' => $item['publishedAt'] ?? null,
                        'category' => $item['source']['name'] ?? null,
                    ]
                );
            }
        }
    }
}
