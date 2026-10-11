<?php

namespace App\Console\Commands;

use App\Services\RecommendationService;
use Illuminate\Console\Command;

class TestRecommendations extends Command
{
    protected $signature = 'recommendations:test {userId=1}';

    protected $description = 'Test the ML product recommendation service';

    public function handle(RecommendationService $service): int
    {
        $userId = (int) $this->argument('userId');

        $this->info("Testing recommendations for user {$userId}...");

        $products = $service->getRecommendations($userId, 6);

        if ($products->isEmpty()) {
            $this->warn('No recommendations returned.');
            $this->line('Check your Python path, ML files, logs, and user interaction data.');

            return self::FAILURE;
        }

        $this->table(
            ['ID', 'Product', 'Price'],
            $products->map(fn ($product) => [
                $product->id,
                $product->name,
                number_format((float) $product->price, 2),
            ])->all()
        );

        $this->info("Success! {$products->count()} recommended products returned.");

        return self::SUCCESS;
    }
}

