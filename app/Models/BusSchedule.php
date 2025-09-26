<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bus_id','driver_id','route_id','event_id','departure_time','arrival_time',
        'recurrence','recurrence_rule','status','notes','created_by','updated_by'
    ];

    public function bus() { return $this->belongsTo(Bus::class); }
    public function driver() { return $this->belongsTo(BusDriver::class,'driver_id'); }
    public function route() { return $this->belongsTo(BusRoute::class,'route_id'); }
}
