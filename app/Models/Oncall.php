<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Oncall extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'id_type',
        'id_engineer'
    ];

    public function oncall_type(): BelongsTo
    {
        return $this->belongsTo(OncallType::class, 'id_type');
    }

    public function engineer(): BelongsTo
    {
        return $this->belongsTo(Engineer::class, 'id_engineer');
    }
}
