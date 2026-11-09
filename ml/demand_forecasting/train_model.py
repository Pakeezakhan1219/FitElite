
import json
import joblib
import pandas as pd

from pathlib import Path
from sklearn.compose import ColumnTransformer
from sklearn.impute import SimpleImputer
from sklearn.linear_model import LinearRegression
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error, mean_squared_error
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler

from feature_engineering import create_features, FEATURE_COLUMNS


# --------------------------------------------------
# 1. File paths
# --------------------------------------------------

BASE_DIR = Path(__file__).resolve().parent
DATA_FILE = BASE_DIR / "training_sales.csv"
MODEL_DIR = BASE_DIR / "models"

MODEL_DIR.mkdir(exist_ok=True)

MODEL_FILE = MODEL_DIR / "demand_model.pkl"
METADATA_FILE = MODEL_DIR / "model_metadata.json"


# --------------------------------------------------
# 2. Load dataset
# --------------------------------------------------

print("\nLoading demand forecasting dataset...")

df = pd.read_csv(DATA_FILE)

required_columns = [
    "product_id",
    "product_name",
    "month",
    "units_sold"
]

for column in required_columns:
    if column not in df.columns:
        raise ValueError(f"Missing required column: {column}")

df["month"] = pd.to_datetime(df["month"])
df["product_id"] = df["product_id"].astype(str)
df["units_sold"] = pd.to_numeric(
    df["units_sold"],
    errors="coerce"
)

df = df.dropna(subset=["product_id", "month", "units_sold"])

if df.empty:
    raise ValueError("Dataset is empty after cleaning.")

print(f"Dataset loaded: {len(df)} records")


# --------------------------------------------------
# 3. Feature engineering
# --------------------------------------------------

print("\nCreating forecasting features...")

featured_df = create_features(df)

if featured_df.empty:
    raise ValueError(
        "Not enough historical data to create forecasting features."
    )

X = featured_df[FEATURE_COLUMNS]
y = featured_df["units_sold"]

print(f"Features created: {len(featured_df)} records")


# --------------------------------------------------
# 4. Chronological train/test split
# --------------------------------------------------

split_date = pd.Timestamp("2025-07-01")

train_mask = featured_df["month"] < split_date
test_mask = featured_df["month"] >= split_date

X_train = X.loc[train_mask]
X_test = X.loc[test_mask]

y_train = y.loc[train_mask]
y_test = y.loc[test_mask]

if X_train.empty or X_test.empty:
    raise ValueError(
        "Training or testing data is empty. "
        "Check the dataset dates and split_date."
    )

print(f"Training records: {len(X_train)}")
print(f"Testing records: {len(X_test)}")


# --------------------------------------------------
# 5. Preprocessing
# --------------------------------------------------

categorical_features = ["product_id"]

numeric_features = [
    column
    for column in FEATURE_COLUMNS
    if column not in categorical_features
]

preprocessor = ColumnTransformer(
    transformers=[
        (
            "product",
            OneHotEncoder(handle_unknown="ignore"),
            categorical_features
        ),
        (
            "numeric",
            Pipeline(
                steps=[
                    ("imputer", SimpleImputer(strategy="median")),
                    ("scaler", StandardScaler())
                ]
            ),
            numeric_features
        )
    ]
)


# --------------------------------------------------
# 6. Candidate models
# --------------------------------------------------

models = {
    "Linear Regression": LinearRegression(),

    "Random Forest": RandomForestRegressor(
        n_estimators=200,
        max_depth=8,
        min_samples_leaf=2,
        random_state=42,
        n_jobs=-1
    )
}


# --------------------------------------------------
# 7. Train and evaluate models
# --------------------------------------------------

results = {}

print("\nTraining and comparing models...\n")

for model_name, estimator in models.items():

    pipeline = Pipeline(
        steps=[
            ("preprocessor", preprocessor),
            ("model", estimator)
        ]
    )

    pipeline.fit(X_train, y_train)

    predictions = pipeline.predict(X_test)

    mae = mean_absolute_error(y_test, predictions)

    rmse = mean_squared_error(
        y_test,
        predictions
    ) ** 0.5

    total_actual = y_test.sum()

    if total_actual != 0:
        wape = (
            abs(y_test - predictions).sum()
            / total_actual
        ) * 100
    else:
        wape = 0.0

    results[model_name] = {
        "pipeline": pipeline,
        "mae": float(mae),
        "rmse": float(rmse),
        "wape": float(wape)
    }

    print(f"Model: {model_name}")
    print(f"MAE: {mae:.3f}")
    print(f"RMSE: {rmse:.3f}")
    print(f"WAPE: {wape:.2f}%")
    print("-" * 40)


# --------------------------------------------------
# 8. Select the best model
# --------------------------------------------------

best_model_name = min(
    results,
    key=lambda name: results[name]["mae"]
)

best_model = results[best_model_name]["pipeline"]

best_mae = results[best_model_name]["mae"]
best_rmse = results[best_model_name]["rmse"]
best_wape = results[best_model_name]["wape"]

print(f"\nBest model selected: {best_model_name}")


# --------------------------------------------------
# 9. Retrain best model on all available data
# --------------------------------------------------

print("\nRetraining selected model on complete dataset...")

best_model.fit(X, y)

joblib.dump(best_model, MODEL_FILE)


# --------------------------------------------------
# 10. Save model metadata
# --------------------------------------------------

metadata = {
    "model_name": best_model_name,
    "mae": round(best_mae, 4),
    "rmse": round(best_rmse, 4),
    "wape": round(best_wape, 4),
    "training_records": int(len(X_train)),
    "testing_records": int(len(X_test)),
    "total_records": int(len(featured_df)),
    "training_data": "Synthetic development dataset",
    "evaluation_method": "Chronological train/test split",
    "split_date": split_date.strftime("%Y-%m-%d")
}

with open(METADATA_FILE, "w", encoding="utf-8") as file:
    json.dump(metadata, file, indent=4)


# --------------------------------------------------
# 11. Training summary
# --------------------------------------------------

print("\n" + "=" * 45)
print("DEMAND FORECASTING MODEL TRAINING COMPLETE")
print("=" * 45)

print(f"Selected model: {best_model_name}")
print(f"MAE: {best_mae:.3f}")
print(f"RMSE: {best_rmse:.3f}")
print(f"WAPE: {best_wape:.2f}%")

print(f"\nModel saved at: {MODEL_FILE}")
print(f"Metadata saved at: {METADATA_FILE}")

print("\nNote: Evaluation results are based on synthetic")
print("development data, not actual FitElite sales.")
