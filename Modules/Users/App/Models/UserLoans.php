<?php

namespace Modules\Users\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\App\Models\Installments;
use Modules\Loans\App\Models\LoanRequest;
use Modules\Users\Database\factories\UserLoansFactory;
use Modules\Loans\App\Models\Loans;

class UserLoans extends Model
{
    use HasFactory;
    protected $table = 'user_loan';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    public function user()
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function loans()
    {
        return $this->belongsTo(Loans::class , 'loan_id');
    }

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class , 'loan_request_id');
    }

    public function installments()
    {
        return $this->hasMany(Installments::class , 'user_loan_id');
    }
    protected static function newFactory(): UserLoansFactory
    {
        //return UserLoansFactory::new();
    }
}
