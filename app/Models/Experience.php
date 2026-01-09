<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    // 🔹 Pastikan tabel yang dipakai
    protected $table = 'experiences';

    // 🔹 Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'title',
        'location',
        'description',
        'image',
    ];
}
