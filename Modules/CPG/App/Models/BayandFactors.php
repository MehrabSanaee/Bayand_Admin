<?php

namespace Modules\CPG\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\CPG\Database\factories\BayandFactorsFactory;
use Modules\Vendors\App\Models\Vendors;

class BayandFactors extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'bayand_factors';
    protected $fillable = [
        'user_id' , 
        'vendor_id',
        'factor_amount',
        'factor_num',
        'loan_amount',
        'about',
        'file_id',
        'settlement_status',
        'pay_status',
        'reject_reason',
        'tracking_code'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function vendor() {
        return $this->belongsTo(Vendors::class);
    }
    
    protected static function newFactory(): BayandFactorsFactory
    {
        //return BayandFactorsFactory::new();
    }
}
