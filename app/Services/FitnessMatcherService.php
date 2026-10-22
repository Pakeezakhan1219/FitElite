<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Throwable;

class FitnessMatcherService
{
    public function getRecommendations(array $quiz): array
    {
        try {
            $products = Product::with('category')
                ->get()
                ->map(function (Product $product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'category' => $product->category?->name
                            ?? 'Uncategorized',
                        'price' => $product->price,
                        'stock' => $product->stock,
                        'image' => $product->image,
                    ];
                })
                ->values()
                ->all();

            $payload = array_merge($quiz, [
                'products' => $products,
            ]);

            $process = new Process([
                base_path('ml/.venv/Scripts/python.exe'),
                base_path(
                    'ml/fitness_matcher/scripts/predict.py'
                ),
                json_encode(
                    $payload,
                    JSON_THROW_ON_ERROR
                ),
            ]);

            $process->setWorkingDirectory(base_path());

            $process->setEnv([
                'PYTHONIOENCODING' => 'utf-8',
                'SYSTEMROOT' => 'C:\\Windows',
                'WINDIR' => 'C:\\Windows',
                'PATH' => (getenv('PATH') ?: '')
                    . ';C:\\Windows\\System32;C:\\Windows',
            ]);

            $process->setTimeout(120);
            $process->run();

            if (! $process->isSuccessful()) {
                Log::error('Fitness matcher Python script failed', [
                    'error' => $process->getErrorOutput(),
                    'output' => $process->getOutput(),
                ]);

                return [
                    'success' => false,
                    'error' => 'Could not generate recommendations.',
                    'recommendations' => [],
                ];
            }

           $result = json_decode(
    $process->getOutput(),
    true,
    512,
    JSON_THROW_ON_ERROR
);

if (
    ! empty($result['success']) &&
    ! empty($result['recommendations'])
) {
    $imagePaths = Product::whereIn(
        'id',
        collect($result['recommendations'])
            ->pluck('id')
            ->filter()
            ->all()
    )->pluck('image', 'id');

    foreach ($result['recommendations'] as &$recommendation) {
        $id = $recommendation['id'] ?? null;

        $recommendation['image'] = $id !== null
            ? ($imagePaths[$id] ?? null)
            : null;
    }

    unset($recommendation);
}

return $result;
        } catch (Throwable $exception) {
            Log::error('Fitness matcher integration failed', [
                'message' => $exception->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'An error occurred while generating recommendations.',
                'recommendations' => [],
            ];
        }
    }
}
