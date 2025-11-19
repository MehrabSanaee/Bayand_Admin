<?php

namespace Modules\Auth\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Auth\Database\factories\AdminUsersFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminUsers extends Authenticatable
{
    use HasFactory;
    protected $table = 'admin_users';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id','status', 'username', 'password'];

    protected static function newFactory(): AdminUsersFactory
    {
        //return AdminUsersFactory::new();
    }
}
