<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Throwable;

class RecommendationService
{
    public function getRecommendations(
        int $userId,
        int $limit = 6
    ): Collection {
        try {
            $process = new Process([
                config('services.ml.python'),
                base_path('ml/recommendations/recommend.py'),
                (string) $userId,
                '--json',
            ]);



            $process->setWorkingDirectory(base_path());

            $process->setEnv([
                'PYTHONIOENCODING' => 'utf-8',
                'SYSTEMROOT' => 'C:\\Windows',
                'WINDIR' => 'C:\\Windows',
                'PATH' => (getenv('PATH') ?: '') . ';C:\\Windows\\System32;C:\\Windows',
            ]);


            $process->setTimeout(30);


            Log::info('Recommendation Python executable', [
                'python' => config('services.ml.python'),
                'script' => base_path('ml/recommendations/recommend.py'),
                'user_id' => $userId,
            ]);


            $process->run();


            if (! $process->isSuccessful()) {
                Log::error('ML recommendation script failed', [
                    'error' => $process->getErrorOutput(),
                ]);

                return collect();
            }

            $recommendations = json_decode(
                $process->getOutput(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $productIds = collect($recommendations)
                ->pluck('id')
                ->filter()
                ->unique()
                ->take($limit)
                ->values();

            if ($productIds->isEmpty()) {
                return collect();
            }

            $products = Product::whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            return $productIds
                ->map(fn($id) => $products->get($id))
                ->filter()
                ->values();
        } catch (Throwable $exception) {
            Log::error('Could not load ML recommendations', [
                'message' => $exception->getMessage(),
            ]);

            return collect();
        }
    }
}
