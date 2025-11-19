<?php

namespace Modules\CPG\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\CPG\Database\factories\CpgSettlementsFactory;

class CpgSettlements extends Model
{
    use HasFactory;
    protected $table = 'settlements_requests';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'factor_id' ,
        'request_data' ,
        'pay_data' ,
        'status' ,
        'tracking_code'
    ];
    
    protected static function newFactory(): CpgSettlementsFactory
    {
        //return CpgSettlementsFactory::new();
    }

    // relations
    public function factor()
    {
        return $this->belongsTo(CpgFactors::class , 'factor_id');
    }
}
