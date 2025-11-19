<?php

namespace Modules\Support\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Support\Database\factories\TicketsFilesFactory;

class TicketsFiles extends Model
{
    use HasFactory;
    protected $table = 'tickets_attachment';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    
    protected static function newFactory(): TicketsFilesFactory
    {
        //return TicketsFilesFactory::new();
    }
}
