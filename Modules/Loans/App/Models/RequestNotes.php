<?php

namespace Modules\Loans\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Loans\Database\factories\RequestNotesFactory;

class RequestNotes extends Model
{
    use HasFactory;
    protected $table = 'loan_request_notes';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'note', 'loan_request_id'
    ];
    
    protected static function newFactory(): RequestNotesFactory
    {
        //return RequestNotesFactory::new();
    }
}
