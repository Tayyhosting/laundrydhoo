<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_customer',
        'nomor_customer',
        'alamat_customer',
        'layanan_cucian',
        'berat',
        'harga',
        'status'
    ];
}