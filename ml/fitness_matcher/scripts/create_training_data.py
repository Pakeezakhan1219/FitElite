
import csv
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parents[1]
CATALOG_FILE = BASE_DIR / "data" / "product_catalog.csv"
OUTPUT_FILE = BASE_DIR / "data" / "fitness_training_data.csv"

# Curated product labels for each fitness goal.
GOAL_PRODUCTS = {
    "fat_loss": {
        "Resistance Bands Set",
        "Ab Roller Wheel",
        "Digital Skipping Rope",
        "Running Shoes",
        "Smart Fitness Watch",
        "Sports Water Bottle",
        "Yoga Mat",
        "Kettlebell 12kg",
    },
    "muscle_gain": {
        "Whey Protein Powder",
        "Chocolate Whey Protein",
        "Creatine Monohydrate",
        "Adjustable Dumbbells",
        "Kettlebell 12kg",
        "Olympic Barbell",
        "Resistance Bands Set",
        "Gym Gloves",
    },
    "endurance": {
        "Running Shoes",
        "Digital Skipping Rope",
        "Smart Fitness Watch",
        "Sports Water Bottle",
        "Running Waist Bag",
        "Performance T-Shirt",
        "Training Shorts",
        "Football",
        "Basketball",
    },
    "flexibility": {
        "Yoga Mat",
        "Yoga Blocks",
        "Pilates Ball",
        "Foam Exercise Mat",
        "Stretching Strap",
        "Foam Roller",
        "Massage Ball",
        "Resistance Recovery Band",
        "Resistance Bands Set",
    },
}


def is_relevant(goal, product_name):
    return int(product_name.strip() in GOAL_PRODUCTS[goal])


def main():
    if not CATALOG_FILE.exists():
        raise FileNotFoundError(
            f"Product catalog not found: {CATALOG_FILE}"
        )

    with CATALOG_FILE.open(
        "r", newline="", encoding="utf-8-sig"
    ) as file:
        products = list(csv.DictReader(file))

    if not products:
        raise ValueError("The product catalog is empty.")

    rows = []

    for product in products:
        for goal in GOAL_PRODUCTS:
            rows.append({
                "goal": goal,
                "level": "beginner",
                "days_per_week": 3,
                "product_id": product["id"],
                "name": product["name"],
                "category": product["category"],
                "description": product["description"],
                "price": product["price"],
                "stock": product["stock"],
                "relevant": is_relevant(
                    goal, product["name"]
                ),
            })

    OUTPUT_FILE.parent.mkdir(parents=True, exist_ok=True)

    with OUTPUT_FILE.open(
        "w", newline="", encoding="utf-8"
    ) as file:
        writer = csv.DictWriter(
            file, fieldnames=list(rows[0].keys())
        )
        writer.writeheader()
        writer.writerows(rows)

    print(f"Products loaded: {len(products)}")
    print(f"Training examples: {len(rows)}")
    print(f"Relevant examples: {sum(r['relevant'] for r in rows)}")
    print(f"Not relevant: {sum(1 - r['relevant'] for r in rows)}")
    print(f"Saved to: {OUTPUT_FILE}")


if __name__ == "__main__":
    main()
import csv
import random
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parents[1]
CATALOG_FILE = BASE_DIR / "data" / "product_catalog.csv"
OUTPUT_FILE = BASE_DIR / "data" / "fitness_training_data.csv"

ROWS_TO_GENERATE = 3000
SEED = 42

GOALS = ["fat_loss", "muscle_gain", "endurance", "flexibility"]
LEVELS = ["beginner", "intermediate", "advanced"]


CATEGORY_GOALS = {
    "Protein & Supplements": {"muscle_gain"},
    "Fitness Equipment": {"fat_loss", "muscle_gain", "endurance"},
    "Gym Accessories": {"muscle_gain"},
    "Sportswear": {"endurance"},
    "Running & Cardio": {"fat_loss", "endurance"},
    "Yoga & Fitness": {"fat_loss", "flexibility"},
    "Outdoor Sports": {"endurance"},
    "Recovery & Wellness": {"flexibility"},
}

KEYWORDS = {
    "fat_loss": [
        "running shoes", "skipping rope", "resistance bands",
        "ab roller", "kettlebell", "fitness watch",
    ],
    "muscle_gain": [
        "protein", "creatine", "barbell", "dumbbell",
        "kettlebell", "lifting", "weightlifting",
    ],
    "endurance": [
        "running", "skipping rope", "fitness watch",
        "football", "basketball", "volleyball",
    ],
    "flexibility": [
        "yoga", "stretching", "pilates", "foam roller",
        "massage ball", "recovery band",
    ],
}



def label_product(goal, category, name, price, stock,
                  level, days, budget):
    name_lower = name.lower()
    score = 0

    if goal in CATEGORY_GOALS.get(category, set()):
        score += 3

    if any(word in name_lower for word in KEYWORDS[goal]):
        score += 2

    if budget is not None:
        score += 1 if price <= budget else -2

    if stock <= 0:
        return 0

    if goal == "muscle_gain" and level == "beginner":
        if "protein" in name_lower or "resistance band" in name_lower:
            score += 1

    if goal == "endurance" and days >= 4:
        if "running" in name_lower or "skipping" in name_lower:
            score += 1

    if goal == "flexibility" and level == "beginner":
        if "yoga" in name_lower or "stretching" in name_lower:
            score += 1

    return int(score >= 3)


def main():
    random.seed(SEED)

    with CATALOG_FILE.open(
        "r", newline="", encoding="utf-8-sig"
    ) as file:
        products = list(csv.DictReader(file))

    if not products:
        raise ValueError("The product catalog is empty.")

    rows = []

    for _ in range(ROWS_TO_GENERATE):
        product = random.choice(products)
        goal = random.choice(GOALS)
        level = random.choice(LEVELS)
        days = random.randint(1, 7)
        budget = random.choice([
            None, 1500, 3000, 5000, 8000,
            10000, 15000, 20000,
        ])

        price = float(product["price"])
        stock = int(product["stock"])

        relevant = label_product(
            goal, product["category"], product["name"],
            price, stock, level, days, budget
        )

        rows.append({
            "goal": goal,
            "level": level,
            "days_per_week": days,
            "budget": "" if budget is None else budget,
            "category": product["category"],
            "name": product["name"],
            "price": price,
            "stock": stock,
            "relevant": relevant,
        })

    with OUTPUT_FILE.open(
        "w", newline="", encoding="utf-8"
    ) as file:
        writer = csv.DictWriter(file, fieldnames=list(rows[0]))
        writer.writeheader()
        writer.writerows(rows)

    positives = sum(row["relevant"] for row in rows)

    print(f"Catalog products: {len(products)}")
    print(f"Training examples: {len(rows)}")
    print(f"Relevant examples: {positives}")
    print(f"Not relevant: {len(rows) - positives}")
    print(f"Saved to: {OUTPUT_FILE}")


if __name__ == "__main__":
    main()
