import sys
import json
import joblib
import os

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
WRITABLE_DIR = os.path.abspath(os.path.join(BASE_DIR, '../writable'))
VECTORIZER_PATH = os.path.join(WRITABLE_DIR, 'tfidf_vectorizer.pkl')
MODEL_PATH = os.path.join(WRITABLE_DIR, 'sentiment_model.pkl')

def load_vectorizer_and_model():
    try:
        vectorizer = joblib.load(VECTORIZER_PATH)
        model = joblib.load(MODEL_PATH)
        return vectorizer, model
    except Exception as e:
        raise Exception(f"Error loading model files: {str(e)}")

def preprocess_text(text):
    import re
    text = text.lower()
    text = re.sub(r'[^a-z0-9\s]', '', text)
    return text

def classify(text):
    vectorizer, model = load_vectorizer_and_model()
    preprocessed = preprocess_text(text)
    X = vectorizer.transform([preprocessed])
    if hasattr(X, "toarray"):
        X = X.toarray()
    pred = model.predict(X)[0]
    return pred

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps({"error": "No input text provided"}, ensure_ascii=False))
        sys.exit(1)
    input_text = sys.argv[1]
    try:
        label = classify(input_text)
        print(json.dumps({"input": input_text, "label": str(label)}, ensure_ascii=False))
    except Exception as e:
        print(json.dumps({"error": str(e)}, ensure_ascii=False))
        sys.exit(1)