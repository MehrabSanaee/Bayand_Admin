<?php

namespace Modules\Loans\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\LoanRequestFactory;
use Modules\Users\App\Models\UserLoans;

class LoanRequest extends Model
{
    use HasFactory;
    protected $table = 'loan_request';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function user()
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function loan()
    {
        return $this->belongsTo(Loans::class , 'loan_id');
    }

    public function userValidation()
    {
        return $this->belongsTo(UserValidation::class, 'user_validation_id');
    }
    public function loanRequestDocs()
    {
        return $this->hasMany(LoanRequestDocs::class, 'request_id');
    }

    public function confirmDate()
    {
        return $this->hasOne(RequestConfirmDate::class, 'loan_request_id');
    }
    protected static function newFactory(): LoanRequestFactory
    {
        //return LoanRequestFactory::new();
    }
}
