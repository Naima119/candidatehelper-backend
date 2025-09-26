<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusDriver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'firstname','lastname','birthdate','phone','salary','assigned_bus_id','status'
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class,'assigned_bus_id');
    }

    public function schedules()
    {
        return $this->hasMany(BusSchedule::class,'driver_id');
    }
}
