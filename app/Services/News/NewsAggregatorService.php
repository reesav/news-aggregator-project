<?php

namespace App\Services\News;

use App\Models\Article;
use App\Services\News\Contracts\NewsProviderInterface;
use Illuminate\Support\Facades\Log;
use Throwable;

class NewsAggregatorService
{
    /**
     * @param NewsProviderInterface[] $providers
     */
    public function __construct(
        private array $providers
    ) {
    }

    public function fetchAndStore(): void
    {
        foreach ($this->providers as $provider) {

            try {

                $articles = $provider->fetch();

                foreach ($articles as $article) {

                    if (empty($article['url'])) {
                        continue;
                    }

                    Article::updateOrCreate(
                        ['url' => $article['url']],
                        [
                            'title'        => $article['title'] ?? null,
                            'description'  => $article['description'] ?? null,
                            'content'      => $article['content'] ?? null,
                            'author'       => $article['author'] ?? null,
                            'image_url'    => $article['image_url'] ?? null,
                            'source'       => $article['source'] ?? 'unknown',
                            'category'     => $article['category'] ?? null,
                            'published_at' => $article['published_at'] ?? now(),
                        ]
                    );
                }

            } catch (Throwable $e) {

                Log::error('Failed to fetch articles from provider.', [
                    'provider' => get_class($provider),
                    'message'  => $e->getMessage(),
                ]);

                continue;
            }
        }
    }
}
