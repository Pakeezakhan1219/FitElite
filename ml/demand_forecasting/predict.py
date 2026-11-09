
import json
import joblib
import numpy as np
import pandas as pd

from pathlib import Path

from feature_engineering import FEATURE_COLUMNS


BASE_DIR = Path(__file__).resolve().parent
MODEL_DIR = BASE_DIR / "models"

MODEL_FILE = MODEL_DIR / "demand_model.pkl"
DATA_FILE = BASE_DIR / "training_sales.csv"

# Load trained model and historical data
model = joblib.load(MODEL_FILE)

df = pd.read_csv(DATA_FILE)
df["month"] = pd.to_datetime(df["month"])

forecasts = []

for product_id, group in df.groupby("product_id"):

    group = group.sort_values("month")

    # Require six months of historical observations
    if len(group) < 6:
        print(f"Skipping product {product_id}: insufficient history")
        continue

    recent = group.tail(6)

    latest_sales = recent["units_sold"].tolist()

    # Determine next forecast month
    last_month = recent["month"].iloc[-1]

    next_month = (
        last_month.to_period("M") + 1
    ).to_timestamp()

    month_number = next_month.month

    # Construct future prediction features
    features = pd.DataFrame([{
        "product_id": str(product_id),
        "month_number": month_number,
        "month_sin": np.sin(
            2 * np.pi * month_number / 12
        ),
        "month_cos": np.cos(
            2 * np.pi * month_number / 12
        ),
        "lag_1": latest_sales[-1],
        "lag_2": latest_sales[-2],
        "lag_3": latest_sales[-3],
        "rolling_mean_3": np.mean(latest_sales[-3:]),
        "rolling_mean_6": np.mean(latest_sales)
    }])[FEATURE_COLUMNS]

    # Generate prediction
    prediction = float(model.predict(features)[0])

    prediction = max(0, prediction)

    forecasts.append({
        "product_id": int(product_id),
        "product_name": group["product_name"].iloc[-1],
        "forecast_month": next_month.strftime("%Y-%m-%d"),
        "predicted_demand": round(prediction, 2),
        "recommended_units": int(np.ceil(prediction)),
        "model": "Linear Regression"
    })


if not forecasts:
    raise ValueError("No products available for forecasting.")

# Save forecast results
forecast_df = pd.DataFrame(forecasts)

csv_file = BASE_DIR / "forecast_results.csv"

forecast_df.to_csv(csv_file, index=False)

json_file = BASE_DIR / "forecast_results.json"

with open(json_file, "w") as file:
    json.dump(forecasts, file, indent=4)

print("\n========== DEMAND FORECAST RESULTS ==========\n")

print(forecast_df.to_string(index=False))

print("\nTotal products forecasted:", len(forecasts))

print("CSV saved:", csv_file)
print("JSON saved:", json_file)
