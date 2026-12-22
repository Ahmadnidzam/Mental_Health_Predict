<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActiveModel extends Model
{
    /**
     * Assignment algoritma -> versi model yang sedang dipakai untuk inferensi.
     * Satu baris per algoritma (rf_base, rf_fs, xgb_base, xgb_fs).
     */
    protected $fillable = [
        'algorithm',
        'model_version_id',
    ];

    public function modelVersion(): BelongsTo
    {
        return $this->belongsTo(ModelVersion::class);
    }
}
