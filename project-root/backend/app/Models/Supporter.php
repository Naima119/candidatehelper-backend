<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supporter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'fourthname',
        'birthdate',
        'gender',
        'language',
        'special_needs',
        'email',
        'address',
        'latitude',
        'longitude',
        'voter_id',
        'photo_verification',
        'fav_party',
        'status',
        'pollingstation_id',
        'district_id',
        'region_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    // Relationships
    public function pollingStation()
    {
        return $this->belongsTo(PollingStation::class, 'pollingstation_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function phones()
    {
        return $this->hasMany(SupporterPhone::class);
    }

    public function emergencyContacts()
    {
        return $this->hasMany(SupporterEmergencyContact::class);
    }
}
