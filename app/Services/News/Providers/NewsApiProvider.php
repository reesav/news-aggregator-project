<?php

namespace App\Services\News\Providers;

use App\Services\News\Contracts\NewsProviderInterface;
use Illuminate\Support\Facades\Http;

class NewsApiProvider implements NewsProviderInterface
{
    private string $baseUrl;
    private string $apiKey;
    private string $country;

    public function __construct()
    {
        $this->baseUrl = config('services.newsapi.base_url');
        $this->apiKey = config('services.newsapi.key');
        $this->country = config('services.newsapi.country', 'us');
    }

    public function fetch(): array
    {
        $response = Http::acceptJson()
            ->timeout(15)
            ->get(
                "{$this->baseUrl}/top-headlines",
                [
                    'country' => $this->country,
                    'apiKey' => $this->apiKey,
                ]
            );

        $response->throw();

        return collect($response->json('articles', []))
            ->map(fn ($article) => [
                'title' => $article['title'] ?? null,
                'description' => $article['description'] ?? null,
                'content' => $article['content'] ?? null,
                'author' => $article['author'] ?? null,
                'url' => $article['url'] ?? null,
                'image_url' => $article['urlToImage'] ?? null,
                'source' => $article['source']['name'] ?? null,
                'category' => null,
                'published_at' => $article['publishedAt'] ?? null,
            ])
            ->filter(fn ($article) => !empty($article['url']))
            ->values()
            ->all();
    }
}
