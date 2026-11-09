
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demand_forecasts', function (Blueprint $table) {
            $table->id();

            // Product reference; retain forecast if product is deleted.
            $table->foreignId('product_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Preserve product information for forecast history.
            $table->string('product_name');

            // Forecast period.
            $table->date('forecast_month');

            // Forecast and inventory information.
            $table->decimal('predicted_demand', 10, 2);
            $table->unsignedInteger('current_stock')->default(0);
            $table->unsignedInteger('recommended_reorder_quantity')->default(0);

            // Actual sales can be added when the month is complete.
            $table->unsignedInteger('actual_demand')->nullable();

            // Forecast classification.
            $table->string('stock_status')->default('normal');
            $table->string('model_name')->nullable();

            // synthetic or actual
            $table->string('data_source')->default('synthetic');

            // Model evaluation information.
            $table->decimal('mae', 10, 4)->nullable();
            $table->decimal('wape', 10, 4)->nullable();

            $table->timestamps();

            $table->index(['forecast_month', 'data_source']);
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demand_forecasts');
    }
};
