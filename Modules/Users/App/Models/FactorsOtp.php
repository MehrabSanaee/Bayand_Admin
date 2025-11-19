<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\FactorsOtpFactory;

class FactorsOtp extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'bayand_factor_otp';
    protected $fillable = [];
    
    protected static function newFactory(): FactorsOtpFactory
    {
        //return FactorsOtpFactory::new();
    }
}
