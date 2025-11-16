<?php

namespace App\Controllers;

use Exception;

class Klasifikasi extends BaseController
{
    public function index()
    {
        // Cek apakah dataset sudah diupload dan sudah preprocessing
        $jsonFile = WRITEPATH . 'preprocessed_data.json';
        $can_classify = file_exists($jsonFile);
        $preprocessed_data = [];
        $top_tfidf = [];
        if ($can_classify) {
            $jsonContent = file_get_contents($jsonFile);
            $jsonArr = json_decode($jsonContent, true) ?? [];
            $preprocessed_data = $jsonArr['preprocessed'] ?? [];
            $top_tfidf = $jsonArr['top10_avg_tfidf'] ?? [];
        }

        // Tambahan: Ambil hasil klasifikasi terakhir jika ada
        $classification_result = null;
        $hasil_prediksi = [];
        $outputFile = WRITEPATH . 'output_klasifikasi.json';
        $jsonFilePred = WRITEPATH . 'hasil_klasifikasi.json';
        if (file_exists($outputFile)) {
            $classification_result = json_decode(file_get_contents($outputFile), true);
        }
        if (file_exists($jsonFilePred)) {
            $hasil_prediksi = json_decode(file_get_contents($jsonFilePred), true);
        }
        
        // Ambil hanya 10 data pertama dari hasil_prediksi tanpa pagination
        $hasil_prediksi_paged = array_slice($hasil_prediksi, 0, 10);

        return view('klasifikasi/hasil_klasifikasi', [
            'can_classify' => $can_classify,
            'preprocessed_data' => $preprocessed_data,
            'top_tfidf' => $top_tfidf,
            'classification_result' => $classification_result,
            'hasil_prediksi' => $hasil_prediksi_paged
        ]);
    }

    public function process()
    {
        try {
            $jsonFile = WRITEPATH . 'preprocessed_data.json';
            if (!file_exists($jsonFile)) {
                return redirect()->to('/klasifikasi?error=Preprocessing harus dilakukan terlebih dahulu.');
            }

            // Verifikasi file Python ada
            $pythonScript = ROOTPATH . 'python_scripts/classify_final.py';
            if (!file_exists($pythonScript)) {
                error_log("ERROR: Python script not found at: " . $pythonScript);
                return redirect()->to('/klasifikasi?error=Python script not found');
            }

            // Jalankan script python klasifikasi
            $command = sprintf('python "%s" 2>&1', $pythonScript);
            error_log("DEBUG: Executing command: " . $command);
            
            $output = shell_exec($command);
            
            // Debug: Log output
            file_put_contents(WRITEPATH . 'klasifikasi_debug.log', "Command: " . $command . "\n\nOutput:\n" . $output);

            $result = json_decode($output, true);
            if ($result === null) {
                error_log("ERROR: Failed to parse Python output: " . json_last_error_msg());
                error_log("Raw output: " . $output);
                return redirect()->to('/klasifikasi?error=Error parsing Python output: ' . json_last_error_msg());
            }

            // Simpan hasil ke file
            file_put_contents(WRITEPATH . 'output_klasifikasi.json', json_encode($result, JSON_PRETTY_PRINT));

            // Redirect ke halaman hasil dengan pesan sukses
            return redirect()->to('/klasifikasi/result?success=Klasifikasi berhasil dilakukan');

        } catch (Exception $e) {
            error_log("ERROR in classification: " . $e->getMessage());
            return redirect()->to('/klasifikasi?error=' . urlencode($e->getMessage()));
        }
    }

    public function result()
    {
        // Ambil pesan sukses atau error jika ada
        $success = $this->request->getGet('success');
        $error = $this->request->getGet('error');
        
        $classification_result = null;
        $hasil_prediksi = [];
        
        // Ambil hasil klasifikasi dan prediksi dari file
        $outputFile = WRITEPATH . 'output_klasifikasi.json';
        if (file_exists($outputFile)) {
            $classification_result = json_decode(file_get_contents($outputFile), true);
            
            // Ambil hasil prediksi dari classification_result
            if (isset($classification_result['hasil_prediksi'])) {
                $hasil_prediksi = $classification_result['hasil_prediksi'];
            }
            
            // Log untuk debugging
            error_log("Classification result loaded: " . print_r($classification_result, true));
            error_log("Predictions loaded: " . count($hasil_prediksi) . " items");
        } else {
            error_log("output_klasifikasi.json not found");
        }
        
        // Data preprocessing dan tfidf tetap diambil dari preprocessed_data.json
        $preFile = WRITEPATH . 'preprocessed_data.json';
        $preprocessed_data = [];
        $top_tfidf = [];
        if (file_exists($preFile)) {
            $jsonContent = file_get_contents($preFile);
            $jsonArr = json_decode($jsonContent, true) ?? [];
            $preprocessed_data = $jsonArr['preprocessed'] ?? [];
            $top_tfidf = $jsonArr['top10_avg_tfidf'] ?? [];
        }
        
        // Ambil hanya 10 data pertama dari hasil_prediksi
        $hasil_prediksi_paged = array_slice($hasil_prediksi, 0, 10);

        return view('klasifikasi/hasil_klasifikasi', [
            'can_classify' => true,
            'preprocessed_data' => $preprocessed_data,
            'top_tfidf' => $top_tfidf,
            'classification_result' => $classification_result,
            'hasil_prediksi' => $hasil_prediksi_paged,
            'success' => $success,
            'error' => $error
        ]);
    }

    public function saveHeatmap()
    {
        // Log untuk debugging
        log_message('debug', "saveHeatmap called");
        
        $outputFile = WRITEPATH . 'output_klasifikasi.json';
        if (file_exists($outputFile)) {
            $result = json_decode(file_get_contents($outputFile), true);
            if (isset($result['heatmap_base64'])) {
                $imgData = base64_decode($result['heatmap_base64']);
                
                // Buat direktori jika belum ada
                $saveDir = WRITEPATH . 'downloads';
                if (!is_dir($saveDir)) {
                    mkdir($saveDir, 0777, true);
                }
                
                $filename = 'confusion_matrix_' . date('Y-m-d_H-i-s') . '.png';
                $filepath = $saveDir . '/' . $filename;
                
                // Log untuk debugging
                log_message('debug', "Saving heatmap to: {$filepath}");
                
                if (file_put_contents($filepath, $imgData)) {
                    log_message('debug', "Heatmap saved successfully, attempting download");
                    return $this->response->download($filepath, null)->setFileName($filename);
                } else {
                    log_message('error', "Failed to save heatmap to {$filepath}");
                }
            } else {
                log_message('error', "heatmap_base64 not found in output_klasifikasi.json");
            }
        } else {
            log_message('error', "output_klasifikasi.json not found at {$outputFile}");
        }
        return redirect()->to('/klasifikasi/result?error=Gagal menyimpan heatmap');
    }
}