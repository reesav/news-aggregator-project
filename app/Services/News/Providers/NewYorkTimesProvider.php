<?php

namespace App\Services\News\Providers;

use App\Services\News\Contracts\NewsProviderInterface;
use Illuminate\Support\Facades\Http;

class NewYorkTimesProvider implements NewsProviderInterface
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.nytimes.base_url');
        $this->apiKey = config('services.nytimes.key');
    }

    public function fetch(): array
    {
        $response = Http::acceptJson()
            ->timeout(15)
            ->get(
                "{$this->baseUrl}/topstories/v2/home.json",
                [
                    'api-key' => $this->apiKey,
                ]
            );

        $response->throw();

        return collect($response->json('results', []))
            ->map(function ($article) {

                $image = null;

                if (!empty($article['multimedia']) && is_array($article['multimedia'])) {
                    $image = $article['multimedia'][0]['url'] ?? null;
                }

                return [
                    'title' => $article['title'] ?? null,
                    'description' => $article['abstract'] ?? null,
                    'content' => $article['abstract'] ?? null,
                    'author' => isset($article['byline'])
                        ? str_replace('By ', '', $article['byline'])
                        : null,
                    'url' => $article['url'] ?? null,
                    'image_url' => $image,
                    'source' => 'New York Times',
                    'category' => $article['section'] ?? null,
                    'published_at' => $article['published_date'] ?? null,
                ];
            })
            ->filter(fn ($article) => !empty($article['url']))
            ->values()
            ->all();
    }
}
