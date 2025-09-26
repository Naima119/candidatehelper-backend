<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bus extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'license_plate','bus_number','model','type','color',
        'capacity','cost_per_km','profession','status'
    ];

    public function drivers()
    {
        return $this->hasMany(BusDriver::class,'assigned_bus_id');
    }

    public function schedules()
    {
        return $this->hasMany(BusSchedule::class);
    }
}
