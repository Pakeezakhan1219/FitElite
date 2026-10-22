
import sys
import json
from pathlib import Path

import joblib
import pandas as pd

BASE_DIR = Path(__file__).resolve().parents[1]
MODEL_FILE = BASE_DIR / "models" / "fitness_matcher.joblib"
CATALOG_FILE = BASE_DIR / "data" / "product_catalog.csv"


def main():
    # Read quiz answers and optional live products from Laravel.
    payload = json.loads(sys.argv[1])

    goal = payload["goal"]
    level = payload["level"]
    days_per_week = int(payload["days_per_week"])
    budget = payload.get("budget")

    # Load the existing trained model without retraining it.
    bundle = joblib.load(MODEL_FILE)
    model = bundle["model"]
    features = bundle["features"]

    # Prefer current products supplied by Laravel.
    # Keep CSV fallback for standalone testing.
    live_products = payload.get("products")

    if live_products is not None:
        products = pd.DataFrame(live_products)
    else:
        products = pd.read_csv(CATALOG_FILE)

    required_columns = [
        "id", "name", "category", "price", "stock"
    ]

    for column in required_columns:
        if column not in products.columns:
            raise ValueError(
                f"Missing required product field: {column}"
            )

    products["price"] = pd.to_numeric(
        products["price"], errors="coerce"
    )
    products["stock"] = pd.to_numeric(
        products["stock"], errors="coerce"
    )

    # Exclude unavailable products and invalid prices.
    products = products[
        (products["stock"] > 0)
        & products["price"].notna()
        & products["id"].notna()
    ].copy()

    # Apply the budget when provided.
    if budget is not None and str(budget).strip() != "":
        budget = float(budget)
        products = products[
            products["price"] <= budget
        ].copy()

    if products.empty:
        print(json.dumps({
            "success": True,
            "recommendations": []
        }))
        return

    # Supply quiz answers to each candidate product.
    products["goal"] = goal
    products["level"] = level
    products["days_per_week"] = days_per_week
    products["budget"] = budget

    probabilities = model.predict_proba(products[features])

    positive_index = list(
        model.named_steps["classifier"].classes_
    ).index(1)

    products["score"] = probabilities[:, positive_index]

    results = products.sort_values(
        "score", ascending=False
    ).head(5)

    recommendations = []

    for _, product in results.iterrows():
        recommendations.append({
            "id": int(product["id"]),
            "name": str(product["name"]),
            "category": str(product["category"]),
            "price": float(product["price"]),
            "stock": int(product["stock"]),
            "score": round(
                float(product["score"]) * 100, 2
            ),
        })

    print(json.dumps({
        "success": True,
        "recommendations": recommendations
    }))


if __name__ == "__main__":
    try:
        main()
    except Exception as error:
        print(json.dumps({
            "success": False,
            "error": str(error)
        }))
        sys.exit(1)
