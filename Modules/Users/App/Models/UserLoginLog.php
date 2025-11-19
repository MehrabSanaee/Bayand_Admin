<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\UserLoginLogFactory;

class UserLoginLog extends Model
{
    use HasFactory;
    protected $table = 'user_login_logs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): UserLoginLogFactory
    {
        //return UserLoginLogFactory::new();
    }
}
