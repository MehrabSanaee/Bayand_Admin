<?php

namespace Modules\CPG\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\CPG\Database\factories\CpgFactorsFactory;

class CpgFactors extends Model
{
    use HasFactory;
    protected $table = 'cpg_factors';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'vendor_id',
        'factor_num',
        'national_id',
        'phone',
        'order_amount',
        'order_due_date',
        'pay_status',
        'pay_date',
        'settlement_status',
    ];

    public function vendors()
    {
        return $this->belongsTo(CpgFactors::class, 'vendor_id', 'id');
    }

    protected static function newFactory(): CpgFactorsFactory
    {
        //return CpgFactorsFactory::new();
    }
}
