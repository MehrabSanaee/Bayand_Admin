<?php

namespace Modules\Loans\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\InstallmentsFactory;
use Modules\Users\App\Models\UserLoans;

class Installments extends Model
{
    use HasFactory;
    protected $table = 'installments';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function userLoans()
    {
        return $this->belongsTo(UserLoans::class , 'user_loan_id');
    }
    protected static function newFactory(): InstallmentsFactory
    {
        //return InstallmentsFactory::new();
    }
}
