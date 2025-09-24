<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Engineer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'mail',
        'id_team'
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'id_team');
    }
}
