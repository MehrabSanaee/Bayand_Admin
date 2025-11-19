<?php

namespace Modules\CPG\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\CPG\Database\factories\VendorsAuthFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class VendorsAuth extends Authenticatable
{
    use HasFactory;
    protected $table = 'vendors_auth';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'username',
        'password',
        'vendor_id'
        // افزونه ستون‌های دیگر مورد نیاز
    ];

    // ستون‌های مخفی شده از جهت خروجی‌ها
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected static function newFactory(): VendorsAuthFactory
    {
        //return VendorsAuthFactory::new();
    }
}
