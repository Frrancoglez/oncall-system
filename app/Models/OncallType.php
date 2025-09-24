<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OncallType extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'value'
    ];

    public function oncalls(): HasMany
    {
        return $this->hasMany(Oncall::class, 'id_type');
    }
}
