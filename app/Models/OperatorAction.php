<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OperatorAction extends Pivot
{
    use HasFactory;

    protected $table = 'operator_actions';

    protected $fillable = [
        'operator_id',
        'action_id',
    ];
}
