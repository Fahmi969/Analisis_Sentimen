import re
import nltk
import sys
import json
import os
import pandas as pd
from collections import Counter
from nltk.corpus import stopwords
from nltk.tokenize import word_tokenize
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from sklearn.feature_extraction.text import TfidfVectorizer
import matplotlib.pyplot as plt
import seaborn as sns
from wordcloud import WordCloud
import base64
from io import BytesIO
import numpy as np
import pickle
import joblib

# Setup NLTK
nltk.download('stopwords', quiet=True)
nltk.download('punkt', quiet=True)

# Stopword dan Stemmer
stop_words = set(stopwords.words('indonesian'))
stemmer = StemmerFactory().create_stemmer()

# Load Lexicon CSV
lexicon_path = os.path.join(os.path.dirname(__file__), 'updated_lexicon_with_more_words.csv')
lexicon_df = pd.read_csv(lexicon_path, encoding='utf-8')
lexicon_dict = dict(zip(lexicon_df['word'], lexicon_df['score']))

def remove_emojis_and_symbols(text):
    emoji_pattern = re.compile("["
        u"\U0001F600-\U0001F64F" # emoticons
        u"\U0001F300-\U0001F5FF" # symbols & pictographs
        u"\U0001F680-\U0001F6FF" # transport & map symbols
        u"\U0001F1E0-\U0001F1FF" # flags (iOS)
        u"\U00002702-\U000027B0"
        u"\U000024C2-\U0001F251"
        "]+", flags=re.UNICODE)
    return emoji_pattern.sub(r'', text)

def remove_repeated_words(text):
    # This function should remove *consecutive* repeated words like "baik baik" -> "baik"
    # The original implementation using Counter(words) would remove all instances if a word appeared more than once,
    # which is not typically what's desired for consecutive repeated words.
    return re.sub(r'\b(\w+)(?:\W+\1\b)+', r'\1', text, flags=re.IGNORECASE)

def split_repeated_words(text):
    # Pisahkan kata duplikat seperti "benarbenar" -> "benar benar"
    return re.sub(r'\b(\w+?)\1\b', r'\1 \1', text)

def standardize_text(text):
    """
    Fungsi khusus untuk standardisasi kata-kata dan frasa
    """
    # Hapus karakter berulang (seperti 'mantulll', 'enak!!!')
    text = re.sub(r'(.)\1{2,}', r'\1', text)
    
    # Hapus kata seru dan tanda baca berlebihan
    text = re.sub(r'(?i)\b(wow|wah|wih|yey|yeay|yeayy|yeayyy|yuk|yukk|yuks|nih|tuh|sih|deh|dong|loh|lohh|lohhh)\b', '', text)
    
    # Tangani frasa dulu (urutan penting!)
    text = re.sub(r'\bthank you\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bthank u\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bthanks ya\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bthanks\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bthnks\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bthnk\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bthx\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\btq\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bty\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmakasih\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmakasi\b', 'terima kasih', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmksh\b', 'terima kasih', text, flags=re.IGNORECASE)
    
    # Standardisasi kata waktu
    text = re.sub(r'\bjam jam\b', 'tepat waktu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjam2\b', 'tepat waktu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjm2\b', 'tepat waktu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjm jm\b', 'tepat waktu', text, flags=re.IGNORECASE)
    
    # Standardisasi kata kualitas
    text = re.sub(r'\bmantull?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmantapp?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmantebb?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmantebb?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmntapp?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmntebb?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmntull?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmantepp?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmanteps?\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\benakk?\b', 'enak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmaniss?\b', 'manis', text, flags=re.IGNORECASE)
    
    # Lalu tangani kata-kata tunggal
    text = re.sub(r'\bdsni\b', 'disini', text, flags=re.IGNORECASE)
    text = re.sub(r'\bdsini\b', 'disini', text, flags=re.IGNORECASE)
    text = re.sub(r'\bd sini\b', 'disini', text, flags=re.IGNORECASE)
    text = re.sub(r'\bhrga\b', 'harga', text, flags=re.IGNORECASE)
    text = re.sub(r'\bhrg\b', 'harga', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmumer\b', 'murah meriah', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjg\b', 'juga', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjga\b', 'juga', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjuga2\b', 'juga', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjg2\b', 'juga', text, flags=re.IGNORECASE)
    text = re.sub(r'\byg\b', 'yang', text, flags=re.IGNORECASE)
    text = re.sub(r'\byng\b', 'yang', text, flags=re.IGNORECASE)
    text = re.sub(r'\by\b', 'yang', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgin\b', 'begini', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgni\b', 'begini', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgitu\b', 'begitu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgtu\b', 'begitu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbgt\b', 'sangat', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbget\b', 'sangat', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbngt\b', 'sangat', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbnget\b', 'sangat', text, flags=re.IGNORECASE)
    text = re.sub(r'\bkyk\b', 'seperti', text, flags=re.IGNORECASE)
    text = re.sub(r'\bkyak\b', 'seperti', text, flags=re.IGNORECASE)
    text = re.sub(r'\bkek\b', 'seperti', text, flags=re.IGNORECASE)
    text = re.sub(r'\bsll\b', 'selalu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bslalu\b', 'selalu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bkrn\b', 'karena', text, flags=re.IGNORECASE)
    text = re.sub(r'\bkarna\b', 'karena', text, flags=re.IGNORECASE)
    text = re.sub(r'\bkrna\b', 'karena', text, flags=re.IGNORECASE)
    text = re.sub(r'\budh\b', 'sudah', text, flags=re.IGNORECASE)
    text = re.sub(r'\budah\b', 'sudah', text, flags=re.IGNORECASE)
    text = re.sub(r'\bsdh\b', 'sudah', text, flags=re.IGNORECASE)
    text = re.sub(r'\bud\b', 'sudah', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbgz\b', 'bagus', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbgs\b', 'bagus', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbaguss\b', 'bagus', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbgus\b', 'bagus', text, flags=re.IGNORECASE)
    text = re.sub(r'\bblj\b', 'belanja', text, flags=re.IGNORECASE)
    text = re.sub(r'\bblnja\b', 'belanja', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbelnja\b', 'belanja', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgece\b', 'cepat', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjd\b', 'jadi', text, flags=re.IGNORECASE)
    text = re.sub(r'\bjdi\b', 'jadi', text, flags=re.IGNORECASE)
    text = re.sub(r'\bklo\b', 'kalau', text, flags=re.IGNORECASE)
    text = re.sub(r'\bklu\b', 'kalau', text, flags=re.IGNORECASE)
    text = re.sub(r'\bkalo\b', 'kalau', text, flags=re.IGNORECASE)
    text = re.sub(r'\bntap\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmntap\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bmntep\b', 'mantap', text, flags=re.IGNORECASE)
    text = re.sub(r'\bol\b', 'daring', text, flags=re.IGNORECASE)
    text = re.sub(r'\bonlen\b', 'daring', text, flags=re.IGNORECASE)
    text = re.sub(r'\bonline\b', 'daring', text, flags=re.IGNORECASE)
    text = re.sub(r'\bsm\b', 'sama', text, flags=re.IGNORECASE)
    text = re.sub(r'\bsma\b', 'sama', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgk\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgx\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bga\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgag\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgak\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bngga\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bnggak\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\btdk\b', 'tidak', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgpp\b', 'tidak apa apa', text, flags=re.IGNORECASE)
    text = re.sub(r'\bgapapa\b', 'tidak apa apa', text, flags=re.IGNORECASE)
    text = re.sub(r'\bdech\b', 'deh', text, flags=re.IGNORECASE)
    text = re.sub(r'\bdch\b', 'deh', text, flags=re.IGNORECASE)
    text = re.sub(r'\bdong\b', 'deh', text, flags=re.IGNORECASE)
    text = re.sub(r'\bdonk\b', 'deh', text, flags=re.IGNORECASE)
    text = re.sub(r'\bdunk\b', 'deh', text, flags=re.IGNORECASE)
    
    # Standardisasi kata penguat
    text = re.sub(r'\bngebantu\b', 'membantu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bngebantu banget\b', 'sangat membantu', text, flags=re.IGNORECASE)
    text = re.sub(r'\bbanget\b', 'sangat', text, flags=re.IGNORECASE)
    
    # Hapus kata-kata yang tidak perlu
    text = re.sub(r'\b(sih|lah|nih|tuh|deh|dong|loh|mari)\b', '', text, flags=re.IGNORECASE)
    
    # Hapus spasi berlebih yang mungkin terjadi setelah penghapusan kata
    text = re.sub(r'\s+', ' ', text).strip()
    
    return text

def standardize_and_remove_redundant(text):
    # Standardisasi kata-kata
    text = standardize_text(text)
    
    # Hapus kata-kata yang berlebihan
    text = re.sub(r'\bsekali\b', '', text)
    text = re.sub(r'\bterlalu\b', '', text)
    
    # Tangani kasus khusus
    text = re.sub(r'\bkecewa dengan pembelian ini\b', 'kecewa pembelian ini', text)
    
    return text

def handle_compound_words(text):
    """
    Fungsi khusus untuk menangani kata-kata gabungan dalam bahasa Indonesia
    """
    # Daftar kata gabungan yang perlu dipisah
    compound_words = {
        'benarbenar': 'benar benar',
        'sungguhsungguh': 'sungguh sungguh',
        'begitubegitu': 'begitu begitu',
        'memangmemang': 'memang memang',
        'lamalam': 'lama lama'
    }
    
    # Proses setiap kata gabungan
    for compound, separated in compound_words.items():
        text = text.replace(compound, separated)
    
    return text

def preprocess_text(text):
    steps = {}
    steps['raw_text'] = text

    # Langkah 1: Hapus emoji dan simbol
    text_no_emojis_symbols = remove_emojis_and_symbols(text)
    steps['no_emojis_symbols_text'] = text_no_emojis_symbols

    # Langkah 2: Hapus tanda baca dan angka
    text_clean_punc_num = re.sub(r'[^\w\s]', ' ', text_no_emojis_symbols)
    text_clean_punc_num = re.sub(r'\d+', '', text_clean_punc_num)
    steps['no_punc_num_text'] = text_clean_punc_num

    # Langkah 3: Hapus spasi berlebih
    text_no_extra_spaces = re.sub(r'\s+', ' ', text_clean_punc_num).strip()
    steps['no_extra_spaces_text'] = text_no_extra_spaces
    
    # lankah 4: Normalisasi
    normalized = standardize_text(text_no_extra_spaces)
    steps['normalized_text'] = normalized

    # Langkah 5: Standardisasi kata-kata
    text_standardized = standardize_and_remove_redundant(normalized)
    steps['standardized_text'] = text_standardized

    # Langkah 6: Tangani kata-kata gabungan
    text_compound = handle_compound_words(text_standardized)
    steps['compound_handled_text'] = text_compound

    # Langkah 7: Pisahkan kata-kata yang berulang
    text_split_repeated = split_repeated_words(text_compound)
    steps['split_repeated_words_text'] = text_split_repeated

    # Langkah 8: Hapus kata berurutan yang berulang
    text_no_consecutive_repeated = remove_repeated_words(text_split_repeated)
    steps['no_consecutive_repeated_words_text'] = text_no_consecutive_repeated

    # Langkah 9: Ubah ke huruf kecil
    text_lower = text_no_consecutive_repeated.lower()
    steps['lowercased_text'] = text_lower

    # Final text untuk tokenization
    final_normalized_text = text_lower

    # Tokenizing
    tokens = word_tokenize(final_normalized_text)
    steps['tokenized_text'] = tokens

    # Stopword Removal
    tokens_stop = [word for word in tokens if word not in stop_words]
    steps['stopword_removed_text'] = tokens_stop

    # Stemming
    tokens_stem = [stemmer.stem(word) for word in tokens_stop]
    steps['stemmed_text'] = tokens_stem
    
    return steps

def main():
    try:
        # Load dataset
        file_path = sys.argv[1]
        try:
            # Baca CSV dengan pandas, otomatis menangani BOM
            df = pd.read_csv(file_path, encoding='utf-8-sig')
        except UnicodeDecodeError:
            try:
                # Jika gagal, coba dengan encoding latin1
                df = pd.read_csv(file_path, encoding='latin1')
            except Exception as e:
                print(json.dumps({"error": str(e)}, ensure_ascii=False))
                return
        except Exception as e:
            print(json.dumps({"error": str(e)}, ensure_ascii=False))
            return

        # Debug: print kolom yang ada
        columns = df.columns.tolist()
        
        if 'review' not in df.columns:
            print(json.dumps({
                "error": f"Kolom 'review' tidak ditemukan. Kolom yang tersedia: {columns}"
            }, ensure_ascii=False))
            return

        results = []
        all_stemmed_texts = []  # Untuk TF-IDF
        all_standardized_texts = []  # Untuk klasifikasi
        all_labels = []  # Untuk label sentimen
        reviews = []  # Untuk menyimpan teks asli
        text_lower = []

        for i, row in df.iterrows():
            try:
                # Skip baris kosong
                if pd.isnull(row['review']) or str(row['review']).strip() == '':
                    continue

                # Simpan teks asli
                reviews.append(str(row['review']))

                # Standardisasi teks
                standardized = standardize_text(str(row['review']))
                all_standardized_texts.append(standardized)

                steps = preprocess_text(standardized)
                
                # Hitung sentiment score
                score = sum(lexicon_dict.get(word, 0) for word in steps['stemmed_text'])
                label = "Positif" if score >= 0 else "Negatif"

                text_lower.append(steps['lowercased_text'])

                # Simpan teks yang sudah diproses
                all_stemmed_texts.append(' '.join(steps['stemmed_text']))
                all_labels.append(label)

                # TF-IDF untuk satu dokumen
                final_text_for_tfidf = ' '.join(steps['stemmed_text'])
                tfidf_vectorizer_single = TfidfVectorizer()
                tfidf_matrix_single = tfidf_vectorizer_single.fit_transform([final_text_for_tfidf])
                tfidf_values = dict(zip(tfidf_vectorizer_single.get_feature_names_out(), tfidf_matrix_single.toarray()[0]))
                sorted_tfidf = dict(sorted(tfidf_values.items(), key=lambda item: item[1], reverse=True))

                # Simpan hasil
                results.append({
                    'original_text': str(row['review']),
                    'raw_text': str(steps['raw_text']),
                    'no_emojis_symbols_text': str(steps['no_emojis_symbols_text']),
                    'no_punc_num_text': str(steps['no_punc_num_text']),
                    'no_extra_spaces_text': str(steps['no_extra_spaces_text']),
                    'normalized_text': str(steps['normalized_text']),
                    'standardized_text': str(steps['standardized_text']),
                    'compound_handled_text': str(steps['compound_handled_text']),
                    'split_repeated_words_text': str(steps['split_repeated_words_text']),
                    'no_consecutive_repeated_words_text': str(steps['no_consecutive_repeated_words_text']),
                    'lowercased_text': str(steps['lowercased_text']),
                    'tokenized_text': [str(t) for t in steps['tokenized_text']],
                    'stopword_removed_text': [str(t) for t in steps['stopword_removed_text']],
                    'stemmed_text': [str(t) for t in steps['stemmed_text']],
                    'tfidf': {str(k): float(v) for k, v in sorted_tfidf.items()},
                    'label': str(label),
                    'score': float(score)
                })
            except Exception as e:
                results.append({
                    "error": str(e),
                    "row": str(row['review'])
                })

        if not results:
            print(json.dumps({"error": "Tidak ada data valid yang dapat diproses"}, ensure_ascii=False))
            return

        # Hitung TF-IDF global
        if all_stemmed_texts:
            tfidf_vectorizer_global = TfidfVectorizer()
            tfidf_matrix_global = tfidf_vectorizer_global.fit_transform(all_stemmed_texts)
            terms = tfidf_vectorizer_global.get_feature_names_out()
            avg_tfidf = tfidf_matrix_global.mean(axis=0).A1
            avg_tfidf_dict = dict(zip(terms, avg_tfidf))
            top10_avg_tfidf = dict(sorted(avg_tfidf_dict.items(), key=lambda item: item[1], reverse=True)[:10])
            top10_avg_tfidf = {str(k): float(v) for k, v in top10_avg_tfidf.items()}

            # Fix base directory path
            script_dir = os.path.dirname(os.path.abspath(__file__))
            project_root = os.path.dirname(script_dir)
            base_dir = os.path.join(project_root, 'writable')
            os.makedirs(base_dir, exist_ok=True)

            # Simpan matrix TF-IDF dan data terkait
            np.save(os.path.join(base_dir, 'tfidf_matrix.npy'), tfidf_matrix_global.toarray())
            with open(os.path.join(base_dir, 'labels.json'), 'w', encoding='utf-8') as f:
                json.dump(all_labels, f, ensure_ascii=False)
            with open(os.path.join(base_dir, 'reviews.json'), 'w', encoding='utf-8') as f:
                json.dump(reviews, f, ensure_ascii=False)
            with open(os.path.join(base_dir, 'standardized_reviews.json'), 'w', encoding='utf-8') as f:
                json.dump(text_lower, f, ensure_ascii=False)
            joblib.dump(tfidf_vectorizer_global, os.path.join(base_dir, 'tfidf_vectorizer.pkl'))  # BENAR!
        else:
            top10_avg_tfidf = {}

        # Output hasil akhir
        output = {
            "preprocessed": results,
            "top10_avg_tfidf": top10_avg_tfidf
        }

        # Buat visualisasi
        try:
            # Hitung statistik sentimen
            df_vis = pd.DataFrame([item for item in results if 'label' in item])
            df_vis['label'] = df_vis['label'].astype(str).str.strip().str.capitalize()
            sentimen_counts = df_vis['label'].value_counts()
            jumlah_positif = int(sentimen_counts.get("Positif", 0))
            jumlah_negatif = int(sentimen_counts.get("Negatif", 0))
            total = jumlah_positif + jumlah_negatif
            persen_positif = float(jumlah_positif / total * 100) if total else 0.0
            persen_negatif = float(jumlah_negatif / total * 100) if total else 0.0

            # Buat pie chart
            plt.figure(figsize=(4,4))
            plt.pie([jumlah_positif, jumlah_negatif], labels=['Positif', 'Negatif'], autopct='%1.1f%%', colors=['#4CAF50', '#F44336'])
            plt.title('Distribusi Sentimen')
            buf = BytesIO()
            plt.savefig(buf, format='png', bbox_inches='tight')
            plt.close()
            buf.seek(0)
            pie_base64 = base64.b64encode(buf.getvalue()).decode('utf-8')

            # Buat wordcloud positif
            text_pos = ' '.join([' '.join(item.get('stemmed_text', [])) for item in results if str(item.get('label', '')).strip().capitalize() == 'Positif'])
            wc_pos = WordCloud(width=400, height=300, background_color='white', colormap='Greens').generate(text_pos if text_pos else 'positif')
            buf = BytesIO()
            wc_pos.to_image().save(buf, format='PNG')
            buf.seek(0)
            wc_pos_base64 = base64.b64encode(buf.getvalue()).decode('utf-8')

            # Buat wordcloud negatif
            text_neg = ' '.join([' '.join(item.get('stemmed_text', [])) for item in results if str(item.get('label', '')).strip().capitalize() == 'Negatif'])
            wc_neg = WordCloud(width=400, height=300, background_color='white', colormap='Reds').generate(text_neg if text_neg else 'negatif')
            buf = BytesIO()
            wc_neg.to_image().save(buf, format='PNG')
            buf.seek(0)
            wc_neg_base64 = base64.b64encode(buf.getvalue()).decode('utf-8')

            # Simpan data visualisasi
            visualisasi = {
                'total': int(total),
                'positif': int(jumlah_positif),
                'negatif': int(jumlah_negatif),
                'persen_positif': float(persen_positif),
                'persen_negatif': float(persen_negatif),
                'pie_chart_base64': str(pie_base64),
                'wordcloud_positif_base64': str(wc_pos_base64),
                'wordcloud_negatif_base64': str(wc_neg_base64)
            }

            # Tambahkan visualisasi ke output
            output['visualisasi'] = visualisasi
            
            # Simpan visualisasi ke file terpisah
            vis_path = os.path.join(base_dir, 'visualisasi.json')
            with open(vis_path, 'w', encoding='utf-8') as f:
                json.dump(visualisasi, f, ensure_ascii=False, indent=2)

        except Exception as e:
            # Log error visualisasi tapi jangan hentikan proses
            error_path = os.path.join(base_dir, 'visualisasi_error.log')
            with open(error_path, 'a', encoding='utf-8') as ferr:
                ferr.write(f"{str(e)}\n")
            # Tambahkan info error ke output
            output['visualisasi_error'] = str(e)

        # Output hasil preprocessing dengan visualisasi
        print(json.dumps(output, ensure_ascii=False, default=str))

    except Exception as e:
        print(json.dumps({"error": str(e)}, ensure_ascii=False))
        return

def test_preprocessing(text):
    """
    Fungsi untuk menguji preprocessing pada teks langsung
    """
    print("\n=== Mulai Preprocessing ===")
    print(f"Teks asli: {text}")
    
    # Proses teks
    steps = preprocess_text(text)
    
    # Tampilkan hasil setiap langkah
    print("\nHasil setiap langkah:")
    for step, result in steps.items():
        print(f"\n{step}:")
        print(result)
    
    print("\n=== Selesai Preprocessing ===")
    return steps

if __name__ == "__main__":
    if len(sys.argv) > 1:
        if os.path.isfile(sys.argv[1]):
            main()
        else:
            test_preprocessing(sys.argv[1])
    else:
        print("Gunakan: python classify.py <file_csv> atau python classify.py \"teks untuk diproses\"")