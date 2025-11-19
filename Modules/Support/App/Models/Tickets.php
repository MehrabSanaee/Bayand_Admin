<?php

namespace Modules\Support\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Support\Database\factories\TicketsFactory;

class Tickets extends Model
{
    use HasFactory;
    protected $table = 'tickets';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    //link to users
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
    
    protected static function newFactory(): TicketsFactory
    {
        //return TicketsFactory::new();
    }
}
