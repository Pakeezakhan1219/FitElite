
import pandas as pd
import numpy as np
from sklearn.metrics.pairwise import cosine_similarity

# Load dataset
df = pd.read_csv(
    "ml/recommendations/dataset/recommendation_dataset.csv"
)

# Calculate weighted interaction scores
df["score"] = (
    df["view_count"] * 1
    + df["add_to_cart_count"] * 3
    + df["purchased_count"] * 5
)

# Keep positive interactions
df = df[df["score"] > 0].copy()

# Split each user's interactions into train and test
train_parts = []
test_parts = []

for user_id, group in df.groupby("user_id"):
    group = group.sample(frac=1, random_state=42)

    if len(group) < 2:
        train_parts.append(group)
        continue

    n_test = max(1, int(len(group) * 0.2))
    test_parts.append(group.iloc[:n_test])
    train_parts.append(group.iloc[n_test:])

train = pd.concat(train_parts)
test = pd.concat(test_parts) if test_parts else pd.DataFrame()

# Build user-product matrix from training data
matrix = train.pivot_table(
    index="product_id",
    columns="user_id",
    values="score",
    fill_value=0
)

similarity = cosine_similarity(matrix)

product_ids = list(matrix.index)
product_index = {p: i for i, p in enumerate(product_ids)}

# Evaluate top-5 recommendations
precisions = []
recalls = []
ndcgs = []

for user_id in test["user_id"].unique():

    actual = set(
        test[
            (test["user_id"] == user_id) &
            (test["score"] >= 3)
        ]["product_id"]
    )

    if not actual:
        continue

    seen = set(
        train[train["user_id"] == user_id]["product_id"]
    )

    user_scores = matrix[user_id].to_dict()
    candidates = [
        p for p in product_ids if p not in seen
    ]

    scores = []

    for candidate in candidates:
        idx = product_index[candidate]
        score = 0

        for previous in seen:
            if previous not in product_index:
                continue

            prev_idx = product_index[previous]
            score += (
                similarity[idx, prev_idx]
                * user_scores.get(previous, 0)
            )

        scores.append((candidate, score))

    recommendations = [
        p for p, s in sorted(
            scores, key=lambda x: x[1], reverse=True
        )[:5]
    ]

    relevant = [1 if p in actual else 0 for p in recommendations]

    hits = sum(relevant)

    precisions.append(hits / 5)
    recalls.append(hits / len(actual))

    dcg = sum(
        rel / np.log2(i + 2)
        for i, rel in enumerate(relevant)
    )

    ideal = sum(
        1 / np.log2(i + 2)
        for i in range(min(len(actual), 5))
    )

    ndcgs.append(dcg / ideal if ideal else 0)

print("\n===== FITELITE RECOMMENDATION EVALUATION =====")
print("Total interactions:", len(df))
print("Training records:", len(train))
print("Testing records:", len(test))
print("Training percentage:", round(len(train)/len(df)*100, 2))
print("Testing percentage:", round(len(test)/len(df)*100, 2))

print("\nPrecision@5:", round(np.mean(precisions), 4) if precisions else "N/A")
print("Recall@5:", round(np.mean(recalls), 4) if recalls else "N/A")
print("NDCG@5:", round(np.mean(ndcgs), 4) if ndcgs else "N/A")
print("============================================")
