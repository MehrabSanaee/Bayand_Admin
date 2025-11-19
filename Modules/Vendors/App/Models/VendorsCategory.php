<?php

namespace Modules\Vendors\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Vendors\Database\factories\VendorsCategoryFactory;

class VendorsCategory extends Model
{
    use HasFactory;
    protected $table = 'vendors_category';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name' , 'pic' , 'status'];

    protected static function newFactory(): VendorsCategoryFactory
    {
        //return VendorsCategoryFactory::new();
    }
}
