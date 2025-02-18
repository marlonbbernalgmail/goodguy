import pickle
import os
import sys
import json

try:
    # Get the script's directory dynamically
    script_dir = os.path.dirname(os.path.abspath(__file__))
    model_path = os.path.join(script_dir, "sales_prediction_model.pkl")  # ✅ Correct file name

    # Ensure the model file exists
    if not os.path.exists(model_path):
        print(json.dumps({"error": f"Model file not found at {model_path}"}))
        sys.exit(1)

    # Load the model
    with open(model_path, "rb") as f:
        model = pickle.load(f)

    # Read input parameter (number of days)
    days = int(sys.argv[1]) if len(sys.argv) > 1 else 7
    future_days = [[i] for i in range(101, 101 + days)]
    
    # Ensure the model predicts successfully
    predictions = model.predict(future_days).tolist()

    # Print predictions as JSON
    print(json.dumps({"predictions": predictions}))

except Exception as e:
    print(json.dumps({"error": str(e)}))
    sys.exit(1)

