<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar kita bisa menyimpan data ke kolom-kolom tersebut
    protected $fillable = ['nama', 'tanggal', 'keterangan'];
}