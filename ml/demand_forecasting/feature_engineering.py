
import pandas as pd


def create_features(df):

    df = df.copy()

    df["month"] = pd.to_datetime(df["month"])

    df = df.sort_values(
        ["product_id", "month"]
    ).reset_index(drop=True)

    # Calendar features
    df["month_number"] = df["month"].dt.month

    df["month_sin"] = (
        __import__("numpy").sin(
            2 * __import__("numpy").pi * df["month_number"] / 12
        )
    )

    df["month_cos"] = (
        __import__("numpy").cos(
            2 * __import__("numpy").pi * df["month_number"] / 12
        )
    )

    # Previous sales for each product
    for lag in [1, 2, 3]:
        df[f"lag_{lag}"] = (
            df.groupby("product_id")["units_sold"].shift(lag)
        )

    # Moving averages must exclude the current month's sales
    df["rolling_mean_3"] = (
        df.groupby("product_id")["units_sold"]
        .transform(
            lambda series: series.shift(1).rolling(3).mean()
        )
    )

    df["rolling_mean_6"] = (
        df.groupby("product_id")["units_sold"]
        .transform(
            lambda series: series.shift(1).rolling(6).mean()
        )
    )

    df = df.dropna().reset_index(drop=True)

    return df


FEATURE_COLUMNS = [
    "product_id",
    "month_number",
    "month_sin",
    "month_cos",
    "lag_1",
    "lag_2",
    "lag_3",
    "rolling_mean_3",
    "rolling_mean_6",
]
