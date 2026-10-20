import joblib
import pandas as pd

model_data = joblib.load("ml/recommender_model.pkl")

model = model_data["model"]
matrix = model_data["product_user_matrix"]

user_id = 4

df = pd.read_csv("ml/recommendations/dataset/recommendation_dataset.csv")

user_history = set(
    df[df["user_id"] == user_id]["product_id"].astype(int)
)

print("User 4 history:")
print(sorted(user_history))

print("\nSimilarity of User 4's products to ALL other products:")

for product_id in sorted(user_history):

    product_index = matrix.index.get_loc(product_id)

    vector = matrix.iloc[
        product_index
    ].values.reshape(1, -1)

    distances, indices = model.kneighbors(
        vector,
        n_neighbors=len(matrix)
    )

    print(f"\nFrom Product {product_id}:")

    count = 0

    for distance, index in zip(
        distances[0],
        indices[0]
    ):

        other_product = int(matrix.index[index])

        if other_product in user_history:
            continue

        similarity = 1 - distance

        print(
            f"Product {other_product} "
            f"| similarity: {similarity:.4f}"
        )

        count += 1

        if count == 5:
            break