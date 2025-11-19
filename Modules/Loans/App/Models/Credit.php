<?php

namespace Modules\Loans\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\CreditFactory;

class Credit extends Model
{
    use HasFactory;
    protected $table = 'user_credit';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_loan_id',
        'user_id',
        'vendor_id',
        'credit_received',
        'received_date'
    ];

    protected static function newFactory(): CreditFactory
    {
        //return CreditFactory::new();
    }
}
