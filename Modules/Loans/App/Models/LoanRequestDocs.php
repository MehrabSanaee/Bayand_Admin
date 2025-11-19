<?php

namespace Modules\Loans\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\LoanRequestDocsFactory;

class LoanRequestDocs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class, 'request_id');
    }
    protected static function newFactory(): LoanRequestDocsFactory
    {
        //return LoanRequestDocsFactory::new();
    }
}
