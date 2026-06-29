<?php

namespace App\Services\News\Providers;

use App\Services\News\Contracts\NewsProviderInterface;
use Illuminate\Support\Facades\Http;

class GuardianApiProvider implements NewsProviderInterface
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.guardian.base_url');
        $this->apiKey = config('services.guardian.key');
    }

    public function fetch(): array
    {
        $response = Http::acceptJson()
            ->timeout(15)
            ->get(
                "{$this->baseUrl}/search",
                [
                    'api-key' => $this->apiKey,
                    'show-fields' => 'headline,trailText,body,thumbnail,byline',
                    'page-size' => 20,
                ]
            );

        $response->throw();

        if (! $response->successful()) {
            throw new \Exception('Unable to fetch Guardian articles.');
        }

        $articles = $response->json('response.results', []);

        return array_map(function ($article) {
            return [
                'title' => $article['webTitle'] ?? null,
                'description' => $article['fields']['trailText'] ?? null,
                'content' => $article['fields']['body'] ?? null,
                'author' => $article['fields']['byline'] ?? null,
                'url' => $article['webUrl'] ?? null,
                'image_url' => $article['fields']['thumbnail'] ?? null,
                'source' => 'The Guardian',
                'category' => $article['sectionName'] ?? null,
                'published_at' => $article['webPublicationDate'] ?? null,
            ];
        }, $articles);
    }
}
