import pandas as pd
import numpy as np

from sklearn.neighbors import NearestNeighbors
from sklearn.preprocessing import MinMaxScaler
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

# Configuration
K = 5
COLLABORATIVE_WEIGHT = 0.7
CONTENT_WEIGHT = 0.3

# Load datasets
df = pd.read_csv(
    "ml/recommendations/dataset/recommendation_dataset.csv"
)
products = pd.read_csv(
    "ml/recommendations/dataset/products.csv"
)

# Same interaction scoring as recommend.py
df["interaction_score"] = (
    df["view_count"] * 1
    + df["add_to_cart_count"] * 3
    + df["purchased_count"] * 5
)

df["user_id"] = df["user_id"].astype(int)
df["product_id"] = df["product_id"].astype(int)
products["id"] = products["id"].astype(int)

# Keep positive interactions
df = df[df["interaction_score"] > 0].copy()

# Split each user's interactions:
# 80% training and approximately 20% testing
train_parts = []
test_parts = []

for _, group in df.groupby("user_id"):
    group = group.sample(frac=1, random_state=42)

    if len(group) < 2:
        train_parts.append(group)
        continue

    n_test = max(1, int(0.20 * len(group)))

    test_parts.append(group.iloc[:n_test])
    train_parts.append(group.iloc[n_test:])

train = pd.concat(train_parts)
test = (
    pd.concat(test_parts)
    if test_parts else pd.DataFrame(columns=df.columns)
)

print("Total interactions:", len(df))
print("Training records:", len(train))
print("Testing records:", len(test))

# Train collaborative filtering ONLY on training data
product_user_matrix = train.pivot_table(
    index="product_id",
    columns="user_id",
    values="interaction_score",
    fill_value=0
)

knn = NearestNeighbors(
    metric="cosine",
    algorithm="brute"
)
knn.fit(product_user_matrix)

# Recreate content-based features using your training script
content_data = products[
    ["id", "name", "category_id", "price"]
].copy()

content_data["category_id"] = (
    content_data["category_id"].astype(int)
)
content_data["price"] = content_data["price"].astype(float)

content_data = content_data.set_index("id")
content_data.index.name = "product_id"

category_features = pd.get_dummies(
    content_data["category_id"],
    prefix="category",
    dtype=float
)

scaler = MinMaxScaler()

price_features = pd.DataFrame(
    scaler.fit_transform(content_data[["price"]]),
    index=content_data.index,
    columns=["price_normalized"]
)

tfidf = TfidfVectorizer(
    stop_words="english",
    lowercase=True,
    ngram_range=(1, 2)
)

name_array = tfidf.fit_transform(
    content_data["name"].fillna("")
).toarray()

name_features = pd.DataFrame(
    name_array,
    index=content_data.index,
    columns=[
        f"name_{word}"
        for word in tfidf.get_feature_names_out()
    ]
)

content_matrix = pd.concat(
    [category_features, price_features, name_features],
    axis=1
)

def normalize_scores(scores):
    if not scores:
        return {}

    maximum = max(scores.values())

    if maximum <= 0:
        return {key: 0.0 for key in scores}

    return {
        key: value / maximum
        for key, value in scores.items()
    }

def recommend_for_user(user_id):
    user_data = train[train["user_id"] == user_id]

    if user_data.empty:
        return []

    user_history = set(user_data["product_id"].astype(int))

    strongest = (
        user_data.groupby("product_id")["interaction_score"]
        .sum()
        .sort_values(ascending=False)
    )

    collaborative_scores = {}
    content_scores = {}

    # Collaborative filtering
    for product_id, interaction_score in strongest.items():
        product_id = int(product_id)

        if product_id not in product_user_matrix.index:
            continue

        vector = product_user_matrix.loc[
            product_id
        ].values.reshape(1, -1)

        distances, indices = knn.kneighbors(
            vector,
            n_neighbors=len(product_user_matrix)
        )

        for distance, index in zip(distances[0], indices[0]):
            candidate_id = int(product_user_matrix.index[index])

            if candidate_id in user_history:
                continue

            similarity = max(0.0, 1.0 - float(distance))

            if similarity <= 0:
                continue

            collaborative_scores[candidate_id] = (
                collaborative_scores.get(candidate_id, 0.0)
                + similarity * float(interaction_score)
            )

    # Content-based filtering
    for product_id, interaction_score in strongest.items():
        product_id = int(product_id)

        if product_id not in content_matrix.index:
            continue

        source = content_matrix.loc[product_id].values.astype(float)
        source_norm = np.linalg.norm(source)

        if source_norm == 0:
            continue

        for candidate_id in content_matrix.index:
            candidate_id = int(candidate_id)

            if candidate_id in user_history:
                continue

            candidate = (
                content_matrix.loc[candidate_id].values.astype(float)
            )
            candidate_norm = np.linalg.norm(candidate)

            if candidate_norm == 0:
                continue

            similarity = float(
                np.dot(source, candidate)
                / (source_norm * candidate_norm)
            )

            content_scores[candidate_id] = (
                content_scores.get(candidate_id, 0.0)
                + max(0.0, similarity) * float(interaction_score)
            )

    # Hybrid scoring: 70% collaborative + 30% content
    collaborative = normalize_scores(collaborative_scores)
    content = normalize_scores(content_scores)

    candidates = set(collaborative) | set(content)

    final_scores = {}

    for product_id in candidates:
        final_scores[product_id] = (
            COLLABORATIVE_WEIGHT
            * collaborative.get(product_id, 0.0)
            + CONTENT_WEIGHT
            * content.get(product_id, 0.0)
        )

    return [
        product_id
        for product_id, score in sorted(
            final_scores.items(),
            key=lambda item: item[1],
            reverse=True
        )[:K]
    ]

# Evaluate recommendations
precisions = []
recalls = []
f1_scores = []
ndcgs = []
hit_rates = []

all_recommended = set()
users_evaluated = 0
users_with_relevant_items = 0
total_relevant = 0

for user_id in sorted(test["user_id"].unique()):
    user_test = test[test["user_id"] == user_id]

    # Relevant held-out products: interaction score >= 3
    relevant = set(
        user_test.loc[
            user_test["interaction_score"] >= 3,
            "product_id"
        ].astype(int)
    )

    recommendations = recommend_for_user(int(user_id))

    users_evaluated += 1
    all_recommended.update(recommendations)

    if not relevant:
        continue

    users_with_relevant_items += 1
    total_relevant += len(relevant)

    hits = len(set(recommendations) & relevant)

    precision = hits / K
    recall = hits / len(relevant)

    f1 = (
        2 * precision * recall / (precision + recall)
        if precision + recall > 0 else 0
    )

    # NDCG@5
    dcg = sum(
        1 / np.log2(rank + 2)
        for rank, product_id in enumerate(recommendations)
        if product_id in relevant
    )

    ideal_hits = min(len(relevant), K)
    idcg = sum(
        1 / np.log2(rank + 2)
        for rank in range(ideal_hits)
    )

    ndcg = dcg / idcg if idcg > 0 else 0

    precisions.append(precision)
    recalls.append(recall)
    f1_scores.append(f1)
    ndcgs.append(ndcg)
    hit_rates.append(1 if hits > 0 else 0)

# Results
print("\n========== HYBRID MODEL EVALUATION ==========")
print("Model: KNN + Content-Based Filtering")
print("Collaborative weight:", COLLABORATIVE_WEIGHT)
print("Content weight:", CONTENT_WEIGHT)
print("Top K:", K)

print("\nUsers evaluated:", users_evaluated)
print("Users with relevant test items:", users_with_relevant_items)
print("Total relevant test items:", total_relevant)

if precisions:
    print("\nPrecision@5: {:.4f} ({:.2f}%)".format(
        np.mean(precisions) , np.mean(precisions) * 100
    ))
    print("Recall@5:    {:.4f} ({:.2f}%)".format(
        np.mean(recalls), np.mean(recalls) * 100
    ))
    print("F1@5:        {:.4f} ({:.2f}%)".format(
        np.mean(f1_scores), np.mean(f1_scores) * 100
    ))
    print("NDCG@5:      {:.4f}".format(np.mean(ndcgs)))
    print("Hit Rate@5:  {:.4f} ({:.2f}%)".format(
        np.mean(hit_rates), np.mean(hit_rates) * 100
    ))
else:
    print("No relevant test items were found.")

coverage = len(all_recommended) / len(products)

print("Catalog Coverage@5: {:.4f} ({:.2f}%)".format(
    coverage, coverage * 100
))
print("Unique recommended products:", len(all_recommended))
print("Total catalog products:", len(products))
print("============================================")
PY


