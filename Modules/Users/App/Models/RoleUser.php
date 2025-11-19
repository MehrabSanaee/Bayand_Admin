<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\RoleUserFactory;

class RoleUser extends Model
{
    use HasFactory;
    protected $table = 'role_user';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id' ,
        'role_id'
    ];
    
    protected static function newFactory(): RoleUserFactory
    {
        //return RoleUserFactory::new();
    }
}
