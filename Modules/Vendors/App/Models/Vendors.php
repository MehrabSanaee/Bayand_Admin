<?php

namespace Modules\Vendors\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Vendors\Database\factories\VendorsFactory;

class Vendors extends Model
{
    use HasFactory;

    protected $table = 'vendors';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'type',
        'logo',
        'phone',
        'email',
        'website',
        'address',
        'banner',
        'agentName',
        'agentPhone',
        'agentDegree',
        'category_id',
        'commission',
        'reagent'
    ];

    public function category()
    {
        return  $this->belongsTo(VendorsCategory::class, 'category_id', 'id');
    }
    protected static function newFactory(): VendorsFactory
    {
        //return VendorsFactory::new();
    }
}
