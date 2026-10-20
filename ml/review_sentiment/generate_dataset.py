
import random
import re
from pathlib import Path

import pandas as pd

random.seed(42)

OUTPUT_FILE = Path(__file__).parent / "data" / "sentiment_reviews.csv"

products = [
    "yoga mat", "kettlebell", "protein bar", "protein powder",
    "sportswear", "gym gloves", "fitness equipment",
    "sports shoes", "resistance bands", "dumbbells",
]

# Each class uses distinct wording and a clear sentiment.
templates = {
    "positive": [
        ("I love this {product}; it is {quality}.", "quality"),
        ("This {product} works {performance}.", "performance"),
        ("I would recommend this {product} to everyone.", "recommend"),
        ("I am happy with my {product} purchase.", "happy"),
        ("This {product} is worth buying.", "worth"),
        ("I am impressed with this {product}.", "impressed"),
        ("My {product} is excellent and reliable.", "reliable"),
        ("I would gladly buy this {product} again.", "again"),
        ("This {product} exceeded my expectations.", "expectations"),
        ("I am delighted with the quality of this {product}.", "delighted"),
    ],
    "mixed": [
        ("This {product} is useful, but it is too expensive.", "price"),
        ("I like this {product}, but the quality is average.", "quality"),
        ("This {product} works, although it needs improvement.", "improvement"),
        ("The {product} is acceptable, but not impressive.", "acceptable"),
        ("This {product} has good features but poor packaging.", "packaging"),
        ("The {product} is comfortable, but the material feels ordinary.", "material"),
        ("I am partly satisfied with this {product}.", "partly"),
        ("This {product} is decent, but I expected more.", "expected"),
        ("The {product} performs well, but costs too much.", "cost"),
        ("This {product} is fine, although some details need work.", "details"),
    ],
    "negative": [
        ("I regret buying this {product}.", "regret"),
        ("This {product} is poor quality and disappointing.", "quality"),
        ("I would not recommend this {product}.", "recommend"),
        ("This {product} stopped working after a few uses.", "broken"),
        ("I am unhappy with this {product}.", "unhappy"),
        ("This {product} is not worth the money.", "worth"),
        ("I am disappointed with this {product}.", "disappointed"),
        ("This {product} feels uncomfortable and poorly made.", "uncomfortable"),
        ("I would not buy this {product} again.", "again"),
        ("This {product} failed to meet my expectations.", "expectations"),
    ],
    "neutral": [
        ("I received the {product} yesterday.", "received"),
        ("The {product} arrived in a cardboard box.", "box"),
        ("The product label identifies this item as {product}.", "label"),
        ("I ordered the {product} on Monday.", "ordered"),
        ("The package contains one {product}.", "package"),
        ("The {product} is listed in the fitness category.", "category"),
        ("The box for the {product} includes an instruction booklet.", "booklet"),
        ("The {product} is available in several sizes.", "sizes"),
        ("The product page lists the dimensions of the {product}.", "dimensions"),
        ("I purchased the {product} last week.", "purchased"),
    ],
}

# Add controlled variations without changing the sentiment.
prefixes = [
    "Overall, ",
    "In my experience, ",
    "After trying it, ",
    "For everyday use, ",
    "Honestly, ",
    "So far, ",
    "From my experience, ",
    "After using it, ",
    "Personally, ",
    "In general, ",
]

suffixes = [
    "",
    " I noticed this during regular use.",
    " This is my experience with the item.",
    " I considered its performance carefully.",
    " This describes my experience so far.",
]

ratings = {
    "positive": [4, 5],
    "mixed": [3],
    "negative": [1, 2],
    "neutral": [3],
}

rows = []
seen_reviews = set()

for sentiment, class_templates in templates.items():
    class_seen = set()

    # Each template gets its own group for grouped evaluation.
    for template_index, (template, template_tag) in enumerate(class_templates):
        for product in products:
            for prefix in prefixes:
                for suffix in suffixes:
                    fields = {
    "product": product,
    "quality": "excellent",
    "performance": "very well",
}

                    review = f"{prefix}{template.format(**fields)}{suffix}"

                    review = re.sub(r"\s+", " ", review).strip()

                    if review in seen_reviews:
                        continue

                    seen_reviews.add(review)
                    class_seen.add(review)

                    rows.append({
                        "review": review,
                        "rating": random.choice(ratings[sentiment]),
                        "sentiment": sentiment,
                        "template_group": f"{sentiment}_{template_index}",
                        "is_synthetic": True,
                    })

    print(f"{sentiment}: {len(class_seen)} unique reviews")

random.shuffle(rows)

df = pd.DataFrame(rows)
OUTPUT_FILE.parent.mkdir(parents=True, exist_ok=True)
df.to_csv(OUTPUT_FILE, index=False, encoding="utf-8")

print(f"\nDataset created: {OUTPUT_FILE}")
print(f"Total reviews: {len(df)}")
print("\nClass distribution:")
print(df["sentiment"].value_counts())
print("\nUnique reviews:", df["review"].nunique())
print("Duplicate reviews:", df["review"].duplicated().sum())
print("\nSynthetic data only: validate on real reviews before deployment.")
print("\nSample records:")
print(df.head(8).to_string(index=False))
