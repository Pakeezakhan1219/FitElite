
from pathlib import Path

import joblib
import pandas as pd

BASE_DIR = Path(__file__).resolve().parents[1]
MODEL_FILE = BASE_DIR / "models" / "fitness_matcher.joblib"
CATALOG_FILE = BASE_DIR / "data" / "product_catalog.csv"

bundle = joblib.load(MODEL_FILE)
model = bundle["model"]
features = bundle["features"]

products = pd.read_csv(CATALOG_FILE).fillna("")

test_cases = [
    {
        "goal": "muscle_gain",
        "level": "beginner",
        "days_per_week": 4,
        "budget": 10000,
    },
    {
        "goal": "fat_loss",
        "level": "beginner",
        "days_per_week": 5,
        "budget": 5000,
    },
    {
        "goal": "endurance",
        "level": "intermediate",
        "days_per_week": 5,
        "budget": 8000,
    },
    {
        "goal": "flexibility",
        "level": "beginner",
        "days_per_week": 3,
        "budget": 3000,
    },
]

for quiz in test_cases:
    candidates = products.copy()

    candidates["price"] = pd.to_numeric(
        candidates["price"], errors="coerce"
    )
    candidates["stock"] = pd.to_numeric(
        candidates["stock"], errors="coerce"
    )

    # Exclude unavailable and over-budget products.
    candidates = candidates[
        (candidates["stock"] > 0)
        & (candidates["price"] <= quiz["budget"])
    ].copy()

    if candidates.empty:
        print(f"\nGoal: {quiz['goal']}")
        print("No in-stock products fit this budget.")
        continue

    candidates["goal"] = quiz["goal"]
    candidates["level"] = quiz["level"]
    candidates["days_per_week"] = quiz["days_per_week"]
    candidates["budget"] = quiz["budget"]

    X = candidates[features]
    probabilities = model.predict_proba(X)

    positive_class_index = list(
        model.named_steps["classifier"].classes_
    ).index(1)

    candidates["relevance_score"] = probabilities[
        :, positive_class_index
    ]

    recommendations = candidates.sort_values(
        "relevance_score", ascending=False
    ).head(5)

    print(f"\n{'=' * 45}")
    print(f"Goal: {quiz['goal']}")
    print(f"Level: {quiz['level']}")
    print(f"Budget: Rs. {quiz['budget']}")
    print("\nTop recommendations:")

    for _, product in recommendations.iterrows():
        print(
            f"- {product['name']} | "
            f"Rs. {product['price']:.0f} | "
            f"Score: {product['relevance_score']:.1%}"
        )

print("\nRecommendation tests completed.")
