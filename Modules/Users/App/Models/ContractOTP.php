<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\ContractOTPFactory;

class ContractOTP extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'contract_otp';
    protected $fillable = [];
    
    protected static function newFactory(): ContractOTPFactory
    {
        //return ContractOTPFactory::new();
    }
}
