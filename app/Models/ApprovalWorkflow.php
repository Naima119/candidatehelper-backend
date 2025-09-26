<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflow extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type','entity_id','approver_id','status','comments'
    ];

    // Relationships
    public function approver()
    {
        return $this->belongsTo(User::class,'approver_id');
    }
}
