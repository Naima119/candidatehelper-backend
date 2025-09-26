<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupporterEmergencyContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'supporter_id',
        'name',
        'relation',
        'phone_number',
    ];

    // Relationships
    public function supporter()
    {
        return $this->belongsTo(Supporter::class);
    }
}
