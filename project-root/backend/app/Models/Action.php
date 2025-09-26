<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'group',
    ];

    public function operators()
    {
        return $this->belongsToMany(Operator::class, 'operator_actions')->withTimestamps();
    }
}
