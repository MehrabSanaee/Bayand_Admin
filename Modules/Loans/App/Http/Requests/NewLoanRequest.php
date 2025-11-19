<?php

namespace Modules\Loans\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewLoanRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'type' => 'required|in:VL,BL,CL',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:5048',
            'credit_limit' => 'required|numeric',
            'infrastructure_cost' => 'required|numeric',
            'interest_rate' => 'required|numeric',
            'required_auth_level' => 'required|in:0,1,2',
            'min_credit_rating' => 'required|in:A,B,C',
            'required_income_docs' => 'nullable|boolean',
            'status' => 'nullable|boolean'
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
