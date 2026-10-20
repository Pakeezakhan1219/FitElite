# trains the model using datasets and saves the trained model file.

import pandas as pd
import joblib
from sklearn.neighbors import NearestNeighbors
from sklearn.preprocessing import MinMaxScaler
from sklearn.feature_extraction.text import TfidfVectorizer


# ==========================================
# 1. Load datasets
# ==========================================

interaction_file = "ml/dataset/recommendation_dataset.csv"
product_file = "ml/dataset/products.csv"

df = pd.read_csv(interaction_file)
products = pd.read_csv(product_file)

print("Interaction dataset loaded.")
print("Rows:", len(df))
print("Users:", df["user_id"].nunique())
print("Products with interactions:", df["product_id"].nunique())

print("\nProduct dataset loaded.")
print("Total products:", len(products))


# ==========================================
# 2. Calculate interaction scores
# ==========================================

df["interaction_score"] = (
    df["view_count"] * 1
    + df["add_to_cart_count"] * 3
    + df["purchased_count"] * 5
)


# ==========================================
# 3. Collaborative filtering
# ==========================================

product_user_matrix = df.pivot_table(
    index="product_id",
    columns="user_id",
    values="interaction_score",
    fill_value=0
)

collaborative_model = NearestNeighbors(
    metric="cosine",
    algorithm="brute"
)

collaborative_model.fit(product_user_matrix)

print("\nCollaborative matrix:", product_user_matrix.shape)


# ==========================================
# 4. Prepare product features
# ==========================================

content_data = products[
    ["id", "name", "category_id", "price"]
].copy()

content_data["id"] = content_data["id"].astype(int)
content_data["category_id"] = (
    content_data["category_id"].astype(int)
)
content_data["price"] = content_data["price"].astype(float)

content_data = content_data.set_index("id")
content_data.index.name = "product_id"


# ==========================================
# 5. Category features
# ==========================================

category_features = pd.get_dummies(
    content_data["category_id"],
    prefix="category",
    dtype=float
)

category_features.index = content_data.index


# ==========================================
# 6. Normalize price
# ==========================================

price_scaler = MinMaxScaler()

price_features = pd.DataFrame(
    price_scaler.fit_transform(
        content_data[["price"]]
    ),
    index=content_data.index,
    columns=["price_normalized"]
)


# ==========================================
# 7. TF-IDF product-name features
# ==========================================

tfidf = TfidfVectorizer(
    stop_words="english",
    lowercase=True,
    ngram_range=(1, 2)
)

name_features_array = tfidf.fit_transform(
    content_data["name"].fillna("")
).toarray()

name_features = pd.DataFrame(
    name_features_array,
    index=content_data.index,
    columns=[
        f"name_{word}"
        for word in tfidf.get_feature_names_out()
    ]
)

print("\nTF-IDF features:", name_features.shape)


# ==========================================
# 8. Combine content features
# ==========================================

content_matrix = pd.concat(
    [
        category_features,
        price_features,
        name_features
    ],
    axis=1
)

print("Combined content matrix:", content_matrix.shape)


# ==========================================
# 9. Save model
# ==========================================

model_data = {
    "collaborative_model": collaborative_model,
    "product_user_matrix": product_user_matrix,
    "content_matrix": content_matrix,
    "products": products,
    "price_scaler": price_scaler,
    "tfidf": tfidf,
    "collaborative_weight": 0.7,
    "content_weight": 0.3
}

joblib.dump(
    model_data,
    "ml/recommender_model.pkl"
)

print("\n===================================")
print("Hybrid ML model retrained!")
print("Features: KNN + Category + Price + TF-IDF")
print("File: ml/recommender_model.pkl")
print("===================================")