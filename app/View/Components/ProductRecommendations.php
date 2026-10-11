<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Collection;

class ProductRecommendations extends Component
{
    public Collection $recommendedProducts;

    public function __construct($recommendedProducts = null)
    {
        $this->recommendedProducts = $recommendedProducts ?? collect();
    }

    public function render(): View
    {
        return view('components.product-recommendations');
    }
}

