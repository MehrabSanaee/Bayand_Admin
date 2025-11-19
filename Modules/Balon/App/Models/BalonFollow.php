<?php

namespace Modules\Balon\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Balon\App\Models\Balon;

class BalonFollow extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'balon_request_follow';
    protected $fillable = [
        'balon_request_id',
        'follower',
        'note'
    ];
    
    /**
     * Get the balon request that owns the follow.
     */
    public function balonRequest()
    {
        return $this->belongsTo(Balon::class, 'balon_request_id');
    }
}
