<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'fund_id','category_id','allocated_amount','used_amount','status'
    ];

    // Relationships
    public function fund()
    {
        return $this->belongsTo(Fund::class);
    }

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class,'category_id');
    }
}
