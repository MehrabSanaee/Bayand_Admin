<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\UserAddressFactory;

class UserAddress extends Model
{
    use HasFactory;
    protected $table = 'users_address';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): UserAddressFactory
    {
        //return UserAddressFactory::new();
    }
}
