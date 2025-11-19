<?php

namespace Modules\Support\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Support\Database\factories\TicketsReplayFactory;

class TicketsReplay extends Model
{
    use HasFactory;
    protected $table = 'tickets_replies';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    
    protected static function newFactory(): TicketsReplayFactory
    {
        //return TicketsReplayFactory::new();
    }
}
