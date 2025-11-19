<?php

namespace Modules\Vendors\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Vendors\Database\factories\CreditRequestFactory;

class CreditRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    protected $table = 'credit_request';
    
    protected static function newFactory(): CreditRequestFactory
    {
        //return CreditRequestFactory::new();
    }
}
