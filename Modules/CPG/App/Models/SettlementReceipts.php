<?php

namespace Modules\CPG\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\CPG\Database\factories\SettlementReceiptsFactory;

class SettlementReceipts extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'settlement_receipts';
    protected $fillable = [
        'user_id' , 
        'factor_id' , 
        'vendor_id' , 
        'file'
    ];
    
    protected static function newFactory(): SettlementReceiptsFactory
    {
        //return SettlementReceiptsFactory::new();
    }
}
