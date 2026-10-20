#Exports real product records from your Laravel database into products.csv.

import pandas as pd
import subprocess
import json

print("Exporting FitElite products...")

# Laravel command
command = [
    "php",
    "artisan",
    "tinker",
    "--execute",
    "echo json_encode(App\\Models\\Product::select('id','name','category_id','price')->get()->toArray());"
]

result = subprocess.run(
    command,
    capture_output=True,
    text=True
)

if result.returncode != 0:
    print("Failed to export products.")
    print(result.stderr)
    exit()

# Get JSON from Laravel
output = result.stdout.strip()

# Find JSON portion
start = output.find("[")
end = output.rfind("]") + 1

if start == -1 or end == 0:
    print("Could not find product data.")
    print(output)
    exit()

products = json.loads(
    output[start:end]
)

df = pd.DataFrame(products)

# Keep required columns
df = df[
    [
        "id",
        "name",
        "category_id",
        "price"
    ]
]

# Convert types
df["id"] = df["id"].astype(int)
df["category_id"] = df["category_id"].astype(int)
df["price"] = df["price"].astype(float)

# Save
output_file = "ml/recommendations/dataset/products.csv"

df.to_csv(
    output_file,
    index=False
)

print("\nProducts exported successfully!")
print("Products:", len(df))
print("File:", output_file)

print("\nProduct categories:")
print(
    df.groupby("category_id")
      .size()
      .to_string()
)