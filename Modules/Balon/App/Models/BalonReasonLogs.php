<?php

namespace Modules\Balon\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Balon\Database\factories\BalonReasonLogsFactory;

class BalonReasonLogs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'balon_reason_logs';
    protected $fillable = [];
    
    protected static function newFactory(): BalonReasonLogsFactory
    {
        //return BalonReasonLogsFactory::new();
    }
}
