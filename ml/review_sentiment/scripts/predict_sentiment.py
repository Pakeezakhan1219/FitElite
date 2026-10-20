
from pathlib import Path
import sys
import json
import joblib

BASE_DIR = Path(__file__).resolve().parents[1]
MODEL_FILE = BASE_DIR / "models" / "sentiment_model.joblib"

def main():
    review = " ".join(sys.argv[1:]).strip()

    if not review:
        print(json.dumps({"error": "Review text cannot be empty."}))
        sys.exit(1)

    if not MODEL_FILE.exists():
        print(json.dumps({"error": f"Model not found: {MODEL_FILE}"}))
        sys.exit(1)

    model = joblib.load(MODEL_FILE)
    sentiment = model.predict([review])[0]
    probabilities = model.predict_proba([review])[0]
    confidence = float(max(probabilities))

    print(json.dumps({
        "sentiment": str(sentiment),
        "confidence": round(confidence, 4)
    }))

if __name__ == "__main__":
    main()
