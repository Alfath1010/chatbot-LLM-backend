<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatHistory extends Model
{
    use HasFactory;

    /**
     * Menghubungkan model secara eksplisit ke tabel chat_histories di phpMyAdmin.
     *
     * @var string
     */
    protected $table = 'chat_histories';

    /**
     * Mendaftarkan kolom agar diizinkan menggunakan pengisian massal (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'message',
        'role',
    ];

    /**
     * Menonaktifkan fitur timestamp otomatis (created_at & updated_at) dari Laravel.
     * Ubah menjadi true jika di struktur phpMyAdmin kamu terdapat kolom created_at.
     *
     * @var bool
     */
    public $timestamps = false;
}