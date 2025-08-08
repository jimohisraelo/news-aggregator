<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NewsApiService;
use App\Services\GuardianService;
use App\Services\NytService;

class FetchNews extends Command
{
    protected $signature = 'news:fetch';
    protected $description = 'Fetch news articles from APIs';

    public function handle()
    {
        $this->info('Fetching NewsAPI articles...');
        app(NewsApiService::class)->fetchTopHeadlines();

        $this->info('Fetching Guardian articles...');
        app(GuardianService::class)->fetchArticles();

        $this->info('Fetching NYT articles...');
        app(NytService::class)->fetchArticles();

        $this->info('News fetching complete.');
    }
}
