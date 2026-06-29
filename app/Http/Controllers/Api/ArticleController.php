<?php

namespace App\Http\Controllers\Api;

use App\Filters\ArticleFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleFilterRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Traits\ApiResponse;

class ArticleController extends Controller
{
    use ApiResponse;
    /**
     * Get articles.
     */
    public function index(
        ArticleFilterRequest $request,
        ArticleFilter $filter
    ) {
        $perPage = $request->validated('per_page') ?? 10;

        $articles = $filter
            ->apply(Article::query(), $request->validated())
            ->orderByDesc('published_at')
            ->paginate($perPage);

        return $this->successResponse(
            ArticleResource::collection($articles),
            'Articles fetched successfully.'
        );
    }
}
