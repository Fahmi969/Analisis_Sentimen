<?php

namespace App\Controllers;

use App\Models\Data_model;

class Inputteks extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new Data_model();
    }

    public function index()
    {
        $can_classify = file_exists(WRITEPATH . 'output_klasifikasi.json');
        return view('inputteks/form_input', ['can_classify' => $can_classify]);
    }

    public function process()
    {
        $text = $this->request->getPost('text');

        // Jalankan script Python baru
        $pythonScript = FCPATH . '../python_scripts/classify_input_text.py';
        $command = "python " . escapeshellarg($pythonScript) . " " . escapeshellarg($text) . " 2>&1";
        $output = shell_exec($command);
        $result = json_decode($output, true);

        $data = [
            'can_classify' => file_exists(WRITEPATH . 'output_klasifikasi.json'),
            'text' => $result['input'] ?? $text,
            'sentiment' => $result['label'] ?? null,
            'error' => $result['error'] ?? null
        ];

        return view('inputteks/form_input', $data);
    }

    public function reset()
    {
        // Redirect ke halaman index dengan data kosong
        return redirect()->to('/inputteks');
    }
}