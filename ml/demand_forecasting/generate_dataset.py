
import numpy as np
import pandas as pd
from pathlib import Path

# Reproducible synthetic training data
np.random.seed(42)

BASE_DIR = Path(__file__).resolve().parent
OUTPUT_FILE = BASE_DIR / "training_sales.csv"

products = [
    (1, "Whey Protein Powder", 30),
    (2, "Dumbbells", 18),
    (3, "Yoga Mat", 24),
    (4, "Resistance Bands", 35),
    (5, "Running Shoes", 20),
    (6, "Gym Gloves", 28),
    (7, "Protein Shaker", 40),
    (8, "Treadmill", 8),
    (9, "Sports Bottle", 32),
    (10, "Skipping Rope", 25),
]

months = pd.date_range(
    start="2023-01-01",
    periods=36,
    freq="MS"
)

records = []

for product_id, product_name, base_demand in products:

    product_factor = np.random.uniform(0.85, 1.15)

    for index, month in enumerate(months):

        month_number = month.month

        # Seasonal demand pattern
        seasonal_factor = (
            1 + 0.20 * np.sin(2 * np.pi * month_number / 12)
        )

        # Gradual sales growth
        growth_factor = 1 + (index * 0.008)

        expected_demand = (
            base_demand
            * product_factor
            * seasonal_factor
            * growth_factor
        )

        noise = np.random.normal(0, 3)

        units_sold = max(
            0,
            int(round(expected_demand + noise))
        )

        records.append({
            "product_id": product_id,
            "product_name": product_name,
            "month": month.strftime("%Y-%m-%d"),
            "units_sold": units_sold
        })

df = pd.DataFrame(records)

df.to_csv(OUTPUT_FILE, index=False)

print("Synthetic dataset generated successfully!")
print("File:", OUTPUT_FILE)
print("Total records:", len(df))
print("Products:", df["product_id"].nunique())
print("Months:", df["month"].nunique())

print("\nSample records:")
print(df.head(10).to_string(index=False))

