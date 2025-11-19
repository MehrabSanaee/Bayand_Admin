<?php

namespace Modules\Balon\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Balon\Database\factories\BalonShopFactory;

class BalonShop extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table='balon_shop';
    protected $fillable = [];
    
    protected static function newFactory(): BalonShopFactory
    {
        //return BalonShopFactory::new();
    }
}
