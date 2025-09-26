<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title','type','category','timezone','description','objective','tags','priority',
        'start_time','end_time','recurrence','recurrence_rule','setup_time','teardown_time',
        'venue','city','district_id','region_id','address','lat','lng','max_capacity',
        'expected_attendance','actual_attendance','budget_amount','estimated_cost',
        'funding_source_id','status','media_links','organizer_name','organizer_contact',
        'backup_contact','assigned_operator_id','risk_assessment','contingency_plan',
        'feedback_link','created_by','updated_by'
    ];

    protected $casts = [
        'tags'=>'array',
        'media_links'=>'array',
        'recurrence_rule'=>'array',
        'start_time'=>'datetime',
        'end_time'=>'datetime',
        'setup_time'=>'datetime',
        'teardown_time'=>'datetime',
    ];

    public function district() { return $this->belongsTo(District::class); }
    public function region() { return $this->belongsTo(Region::class); }
    public function fundingSource() { return $this->belongsTo(Fund::class,'funding_source_id'); }
    public function operator() { return $this->belongsTo(Operator::class,'assigned_operator_id'); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); }
    public function updater() { return $this->belongsTo(User::class,'updated_by'); }
}
