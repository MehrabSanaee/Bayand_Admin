<?php

namespace Modules\Balon\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Modules\Balon\App\Models\BalonShop;
use Modules\Balon\App\Models\BalonFollow;
use Modules\Vendors\App\Models\Vendors;

class Balon extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'balon_request';
    protected $fillable = [
        'user_id',
        'shop_id',
        'step',
        'status',
        'admin_reject',
        'admin_reject_reason',
        'bayand_confirm',
        'bayand_reason',
        'need_correction',
        'uuid',
        'requested_credit',
    ];
    
    protected $casts = [
        'need_correction' => 'array',
    ];
    
    /**
     * Get the user that owns the balon request.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendors::class);
    }

    public function shop()
    {
        return $this->belongsTo(Vendors::class, 'shop_id');
    }

    public function docs()
    {
        return $this->hasMany(BalonDocs::class);
    }

    public function logs(){
        return $this->hasMany(BalonReasonLogs::class , 'balon_request_id');
    }
    public function follows()
    {
        return $this->hasMany(BalonFollow::class, 'balon_request_id');
    }
    public function smsLogs(){
        return $this->hasMany(SmsLogs::class , 'balon_request_id');
    }
}