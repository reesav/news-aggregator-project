<?php

namespace App\Console\Commands;

use App\Services\News\NewsAggregatorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class FetchNewsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-news-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch articles from all news providers';

    /**
     * Execute the console command.
     */
    public function handle(NewsAggregatorService $aggregator): int
    {
        try {
            Log::info('COMMAND STARTED');

            $this->info('Fetching news...');

            $aggregator->fetchAndStore();

            Log::info('COMMAND FINISHED');

            $this->info('News imported successfully.');

            return self::SUCCESS;

        } catch (\Throwable $e) {
            Log::error('COMMAND FAILED', ['error' => $e->getMessage()]);

            $this->error('News fetch failed: ' . $e->getMessage());

            report($e);

            return self::FAILURE;
        }
    }
}
