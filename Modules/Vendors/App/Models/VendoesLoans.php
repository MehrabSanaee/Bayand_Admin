<?php

namespace Modules\Vendors\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\App\Models\Loans;
use Modules\Vendors\Database\factories\VendoesLoansFactory;

class VendoesLoans extends Model
{
    use HasFactory;
    protected $table = 'vendors_loan';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function loans()
    {
        return $this->belongsTo(Loans::class , 'loan_id');
    }

    
    protected static function newFactory(): VendoesLoansFactory
    {
        //return VendoesLoansFactory::new();
    }
}
