<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\PermissionFactory;

class Permission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name'];
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
    protected static function newFactory(): PermissionFactory
    {
        //return PermissionFactory::new();
    }
}
