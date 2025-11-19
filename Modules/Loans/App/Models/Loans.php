<?php

namespace Modules\Loans\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\LoansFactory;

class Loans extends Model
{
    use HasFactory;
    protected $table = 'loans';
    protected $fillable = [
        'name',
        'type',
        'logo',
        'credit_limit',
        'credit_minimum',
        'infrastructure_cost',
        'interest_rate',
        'validation_cost',
        'payback_period',
        'required_auth_level',
        'required_income_data',
        'without_validation',
        'min_credit_rating',
        'required_income_docs',
        'status'
    ];
    public function user()
    {
        return $this->belongsTo(User::class , 'user_id');
    }


    protected static function newFactory(): LoansFactory
    {
        //return LoansFactory::new();
    }
}
