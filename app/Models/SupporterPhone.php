<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupporterPhone extends Model
{
    use HasFactory;

    protected $fillable = [
        'supporter_id',
        'phone_number',
        'is_primary',
    ];

    // Relationships
    public function supporter()
    {
        return $this->belongsTo(Supporter::class);
    }
}
