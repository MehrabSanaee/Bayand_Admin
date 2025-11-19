<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Loans\App\Models\Installments;
use Modules\Loans\App\Models\Credit;
use Modules\Users\App\Models\Role;
use Modules\Users\App\Models\UserAddress;
use Modules\Users\App\Models\UserDocs;
use Modules\Users\App\Models\UserLoans;
use Modules\Users\App\Models\UserValidation;
use Modules\Users\Database\factories\UsersFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasFactory;
    use Notifiable, HasApiTokens;
    protected $fillable = ['auth_reject_reason' , 'auth_level'];
    protected $table = 'users';

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole($role)
    {
        return $this->roles()->where('name', $role)->exists();
    }

    public function hasPermission($permission)
    {
        return $this->roles()->whereHas('permissions', function ($query) use ($permission) {
            $query->where('name', $permission);
        })->exists();
    }

    public function userValidation() // رابطه hasOne اضافه شده
    {
        return $this->hasOne(UserValidation::class);
    }

    public function userAddress()
    {
        return $this->belongsTo(UserAddress::class, 'address', 'id');
    }

    public function nationalDoc1()
    {
        return $this->belongsTo(UserDocs::class, 'national_doc1_id');
    }

    public function nationalDoc2()
    {
        return $this->belongsTo(UserDocs::class, 'national_doc2_id');
    }

    public function sanaDoc()
    {
        return $this->belongsTo(UserDocs::class, 'sana_doc_id');
    }

    public function userLoans()
    {
        return $this->hasMany(UserLoans::class , 'user_id');
    }

    public function userCredits()
    {
        return $this->hasMany(Credit::class, 'user_id');
    }

    protected static function newFactory(): UsersFactory
    {
        //return UsersFactory::new();
    }
}
