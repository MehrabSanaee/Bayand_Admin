<?php

namespace Modules\Loans\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\RequestConfirmDateFactory;

class RequestConfirmDate extends Model
{
    use HasFactory;
    protected $table = 'request_confirm_date';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'loan_request_id',
        'sync_rank',
        'user_validation',
        'auth_level',
        'upload_docs',
        'register_check',
        'receive_check',
        'complete_steps',
        'receive_contract',
    ];
    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class , 'loan_request_id');
    }
    protected static function newFactory(): RequestConfirmDateFactory
    {
        //return RequestConfirmDateFactory::new();
    }
}
