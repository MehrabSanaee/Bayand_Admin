<?php

namespace Modules\Users\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\UserDocsFactory;

class UserDocs extends Model
{
    use HasFactory;
    protected $table = 'users_docs';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): UserDocsFactory
    {
        //return UserDocsFactory::new();
    }
}
