<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Services\ReviewSentimentAnalyzer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(
        Request $request,
        Product $product,
        ReviewSentimentAnalyzer $analyzer
    ) {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:500',
        ]);

        // Analyze the review using the working Python service.
        $prediction = $analyzer->analyze($validated['review']);

        // Save the review even if sentiment analysis fails.
        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
            'sentiment' => $prediction['sentiment'] ?? null,
            'sentiment_confidence' => $prediction['confidence'] ?? null,
        ]);

        return back()->with(
            'success',
            $prediction !== null
                ? 'Review submitted and analyzed successfully!'
                : 'Review submitted successfully. Sentiment analysis was unavailable.'
        );
    }

    public function destroy(Review $review)
    {
        // Only the review owner can delete it.
        if ($review->user_id !== Auth::user()->id) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }
}
