
from pathlib import Path

import joblib
import pandas as pd

from sklearn.compose import ColumnTransformer
from sklearn.ensemble import RandomForestClassifier
from sklearn.impute import SimpleImputer
from sklearn.metrics import classification_report
from sklearn.model_selection import train_test_split
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder


BASE_DIR = Path(__file__).resolve().parents[1]
DATA_FILE = BASE_DIR / "data" / "fitness_training_data.csv"
MODEL_DIR = BASE_DIR / "models"
MODEL_FILE = MODEL_DIR / "fitness_matcher.joblib"


def main():
    df = pd.read_csv(DATA_FILE)

    features = [
        "goal",
        "level",
        "days_per_week",
        "budget",
        "category",
        "name",
        "price",
        "stock",
    ]
    target = "relevant"

    missing = set(features + [target]) - set(df.columns)
    if missing:
        raise ValueError(
            f"Missing dataset columns: {sorted(missing)}"
        )

    X = df[features].copy()
    y = df[target].astype(int)

    categorical_features = [
        "goal",
        "level",
        "category",
        "name",
    ]
    numeric_features = [
        "days_per_week",
        "budget",
        "price",
        "stock",
    ]

    for column in numeric_features:
        X[column] = pd.to_numeric(X[column], errors="coerce")

    if y.nunique() != 2:
        raise ValueError(
            "Training data must contain both label classes."
        )

    X_train, X_test, y_train, y_test = train_test_split(
        X,
        y,
        test_size=0.25,
        random_state=42,
        stratify=y,
    )

    categorical_pipeline = Pipeline([
        (
            "imputer",
            SimpleImputer(strategy="most_frequent"),
        ),
        (
            "encoder",
            OneHotEncoder(handle_unknown="ignore"),
        ),
    ])

    numeric_pipeline = Pipeline([
        (
            "imputer",
            SimpleImputer(strategy="median"),
        ),
    ])

    preprocessing = ColumnTransformer([
        (
            "categorical",
            categorical_pipeline,
            categorical_features,
        ),
        (
            "numeric",
            numeric_pipeline,
            numeric_features,
        ),
    ])

    model = Pipeline([
        ("preprocessing", preprocessing),
        (
            "classifier",
            RandomForestClassifier(
                n_estimators=200,
                min_samples_leaf=2,
                random_state=42,
                class_weight="balanced",
            ),
        ),
    ])

    model.fit(X_train, y_train)
    predictions = model.predict(X_test)

    print(f"Dataset rows: {len(df)}")
    print(f"Training rows: {len(X_train)}")
    print(f"Test rows: {len(X_test)}")

    print("\nEvaluation on held-out rows:")
    print(
        classification_report(
            y_test,
            predictions,
            labels=[0, 1],
            target_names=[
                "not_relevant",
                "relevant",
            ],
            zero_division=0,
        )
    )

    MODEL_DIR.mkdir(parents=True, exist_ok=True)

    joblib.dump(
        {
            "model": model,
            "features": features,
            "labels": {
                0: "not_relevant",
                1: "relevant",
            },
        },
        MODEL_FILE,
    )

    print(f"\nModel saved to: {MODEL_FILE}")
    print("Training completed successfully.")


if __name__ == "__main__":
    main()
