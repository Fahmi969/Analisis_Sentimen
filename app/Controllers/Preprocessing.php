<?php 

namespace App\Controllers; 

use App\Models\Data_model; 

class Preprocessing extends BaseController 
{ 
    protected $dataModel; 

    public function __construct() 
    { 
        $this->dataModel = new Data_model(); 
        helper('url'); 
    } 

    public function hasil_preprocessing() 
    { 
        $page = (int)($this->request->getGet('page') ?? 1); 
        $rowsPerPage = 10; 

        $dataReview = $this->dataModel->findAll(); 
        $dataset_available = !empty($dataReview); 

        // Ambil data dari file JSON 
        $preprocessed_data = []; 
        $top_tfidf = []; 
        $base_dir = WRITEPATH; // atau path lain sesuai kebutuhan 
        $jsonFile = $base_dir . 'preprocessed_data.json'; 
        if (file_exists($jsonFile)) { 
            $jsonContent = file_get_contents($jsonFile); 
            $jsonArr = json_decode($jsonContent, true) ?? []; 
            $all_data = $jsonArr["preprocessed"] ?? []; 
            $top_tfidf = $jsonArr["top10_avg_tfidf"] ?? []; 
            // Ambil data sesuai halaman 
            $total_data = count($all_data); 
            $start = ($page - 1) * $rowsPerPage; 
            $preprocessed_data = array_slice($all_data, $start, $rowsPerPage); 
        } else { 
            $preprocessed_data = []; 
            $top_tfidf = []; 
            $total_data = 0; 
        } 

        $total_pages = isset($total_data) ? ceil($total_data / $rowsPerPage) : 1; 

        return view('preprocessing/hasil_preprocessing', [ 
            'dataset_available' => $dataset_available, 
            'preprocessed_data' => $preprocessed_data, 
            'top_tfidf' => $top_tfidf, 
            'total_pages' => $total_pages, 
            'current_page' => $page, 
            'rows_per_page' => $rowsPerPage, 
            'total_data' => $total_data, 
            'message' => $this->request->getGet('message'), 
            'error' => $this->request->getGet('error') 
        ]); 
    } 

    public function process() 
    { 
        set_time_limit(300); // 5 menit 

        try { 
            // Buat direktori writable jika belum ada 
            $writablePath = WRITEPATH; 
            if (!is_dir($writablePath)) { 
                mkdir($writablePath, 0777, true); 
            } 

            $dataReview = $this->dataModel->findAll(); 
            if (empty($dataReview)) { 
                throw new \Exception('Dataset kosong, tidak bisa proses.'); 
            } 

            // Validasi data sebelum membuat CSV 
            $validData = false; 
            foreach ($dataReview as $review) { 
                if (!empty(trim($review['review']))) { 
                    $validData = true; 
                    break; 
                } 
            } 
             
            if (!$validData) { 
                throw new \Exception('Tidak ada data review yang valid untuk diproses.'); 
            } 

            // Siapkan data untuk Python dengan explicit UTF-8 encoding 
            $tempFile = WRITEPATH . 'temp_dataset.csv'; 
             
            try { 
                // Buka file dengan encoding UTF-8 
                $fp = fopen($tempFile, 'w'); 
                if ($fp === false) { 
                    throw new \Exception("Tidak dapat membuat file CSV temporary."); 
                } 

                // Tulis header tanpa BOM 
                if (fputcsv($fp, ['review']) === false) { 
                    throw new \Exception("Gagal menulis header CSV."); 
                } 
                 
                // Tulis data review 
                $errorRows = []; 
                $validRows = 0; 
                foreach ($dataReview as $index => $review) { 
                    if (!isset($review['review']) || empty(trim($review['review']))) { 
                        $errorRows[] = $index + 1; 
                        continue; 
                    } 
                    if (fputcsv($fp, [trim($review['review'])]) === false) { 
                        throw new \Exception("Gagal menulis data ke CSV pada baris " . ($index + 1)); 
                    } 
                    $validRows++; 
                } 

                if ($validRows === 0) { 
                    throw new \Exception("Tidak ada data valid untuk diproses. " .  
                        (!empty($errorRows) ? "Data kosong ditemukan pada baris: " . implode(", ", $errorRows) : "")); 
                } 

            } finally { 
                if (isset($fp) && is_resource($fp)) { 
                    fclose($fp); 
                } 
            } 

            // Verifikasi file CSV yang dibuat 
            if (!file_exists($tempFile)) { 
                throw new \Exception("File CSV temporary tidak berhasil dibuat."); 
            } 

            $csvContent = file_get_contents($tempFile); 
            if (empty($csvContent)) { 
                throw new \Exception("File CSV kosong."); 
            } 

            // Debug: Cek isi CSV 
            $csvLines = file($tempFile); 
            if (!$csvLines || count($csvLines) < 2) { 
                throw new \Exception("File CSV tidak valid: minimal harus berisi header dan satu baris data."); 
            } 

            // Baca dan validasi header tanpa pengaruh BOM 
            $firstLine = $csvLines[0]; 
            // Hapus BOM jika ada 
            $firstLine = str_replace("\xEF\xBB\xBF", '', $firstLine); 
            $header = str_getcsv(trim($firstLine)); 
             
            // Debug header 
            log_message('debug', 'Header CSV: ' . print_r($header, true)); 
             
            if (!in_array('review', $header)) { 
                throw new \Exception("Header CSV tidak valid: kolom 'review' tidak ditemukan. Header yang ada: " . implode(', ', $header)); 
            } 

            // Jalankan skrip Python 
            $pythonScript = APPPATH . '../python_scripts/classify.py'; 
             
            // Verifikasi file Python ada 
            if (!file_exists($pythonScript)) { 
                throw new \Exception("Script Python tidak ditemukan di: " . $pythonScript); 
            } 
             
            // Jalankan Python script dengan output ke file temporary 
            $outputFile = WRITEPATH . 'python_output.json'; 
            $command = sprintf('python "%s" "%s" 2>&1', $pythonScript, $tempFile); 
             
            $output = []; 
            $returnVar = -1; 
            exec($command, $output, $returnVar); 
             
            if ($returnVar !== 0) { 
                $errorOutput = implode("\n", $output); 
                throw new \Exception("Error menjalankan script Python: " . $errorOutput); 
            } 

            // Gabungkan output menjadi satu string 
            $jsonOutput = implode("\n", $output); 
            if (empty($jsonOutput)) { 
                throw new \Exception("Tidak ada output dari script Python."); 
            } 

            // Debug: Log raw output 
            log_message('debug', 'Raw Python output: ' . $jsonOutput); 

            $results = json_decode($jsonOutput, true); 
            if (json_last_error() !== JSON_ERROR_NONE) { 
                throw new \Exception("Output JSON tidak valid dari script Python: " . json_last_error_msg() . "\nOutput mentah: " . $jsonOutput); 
            } 

            if (isset($results['error'])) { 
                throw new \Exception($results['error']); 
            } 
             
            if (!isset($results['preprocessed']) || empty($results['preprocessed'])) { 
                throw new \Exception("Tidak ada hasil preprocessing yang dihasilkan."); 
            } 
             
            // Simpan hasil preprocessing 
            if (!file_put_contents(WRITEPATH . 'preprocessed_data.json',  
                json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) { 
                throw new \Exception("Gagal menyimpan hasil preprocessing."); 
            } 
             
            // Update database dengan hasil preprocessing 
            $updateErrors = []; 
            foreach ($results['preprocessed'] as $i => $result) { 
                if (!isset($result['error']) && isset($dataReview[$i]['id'], $result['lowercased_text'], $result['label'])) { 
                    try { 
                        $this->dataModel->update($dataReview[$i]['id'], [ 
                            'review' => $result['lowercased_text'], 
                            'sentiment' => $result['label'] 
                        ]); 
                    } catch (\Exception $e) { 
                        $updateErrors[] = "Baris " . ($i + 1) . ": " . $e->getMessage(); 
                    } 
                } 
            } 

            // Bersihkan file temporary 
            @unlink($tempFile); 
            @unlink($outputFile); 
             
            if (!empty($updateErrors)) { 
                throw new \Exception("Beberapa data gagal diupdate:\n" . implode("\n", $updateErrors)); 
            } 
             
            if (!empty($errorRows)) { 
                return redirect()->to('/preprocessing/hasil_preprocessing?message=' .  
                    urlencode('Preprocessing selesai, tetapi beberapa baris dilewati karena kosong: ' . implode(", ", $errorRows))); 
            } 
             
            return redirect()->to('/preprocessing/hasil_preprocessing?message=' . urlencode('Preprocessing selesai.')); 
             
        } catch (\Exception $e) { 
            // Log error untuk debugging 
            log_message('error', 'Preprocessing error: ' . $e->getMessage()); 
             
            // Bersihkan file temporary jika ada error 
            if (isset($tempFile) && file_exists($tempFile)) { 
                @unlink($tempFile); 
            } 
            if (isset($outputFile) && file_exists($outputFile)) { 
                @unlink($outputFile); 
            } 
             
            return redirect()->to('/preprocessing/hasil_preprocessing?error=' . urlencode($e->getMessage())); 
        } 
    } 
}