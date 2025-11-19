<?php

namespace Modules\Loans\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\VendorsLoanFactory;

class VendorsLoan extends Model
{
    use HasFactory;
    protected $table = 'vendors_loan';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'vendor_id',
        'loan_id',
    ];
    
    protected static function newFactory(): VendorsLoanFactory
    {
        //return VendorsLoanFactory::new();
    }
}
