<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' =>  'string|max:500',

        ]);

        Review::create([
            'user_id' => Auth::user()->id,
            'product_id' => $product->id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }

    public function destroy(Review $review)
{
    // Only the review owner can delete it
    if ($review->user_id !== Auth::user()->id) {
        abort(403);
    }

    $review->delete();

    return back()->with('success', 'Review deleted successfully.');
}

}
