<?php

namespace App\Models;

use App\Models\Concerns\GeneratesKode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory, GeneratesKode;

    protected static string $kodePrefix = 'M';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nama',
        'kategori',
        'harga',
        'gambar',
        'tersedia',
    ];

    protected $casts = [
        'harga'    => 'integer',
        'tersedia' => 'boolean',
    ];
}