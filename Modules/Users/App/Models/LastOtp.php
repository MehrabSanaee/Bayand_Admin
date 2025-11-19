<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\LastOtpFactory;

class LastOtp extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'last_otp';
    protected $fillable = [];
    
    protected static function newFactory(): LastOtpFactory
    {
        //return LastOtpFactory::new();
    }
}
