<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'boundary',
    ];

    protected $casts = [
        'boundary' => 'array',
    ];

    // Relationships
    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public function supporters()
    {
        return $this->hasMany(Supporter::class);
    }
}
