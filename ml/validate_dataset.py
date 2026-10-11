#Checks the interaction dataset for issues such as missing values and invalid interaction counts.

import pandas as pd

file_path = "ml/dataset/recommendation_dataset.csv"

df = pd.read_csv(file_path)

print("===== DATASET VALIDATION =====")

print("\nColumns:")
print(df.columns.tolist())

print("\nNumber of rows:", len(df))

print("\nNumber of users:", df["user_id"].nunique())

print("Number of products:", df["product_id"].nunique())

print("\nTotal views:", df["view_count"].sum())

print("Total add-to-carts:", df["add_to_cart_count"].sum())

print("Total purchases:", df["purchased_count"].sum())

print("\nMissing values:")
print(df.isnull().sum())

print("\nInvalid values:")

print("Invalid views:",
      len(df[~df["view_count"].isin([0, 1])]))

print("Invalid add-to-carts:",
      len(df[~df["add_to_cart_count"].isin([0, 1])]))

print("Invalid purchases:",
      len(df[~df["purchased_count"].isin([0, 1])]))

print("\n===== SAMPLE DATA =====")
print(df.head(10))