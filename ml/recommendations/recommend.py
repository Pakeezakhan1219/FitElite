#loads the trained model takes a user id generates recommendationsand outputs either readable results or JSON for Laravel.

import sys
import json
import builtins
import joblib
import pandas as pd
import numpy as np


# Keep diagnostic messages separate from JSON output
json_mode = "--json" in sys.argv
original_print = print

if json_mode:
    def log_print(*args, **kwargs):
        kwargs["file"] = sys.stderr
        original_print(*args, **kwargs)

    builtins.print = log_print
    
# ==========================================
# Get user ID
# ==========================================
if len(sys.argv) < 2:
    print("Usage: python ml/recommendations/recommend.py USER_ID")
    sys.exit(1)

try:
    user_id = int(sys.argv[1])
except ValueError:
    print("Error: User ID must be a number.")
    sys.exit(1)


# ==========================================
# Load trained model
# ==========================================
model_data = joblib.load("ml/recommendations/recommender_model.pkl")

collaborative_model = model_data["collaborative_model"]
product_user_matrix = model_data["product_user_matrix"]
content_matrix = model_data["content_matrix"]
products = model_data["products"]

collaborative_weight = model_data["collaborative_weight"]
content_weight = model_data["content_weight"]


# ==========================================
# Load interaction data
# ==========================================
df = pd.read_csv("ml/recommendations/dataset/recommendation_dataset.csv")

df["interaction_score"] = (
    df["view_count"] * 1
    + df["add_to_cart_count"] * 3
    + df["purchased_count"] * 5
)

# Ensure product IDs have consistent types
df["product_id"] = df["product_id"].astype(int)
products["id"] = products["id"].astype(int)


# ==========================================
# Prepare popular products for fallback
# ==========================================
popular_products = (
    df.groupby("product_id")["interaction_score"]
    .sum()
    .sort_values(ascending=False)
)

popular_products = popular_products[
    popular_products.index.isin(products["id"])
]


def normalize_scores(scores):
    """Scale scores between 0 and 1."""
    if not scores:
        return {}

    max_score = max(scores.values())

    if max_score <= 0:
        return {product_id: 0.0 for product_id in scores}

    return {
        product_id: score / max_score
        for product_id, score in scores.items()
    }


def get_popular_recommendations(excluded_products=None):
    """Recommend popular products, excluding prior interactions."""
    if excluded_products is None:
        excluded_products = set()

    recommendations = []

    for product_id, score in popular_products.items():
        product_id = int(product_id)

        if product_id in excluded_products:
            continue

        recommendations.append((product_id, float(score)))

    if not recommendations:
        return []

    max_score = max(score for _, score in recommendations)

    if max_score > 0:
        recommendations = [
            (product_id, score / max_score)
            for product_id, score in recommendations
        ]

    return recommendations


# ==========================================
# Get user's interaction history
# ==========================================
user_data = df[df["user_id"] == user_id]

print(f"\nUser {user_id}")

if user_data.empty:
    print("No interaction history found.")
    print("Using popular products for this new user.")

    recommendations = get_popular_recommendations()

else:
    user_history = set(user_data["product_id"].astype(int))

    # Combine repeated rows if present
    strongest = (
        user_data.groupby("product_id", as_index=False)["interaction_score"]
        .sum()
        .sort_values("interaction_score", ascending=False)
    )

    print("\nUser's strongest interactions:")

    for _, row in strongest.head(10).iterrows():
        print(
            f"Product {int(row['product_id'])} "
            f"(interaction score: {row['interaction_score']})"
        )

    # ==========================================
    # Collaborative filtering scores
    # ==========================================
    collaborative_scores = {}

    for _, row in strongest.iterrows():
        product_id = int(row["product_id"])

        if product_id not in product_user_matrix.index:
            continue

        product_index = product_user_matrix.index.get_loc(product_id)

        product_vector = (
            product_user_matrix.iloc[product_index]
            .values.reshape(1, -1)
        )

        distances, indices = collaborative_model.kneighbors(
            product_vector,
            n_neighbors=len(product_user_matrix)
        )

        for distance, index in zip(distances[0], indices[0]):
            candidate_id = int(product_user_matrix.index[index])

            if candidate_id in user_history:
                continue

            similarity = max(0.0, 1.0 - float(distance))

            if similarity <= 0:
                continue

            score = similarity * float(row["interaction_score"])

            collaborative_scores[candidate_id] = (
                collaborative_scores.get(candidate_id, 0.0) + score
            )

    # ==========================================
    # Content-based scores
    # ==========================================
    content_scores = {}

    for _, row in strongest.iterrows():
        product_id = int(row["product_id"])

        if product_id not in content_matrix.index:
            continue

        source_vector = content_matrix.loc[product_id].values.astype(float)
        source_norm = np.linalg.norm(source_vector)

        if source_norm == 0:
            continue

        for candidate_id in content_matrix.index:
            candidate_id = int(candidate_id)

            if candidate_id in user_history:
                continue

            candidate_vector = (
                content_matrix.loc[candidate_id].values.astype(float)
            )

            candidate_norm = np.linalg.norm(candidate_vector)

            if candidate_norm == 0:
                continue

            similarity = float(
                np.dot(source_vector, candidate_vector)
                / (source_norm * candidate_norm)
            )

            score = (
                max(0.0, similarity)
                * float(row["interaction_score"])
            )

            content_scores[candidate_id] = (
                content_scores.get(candidate_id, 0.0) + score
            )

    # ==========================================
    # Normalize and combine scores
    # ==========================================
    normalized_collaborative = normalize_scores(collaborative_scores)
    normalized_content = normalize_scores(content_scores)

    all_candidate_ids = (
        set(normalized_collaborative.keys())
        | set(normalized_content.keys())
    )

    final_scores = {}

    for product_id in all_candidate_ids:
        collaborative_score = normalized_collaborative.get(product_id, 0.0)
        content_score = normalized_content.get(product_id, 0.0)

        final_score = (
            collaborative_weight * collaborative_score
            + content_weight * content_score
        )

        final_scores[product_id] = final_score

    recommendations = sorted(
        final_scores.items(),
        key=lambda item: item[1],
        reverse=True
    )

    # Fallback if neither model produces candidates
    if not recommendations:
        print("\nNo hybrid recommendations available.")
        print("Using popular products instead.")

        recommendations = get_popular_recommendations(user_history)



# ==========================================
# Display recommendations or return JSON
# ==========================================
output = []

for product_id, score in recommendations:
    product = products[products["id"] == product_id]

    if product.empty:
        continue

    product = product.iloc[0]

    output.append({
        "id": int(product_id),
        "name": str(product["name"]),
        "category_id": int(product["category_id"]),
        "price": float(product["price"]),
        "score": round(float(score), 4)
    })

    if len(output) == 10:
        break

if json_mode:
    sys.stdout.write(json.dumps(output, ensure_ascii=False))
    sys.stdout.write("\n")
else:
    print("\n===== PRODUCT RECOMMENDATIONS =====")

    if not output:
        print("No recommendations available.")
    else:
        for item in output:
            print(
                f"Product {item['id']} | "
                f"{item['name']} | "
                f"Category {item['category_id']} | "
                f"Price {item['price']} | "
                f"Score {item['score']:.4f}"
            )