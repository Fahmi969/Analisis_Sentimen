<?php

namespace App\Controllers;

use App\Models\Data_model;

class Dataset extends BaseController
{
    protected $dataModel;

    public function __construct()
    {
        $this->dataModel = new Data_model();
    }

    public function index()
    {
        $data['dataset'] = $this->dataModel->orderBy('id', 'ASC')->findAll();
        $data['message'] = $this->request->getGet('message');
        $data['error'] = $this->request->getGet('error');

        // Pastikan selalu array
        if (!is_array($data['dataset'])) {
            $data['dataset'] = [];
        }

        return view('dataset/hasil_dataset', $data);
    }

    public function uploadForm()
    {
        $data['error'] = $this->request->getGet('error');
        return view('dataset/upload_form', $data);
    }

    public function upload()
    {
        $file = $this->request->getFile('dataset');
        if (!$file->isValid()) {
            return redirect()->to('/dataset/uploadForm?error=' . urlencode('File tidak valid'));
        }
        if ($file->getExtension() !== 'csv') {
            return redirect()->to('/dataset/uploadForm?error=' . urlencode('File harus berformat CSV'));
        }

        $insertData = [];
        $rowCount = 0;
        $header = null;
        $firstCol = null;

        $handle = fopen($file->getTempName(), 'r');
        if ($handle !== false) {
            setlocale(LC_ALL, 'en_US.UTF-8');
            while (($row = fgetcsv($handle)) !== false) {
                if (!$header) {
                    $header = array_map('trim', $row);
                    // Ambil nama kolom pertama
                    $firstCol = $header[0] ?? null;
                    if (!$firstCol) {
                        fclose($handle);
                        return redirect()->to('/dataset/uploadForm?error=' . urlencode('File CSV harus memiliki minimal satu kolom'));
                    }
                    continue;
                }
                if (count($row) === count($header)) {
                    $rowData = array_combine($header, $row);
                    $review = trim($rowData[$firstCol]);
                    $review = mb_convert_encoding($review, 'UTF-8', 'UTF-8');
                    if (!empty($review)) {
                        $insertData[] = [
                            'review' => $review,
                            'sentiment' => null,
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                        $rowCount++;
                    }
                }
                if (count($insertData) >= 100) {
                    $this->dataModel->insertBatch($insertData);
                    $insertData = [];
                }
            }
            fclose($handle);
        }

        if (!empty($insertData)) {
            $this->dataModel->insertBatch($insertData);
        }

        if ($rowCount > 0) {
            return redirect()->to('/dataset?message=' . urlencode("Berhasil mengupload $rowCount data ke database."));
        } else {
            return redirect()->to('/dataset/uploadForm?error=' . urlencode('Tidak ada data valid yang dapat diupload.'));
        }
    }

    public function deleteAll()
    {
        // Hapus semua data dari tabel
        $this->dataModel->where('id >', 0)->delete();

        // Reset auto increment ID
        $db = \Config\Database::connect();
        $db->query('ALTER TABLE dataset AUTO_INCREMENT = 1');

        // Hapus file hasil preprocessing jika ada
        $jsonFile = WRITEPATH . 'preprocessed_data.json';
        if (file_exists($jsonFile)) {
            unlink($jsonFile);
        }

        // Hapus file hasil klasifikasi dan visualisasi
        $filesToDelete = [
            'hasil_klasifikasi.json',
            'output_klasifikasi.json',
            'visualisasi.json',
            'tfidf_matrix.npy',
            'labels.json',
            'reviews.json',
            'klasifikasi_input.json',
            'temp_dataset.csv',
            'debug_python_output.txt',
            'top_terms.json',
        ];
        foreach ($filesToDelete as $file) {
            $path = WRITEPATH . $file;
            if (file_exists($path)) {
                unlink($path);
            }
        }

        return redirect()->to('/dataset?message=' . urlencode('Semua dataset dan hasil preprocessing berhasil dihapus.'));
    }
}