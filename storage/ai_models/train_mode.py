import pandas as pd
import numpy as np
from sklearn.linear_model import LinearRegression
import pickle
import os
import warnings
warnings.filterwarnings('ignore')

try:
    # Sample sales data with exactly 100 values
    data = {
        "day": np.arange(1, 101),
        "sales": [9, 13.5, 7, 7.5, 9, 8, 3.5, 13, 6, 5.5, 6.5, 16, 17.5, 8,
          11.5, 4.5, 10, 10.5, 10.5, 15.5, 14.5, 13.5, 18.5, 7.5, 7.5, 3.5, 11, 9,
          11, 3.5, 6, 12.5, 15, 18, 6.5, 7.5, 6.5, 3.5, 13.5, 9, 17, 7,
          8.5, 8, 2, 6, 9, 8, 12, 17, 9.5, 3.5, 4.5, 6.5, 13, 9, 7.5,
          6, 16.5, 10.5, 4, 12, 9.5, 9, 13, 14, 11.5, 7, 10, 8, 0.5, 12,
          16.5, 19.5, 22, 11, 1.5, 18.5, 17, 11, 4.5, 10, 10, 6.5, 8, 9, 7,
          12, 15, 13, 14, 16, 11, 9, 8, 10, 12, 14, 13, 11]
    }

    # Debug print
    print(f"Days length: {len(data['day'])}")
    print(f"Sales length: {len(data['sales'])}")

    # Convert to DataFrame and validate
    df = pd.DataFrame(data)
    if len(df) != 100:
        raise ValueError("Data length must be 100 days")

    # Train model
    X = df["day"].values.reshape(-1, 1)
    y = df["sales"].values
    model = LinearRegression()
    model.fit(X, y)

    # Save model with absolute path
    script_dir = os.path.dirname(os.path.abspath(__file__))
    model_path = os.path.join(script_dir, "sales_prediction_model.pkl")
    with open(model_path, "wb") as f:
        pickle.dump(model, f)
    print(f"Model saved to: {model_path}")

    # Predict future sales
    future_days = np.arange(101, 108).reshape(-1, 1)
    predictions = model.predict(future_days)
    predictions = np.maximum(predictions, 0)  # No negative predictions

    # Display predictions
    df_predictions = pd.DataFrame({
        "day": future_days.flatten(),
        "predicted_sales": np.round(predictions, 2)
    })
    print("\nPredicted Sales for Next 7 Days:")
    print(df_predictions)

except Exception as e:
    print(f"Error: {str(e)}")
