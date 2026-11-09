<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandForecast extends Model
{
    protected $fillable = [
        'product_id',
        'product_name',
        'forecast_month',
        'predicted_demand',
        'current_stock',
        'recommended_reorder_quantity',
        'actual_demand',
        'stock_status',
        'model_name',
        'data_source',
        'mae',
        'wape',
    ];

    protected function casts(): array
    {
        return [
            'forecast_month' => 'date',
            'predicted_demand' => 'decimal:2',
            'current_stock' => 'integer',
            'recommended_reorder_quantity' => 'integer',
            'actual_demand' => 'integer',
            'mae' => 'decimal:4',
            'wape' => 'decimal:4',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
