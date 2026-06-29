<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_articles(): void
    {
        Article::factory()->count(3)->create();

        $response = $this->getJson('/api/articles');

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Articles fetched successfully.',
            ])
            ->assertJsonCount(3, 'data');
    }

    public function test_can_search_articles(): void
    {
        Article::factory()->create([
            'title' => 'Laravel News',
        ]);

        Article::factory()->create([
            'title' => 'Football News',
        ]);

        $response = $this->getJson('/api/articles?search=Laravel');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment([
                'title' => 'Laravel News',
            ]);
    }

    public function test_can_filter_articles_by_source(): void
    {
        Article::factory()->create([
            'source' => 'BBC News',
        ]);

        Article::factory()->create([
            'source' => 'The Guardian',
        ]);

        $response = $this->getJson('/api/articles?source=BBC News');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment([
                'source' => 'BBC News',
            ]);
    }

    public function test_can_filter_articles_by_category(): void
    {
        Article::factory()->create([
            'category' => 'Technology',
        ]);

        Article::factory()->create([
            'category' => 'Sports',
        ]);

        $response = $this->getJson('/api/articles?category=Technology');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment([
                'category' => 'Technology',
            ]);
    }

    public function test_can_filter_articles_by_date(): void
    {
        Article::factory()->create([
            'published_at' => '2026-06-28 10:00:00',
        ]);

        Article::factory()->create([
            'published_at' => '2026-06-27 10:00:00',
        ]);

        $response = $this->getJson('/api/articles?date=2026-06-28');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_can_paginate_articles(): void
    {
        Article::factory()->count(15)->create();

        $response = $this->getJson('/api/articles?per_page=5');

        $response
            ->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_returns_validation_error_for_invalid_per_page(): void
    {
        $response = $this->getJson('/api/articles?per_page=101');

        $response->assertStatus(422);
    }

    public function test_returns_empty_data_when_no_articles_match(): void
    {
        Article::factory()->create([
            'source' => 'BBC News',
        ]);

        $response = $this->getJson('/api/articles?source=CNN');

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Articles fetched successfully.',
                'data' => [],
            ]);
    }
}
