import sys
import json
import os
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.svm import SVC
from sklearn.metrics import confusion_matrix, classification_report, accuracy_score
import matplotlib.pyplot as plt
import seaborn as sns
import base64
from io import BytesIO
import pickle

# Fix base directory path
script_dir = os.path.dirname(os.path.abspath(__file__))
project_root = os.path.dirname(script_dir)
base_dir = os.path.join(project_root, 'writable')
os.makedirs(base_dir, exist_ok=True)
try:
    # Load matrix TF-IDF dan label y yang sudah disimpan
    X = np.load(os.path.join(base_dir, 'tfidf_matrix.npy'))
    with open(os.path.join(base_dir, 'labels.json'), 'r', encoding='utf-8') as f:
        y = json.load(f)
    # Ambil juga review asli hasil stemming
    with open(os.path.join(base_dir, 'reviews.json'), 'r', encoding='utf-8') as f:
        reviews = json.load(f)
    # Ambil teks yang sudah distandarisasi
    with open(os.path.join(base_dir, 'standardized_reviews.json'), 'r', encoding='utf-8') as f:
        standardized_reviews = json.load(f)

    # Pastikan hanya label Positif/Negatif (jaga-jaga)
    indices = [i for i, label in enumerate(y) if label in ['Positif', 'Negatif']]
    X = np.array([X[i] for i in indices])
    y = [y[i] for i in indices]
    reviews = [reviews[i] for i in indices]
    standardized_reviews = [standardized_reviews[i] for i in indices]

    # Ubah label ke angka: 1=Positif, 0=Negatif
    label_map = {'Positif': 1, 'Negatif': 0}
    y_num = [label_map[label] for label in y]

    # Split data tanpa shuffle agar urutan test set sesuai urutan aslinya
    X_train, X_test, y_train, y_test = train_test_split(X, y_num, test_size=0.2, random_state=42)

    # SVM
    clf = SVC(kernel='linear')
    clf.fit(X_train, y_train)

    # Predict test set
    y_pred = clf.predict(X_test)

    # Evaluasi
    acc = accuracy_score(y_test, y_pred)
    cm = confusion_matrix(y_test, y_pred, labels=[1, 0])
    report = classification_report(y_test, y_pred, target_names=['Negatif', 'Positif'], output_dict=True, zero_division=0)

    # Mapping balik ke string untuk hasil prediksi
    inv_label_map = {1: 'Positif', 0: 'Negatif'}

    # Simpan hasil prediksi test set saja, urut sesuai X_test_review
    hasil_prediksi = [
        {
            'actual': inv_label_map[actual],
            'predicted': inv_label_map[pred],
            'standardized_text': std_text  # Tambahkan teks yang sudah distandarisasi
        }
        for actual, pred, std_text in zip(y_test, y_pred, standardized_reviews)
    ]

    # Plot heatmap confusion matrix
    plt.figure(figsize=(4, 3))
    sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', xticklabels=['Positif', 'Negatif'], yticklabels=['Positif', 'Negatif'])
    plt.xlabel('Predicted')
    plt.ylabel('Actual')
    plt.title('Confusion Matrix')
    buf = BytesIO()
    plt.tight_layout()
    plt.savefig(buf, format='png')
    plt.close()
    buf.seek(0)
    img_base64 = base64.b64encode(buf.read()).decode('utf-8')

    # Output hasil klasifikasi
    result = {
        'total_data': len(X),
        'train_size': len(X_train),
        'test_size': len(X_test),
        'accuracy': acc,
        'confusion_matrix': cm.tolist(),
        'classification_report': report,
        'heatmap_base64': img_base64,
        'hasil_prediksi': hasil_prediksi
    }

    # Simpan ke file JSON agar bisa dibaca ulang oleh PHP
    output_path = os.path.join(base_dir, 'output_klasifikasi.json')
    with open(output_path, 'w', encoding='utf-8') as f:
        json.dump(result, f, ensure_ascii=False, indent=2)

    print(json.dumps(result, ensure_ascii=False))

    # Simpan model SVM ke file pkl
    model_path = os.path.join(base_dir, 'sentiment_model.pkl')
    with open(model_path, 'wb') as f:
        pickle.dump(clf, f)

except Exception as e:
    error_result = {
        'error': True,
        'message': str(e),
        'type': str(type(e).__name__),
        'base_dir': base_dir
    }
    print(json.dumps(error_result, ensure_ascii=False))
    sys.exit(1) 