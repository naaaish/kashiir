<?php

namespace App\Models;

use App\Models\Concerns\GeneratesKode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediksi extends Model
{
    use GeneratesKode;

    protected $table = 'prediksi';

    protected static string $kodePrefix = 'P';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'menu_id',
        'tanggal',
        'jumlah_prediksi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_prediksi' => 'integer',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}