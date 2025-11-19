<?php

namespace Modules\Users\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\UserValidationFactory;

class UserValidation extends Model
{
    use HasFactory;
    protected $table = 'user_validation';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function user() // رابطه belongsTo اضافه شده
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): UserValidationFactory
    {
        //return UserValidationFactory::new();
    }
}
