<?php

namespace Modules\Balon\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Balon\Database\factories\UserValidationFactory;

class UserValidation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'user_validation';
    protected $fillable = [];
    
    protected static function newFactory(): UserValidationFactory
    {
        //return UserValidationFactory::new();
    }
}
