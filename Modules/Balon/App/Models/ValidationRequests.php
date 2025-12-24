<?php

namespace Modules\Balon\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Balon\Database\factories\ValidationRequestsFactory;

class ValidationRequests extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'validation_request';
    protected $fillable = [];
    
    protected static function newFactory(): ValidationRequestsFactory
    {
        //return ValidationRequestsFactory::new();
    }
}
