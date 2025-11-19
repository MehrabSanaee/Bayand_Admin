<?php

namespace Modules\Loans\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\UserValidationFactory;

class UserValidation extends Model
{
    use HasFactory;
    protected $table = 'user_validation';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): UserValidationFactory
    {
        //return UserValidationFactory::new();
    }
}
