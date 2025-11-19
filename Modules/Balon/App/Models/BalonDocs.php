<?php

namespace Modules\Balon\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Balon\Database\factories\BalonDocsFactory;

class BalonDocs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'balon_docs';
    protected $fillable = [];
    
    protected static function newFactory(): BalonDocsFactory
    {
        //return BalonDocsFactory::new();
    }
}
