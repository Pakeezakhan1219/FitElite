<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Throwable;
use App\Models\Product;


class ProductRecommendationController extends Controller
{
    public function index(Request $request){
      $userId = (int) $request->user()->id;
      $python ='python';

      $process = new Process([
        $python,
        base_path('ml/recommendations/recommend.py'),
        (string)$userId,
        '--json',
      ],
      base_path());


        try {
            $process->mustRun();

            $recommendations = json_decode(
                $process->getOutput(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!is_array($recommendations)) {
                throw new \RuntimeException(
                    'Invalid recommendation response.'
                );
            }

            $productIds = array_column($recommendations, 'id');

            $productsById = Product::whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            // Preserve the order returned by the ML model.
            $products = collect($productIds)
                ->map(fn ($id) => $productsById->get($id))
                ->filter()
                ->values();

        } catch (Throwable $e) {
            report($e);

            $products = collect();
        }

        return view(
            'customer.recommendations.index',
            compact('products')
        );
    
    }
}
