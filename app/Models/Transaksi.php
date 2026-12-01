<?php

namespace App\Models;

use App\Models\Concerns\GeneratesKode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    use HasFactory, GeneratesKode;

    protected static string $kodePrefix = 'T';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kasir_id',
        'metode_pembayaran',
        'total',
        'uang_diterima',
        'kembalian',
    ];

    protected $casts = [
        'total' => 'integer',
        'uang_diterima' => 'integer',
        'kembalian' => 'integer',
    ];

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransaksiItem::class);
    }
}