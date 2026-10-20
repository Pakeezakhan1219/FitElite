
from pathlib import Path

import joblib
import pandas as pd

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import (
    accuracy_score,
    classification_report,
    confusion_matrix,
)
from sklearn.model_selection import StratifiedGroupKFold
from sklearn.pipeline import Pipeline

# Project paths
BASE_DIR = Path(__file__).resolve().parents[1]
DATA_FILE = BASE_DIR / "data" / "sentiment_reviews.csv"
MODEL_DIR = BASE_DIR / "models"
MODEL_FILE = MODEL_DIR / "sentiment_model.joblib"

# Load and validate dataset
df = pd.read_csv(DATA_FILE)

required_columns = {"review", "sentiment"}
if not required_columns.issubset(df.columns):
    raise ValueError(
        "Dataset must contain 'review' and 'sentiment' columns."
    )

df = df.dropna(subset=["review", "sentiment"]).copy()
df["review"] = df["review"].astype(str).str.strip()
df["sentiment"] = df["sentiment"].astype(str).str.strip()
df = df[df["review"] != ""]

if df["sentiment"].nunique() < 2:
    raise ValueError("At least two sentiment classes are required.")

X = df["review"]
y = df["sentiment"]

# Product-prefixed versions of the same template must stay together.
# Example:
# "Dumbbells: Excellent quality and great performance."
# "Yoga mat: Excellent quality and great performance."
groups = df["template_group"] if "template_group" in df.columns else df["review"]
print(f"Total examples: {len(df)}")
print(f"Unique review templates: {groups.nunique()}")
print("\nDataset class counts:")
print(y.value_counts())

# Keep identical templates out of both training and testing.
splitter = StratifiedGroupKFold(
    n_splits=5,
    shuffle=True,
    random_state=42,
)

train_indices, test_indices = next(
    splitter.split(X, y, groups=groups)
)

X_train = X.iloc[train_indices]
X_test = X.iloc[test_indices]
y_train = y.iloc[train_indices]
y_test = y.iloc[test_indices]

def build_model():
    return Pipeline([
        (
            "tfidf",
            TfidfVectorizer(
                lowercase=True,
                ngram_range=(1, 2),
                max_features=5000,
            ),
        ),
        (
            "classifier",
            LogisticRegression(
                max_iter=1000,
                random_state=42,
            ),
        ),
    ])

# Train only on the training portion for honest evaluation.
evaluation_model = build_model()
evaluation_model.fit(X_train, y_train)

predictions = evaluation_model.predict(X_test)

print(f"\nTraining examples: {len(X_train)}")
print(f"Testing examples: {len(X_test)}")
print(
    "Test accuracy on held-out templates: "
    f"{accuracy_score(y_test, predictions):.2%}"
)

print("\nClassification report:")
print(
    classification_report(
        y_test,
        predictions,
        zero_division=0,
    )
)

labels = sorted(y.unique())
matrix = confusion_matrix(y_test, predictions, labels=labels)

print("\nConfusion matrix (rows = actual, columns = predicted):")
print(pd.DataFrame(
    matrix,
    index=[f"Actual {label}" for label in labels],
    columns=[f"Predicted {label}" for label in labels],
))

# After evaluation, retrain the production model on all available data.
final_model = build_model()
final_model.fit(X, y)

MODEL_DIR.mkdir(parents=True, exist_ok=True)
joblib.dump(final_model, MODEL_FILE)

print(f"\nFinal model trained on all {len(X)} examples.")
print(f"Model saved to: {MODEL_FILE}")
