<?php
namespace App\Models;

use CodeIgniter\Model;

class Data_model extends Model
{
    protected $table = 'dataset';           // Nama tabel di database
    protected $primaryKey = 'id';           // Primary key dari tabel

    protected $allowedFields = ['review', 'sentiment', 'created_at'];
    // Kolom yang diizinkan untuk diisi secara massal (insert/update)

    protected $useTimestamps = true;        // Aktifkan fitur timestamps
    protected $createdField  = 'created_at'; // Nama kolom untuk created_at
    protected $updatedField  = '';           // Kosongkan updated_at (tidak digunakan)
}
