<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fund extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name','amount','source','status','description',
        'created_by','updated_by'
    ];

    // Relationships
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function allocations()
    {
        return $this->hasMany(BudgetAllocation::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class,'updated_by');
    }
}
