<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusRoute extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'origin_lat','origin_lng','destination_lat','destination_lng',
        'route_path','distance_km','duration_min','estimated_cost','event_id','status'
    ];

    public function schedules()
    {
        return $this->hasMany(BusSchedule::class,'route_id');
    }
}
