<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\UserCreditFactory;

class UserCredit extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'user_credit';

    protected $fillable = [
        'user_loan_id',
        'user_id',
        'credit_received',
        'credit_amount',
        'received_date',
    ];
    
    protected static function newFactory(): UserCreditFactory
    {
        //return UserCreditFactory::new();
    }
}
