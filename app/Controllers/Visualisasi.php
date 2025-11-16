<?php

namespace App\Controllers;

use App\Models\Data_model;

class Visualisasi extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new Data_model();
    }

    public function index()
    {
        $jsonFile = WRITEPATH . 'visualisasi.json';
        $preprocessedFile = WRITEPATH . 'preprocessed_data.json';
        
        $visual = [
            'total_valid' => 0,
            'positif' => 0,
            'negatif' => 0,
            'persen_positif' => 0,
            'persen_negatif' => 0,
            'pie_chart_base64' => '',
            'wordcloud_positif_base64' => '',
            'wordcloud_negatif_base64' => ''
        ];

        if (file_exists($jsonFile) && file_exists($preprocessedFile)) {
            $jsonContent = file_get_contents($jsonFile);
            $preprocessedContent = file_get_contents($preprocessedFile);
            
            $visualData = json_decode($jsonContent, true);
            $preprocessed = json_decode($preprocessedContent, true);
            
            if ($visualData && $preprocessed && isset($preprocessed['preprocessed'])) {
                // Update data visualisasi dengan data yang ada
                foreach ($visual as $key => $value) {
                    if (isset($visualData[$key])) {
                        $visual[$key] = $visualData[$key];
                    }
                }
                
                // Pastikan persentase sudah benar
                if ($visual['total_valid'] > 0) {
                    $visual['persen_positif'] = ($visual['positif'] / $visual['total_valid']) * 100;
                    $visual['persen_negatif'] = ($visual['negatif'] / $visual['total_valid']) * 100;
                }
            }
        }
        
        return view('visualisasi/index', [
            'visual' => $visual
        ]);
    }

    private function generatePieChart($data)
    {
        // Create pie chart using GD library
        $width = 400;
        $height = 400;
        $image = imagecreatetruecolor($width, $height);
        
        // Set background to white
        $white = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $white);
        
        // Colors for pie chart
        $colors = [
            'positif' => imagecolorallocate($image, 76, 175, 80),  // #4CAF50
            'negatif' => imagecolorallocate($image, 244, 67, 54),  // #F44336
            'error' => imagecolorallocate($image, 158, 158, 158)   // #9E9E9E
        ];
        
        // Calculate angles
        $start = 0;
        $center_x = $width / 2;
        $center_y = $height / 2;
        $radius = min($width, $height) * 0.4;
        
        // Draw pie slices
        foreach (['positif', 'negatif', 'error'] as $type) {
            $percentage = $data["persen_$type"];
            $end = $start + ($percentage * 360 / 100);
            
            // Draw slice
            imagefilledarc(
                $image,
                $center_x,
                $center_y,
                $radius * 2,
                $radius * 2,
                $start,
                $end,
                $colors[$type],
                IMG_ARC_PIE
            );
            
            $start = $end;
        }
        
        // Convert to base64
        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image);
        
        $data['pie_chart_base64'] = base64_encode($imageData);
    }

    public function saveVisualisasi($type)
    {
        // Log untuk debugging
        log_message('debug', "saveVisualisasi called with type: {$type}");
        
        $jsonFile = WRITEPATH . 'visualisasi.json';
        if (file_exists($jsonFile)) {
            $visual = json_decode(file_get_contents($jsonFile), true);
            
            $base64Field = '';
            $filename = '';
            
            switch ($type) {
                case 'pie':
                    $base64Field = 'pie_chart_base64';
                    $filename = 'distribusi_sentimen_' . date('Y-m-d_H-i-s') . '.png';
                    break;
                case 'wordcloud_pos':
                    $base64Field = 'wordcloud_positif_base64';
                    $filename = 'wordcloud_positif_' . date('Y-m-d_H-i-s') . '.png';
                    break;
                case 'wordcloud_neg':
                    $base64Field = 'wordcloud_negatif_base64';
                    $filename = 'wordcloud_negatif_' . date('Y-m-d_H-i-s') . '.png';
                    break;
                default:
                    log_message('error', "Invalid visualization type: {$type}");
                    return redirect()->to('/visualisasi?error=Tipe visualisasi tidak valid');
            }
            
            if (isset($visual[$base64Field])) {
                $imgData = base64_decode($visual[$base64Field]);
                
                // Buat direktori jika belum ada
                $saveDir = WRITEPATH . 'downloads';
                if (!is_dir($saveDir)) {
                    mkdir($saveDir, 0777, true);
                }
                
                $filepath = $saveDir . '/' . $filename;
                
                // Log untuk debugging
                log_message('debug', "Saving file to: {$filepath}");
                
                if (file_put_contents($filepath, $imgData)) {
                    log_message('debug', "File saved successfully, attempting download");
                    return $this->response->download($filepath, null)->setFileName($filename);
                } else {
                    log_message('error', "Failed to save file to {$filepath}");
                }
            } else {
                log_message('error', "Base64 field {$base64Field} not found in visualisasi.json");
            }
        } else {
            log_message('error', "visualisasi.json not found at {$jsonFile}");
        }
        return redirect()->to('/visualisasi?error=Gagal menyimpan visualisasi');
    }
}