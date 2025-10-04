<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    protected $fillable = ['nama_produk', 'slug', 'deskripsi_produk', 'harga_produk', 'gambar'];

}
