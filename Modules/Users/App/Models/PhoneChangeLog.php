<?php

namespace Modules\Users\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Users\Database\factories\PhoneChangeLogFactory;

class PhoneChangeLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'phone_change_log';
    protected $fillable = [];

 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected static function newFactory(): PhoneChangeLogFactory
    {
        //return PhoneChangeLogFactory::new();
    }
}
