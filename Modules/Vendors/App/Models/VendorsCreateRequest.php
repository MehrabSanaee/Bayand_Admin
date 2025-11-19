<?php

namespace Modules\Vendors\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Vendors\Database\factories\VendorsCreateRequestFactory;

class VendorsCreateRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['status'];
    protected $table = 'vendors_requests';
    
    protected static function newFactory(): VendorsCreateRequestFactory
    {
        //return VendorsCreateRequestFactory::new();
    }
}
