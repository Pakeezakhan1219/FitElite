# A diagnostic script for examining how similar products are to one another based on the model's features.

import joblib
import numpy as np

# Load model
model_data = joblib.load("ml/recommendations/recommender_model.pkl")

model = model_data["model"]
product_user_matrix = model_data["product_user_matrix"]

print("Products:", len(product_user_matrix))

# Test products user 4 interacted with
test_products = [5, 6, 14, 2, 3, 4]

for product_id in test_products:

    if product_id not in product_user_matrix.index:
        continue

    product_index = product_user_matrix.index.get_loc(product_id)

    product_vector = product_user_matrix.iloc[
        product_index
    ].values.reshape(1, -1)

    distances, indices = model.kneighbors(
        product_vector,
        n_neighbors=min(6, len(product_user_matrix))
    )

    print(f"\nProduct {product_id}:")

    for distance, index in zip(distances[0], indices[0]):

        similar_product = product_user_matrix.index[index]

        similarity = 1 - distance

        print(
            f"  Product {similar_product} "
            f"| distance: {distance:.4f} "
            f"| similarity: {similarity:.4f}"
        )