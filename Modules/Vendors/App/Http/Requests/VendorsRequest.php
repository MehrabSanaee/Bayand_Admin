<?php

namespace Modules\Vendors\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:online,offline',
            'shopCharacter' => 'required|in:real,legal',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'agentName' => 'nullable|string|max:255',
            'agentPhone' => 'nullable|string|max:20',
            'agentDegree' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام فروشگاه الزامی است.',
            'name.string' => 'نام فروشگاه باید یک رشته باشد.',
            'name.max' => 'نام فروشگاه نباید بیشتر از 255 کاراکتر باشد.',
            'type.required' => 'نوع فروشگاه الزامی است.',
            'type.in' => 'نوع فروشگاه معتبر نیست.',
            'logo.image' => 'لوگو باید یک تصویر باشد.',
            'logo.mimes' => 'فرمت لوگو معتبر نیست. فرمت‌های مجاز: jpeg, png, jpg.',
            'logo.max' => 'حجم لوگو بیشتر از 5MB است.',
            'shopCharacter.required' => 'شخصیت فروشگاه الزامی است.',
            'shopCharacter.in' => 'شخصیت فروشگاه معتبر نیست.',
            'phone.required_if' => 'شماره تماس فروشگاه الزامی است زمانی که شخصیت فروشگاه حقیقی است.',
            'phone.string' => 'شماره تماس فروشگاه باید یک رشته باشد.',
            'phone.max' => 'شماره تماس فروشگاه نباید بیشتر از 20 کاراکتر باشد.',
            'email.required_if' => 'ایمیل فروشگاه الزامی است زمانی که شخصیت فروشگاه حقیقی است.',
            'email.email' => 'ایمیل فروشگاه معتبر نیست.',
            'email.max' => 'ایمیل فروشگاه نباید بیشتر از 255 کاراکتر باشد.',
            'website.required_if' => 'وبسایت فروشگاه الزامی است زمانی که شخصیت فروشگاه حقیقی است.',
            'website.string' => 'وبسایت فروشگاه باید یک رشته باشد.',
            'website.max' => 'وبسایت فروشگاه نباید بیشتر از 255 کاراکتر باشد.',
            'address.required_if' => 'آدرس فروشگاه الزامی است زمانی که شخصیت فروشگاه حقیقی است.',
            'address.string' => 'آدرس فروشگاه باید یک رشته باشد.',
            'address.max' => 'آدرس فروشگاه نباید بیشتر از 255 کاراکتر باشد.',
            'banner.image' => 'بنر باید یک تصویر باشد.',
            'banner.mimes' => 'فرمت بنر معتبر نیست. فرمت‌های مجاز: jpeg, png, jpg, gif, svg.',
            'banner.max' => 'حجم بنر بیشتر از 5MB است.',
            'agentName.required_if' => 'نام و نام خانوادگی نماینده فروشگاه الزامی است زمانی که شخصیت فروشگاه حقوقی است.',
            'agentName.string' => 'نام و نام خانوادگی نماینده فروشگاه باید یک رشته باشد.',
            'agentName.max' => 'نام و نام خانوادگی نماینده فروشگاه نباید بیشتر از 255 کاراکتر باشد.',
            'agentPhone.required_if' => 'شماره تماس نماینده فروشگاه الزامی است زمانی که شخصیت فروشگاه حقوقی است.',
            'agentPhone.string' => 'شماره تماس نماینده فروشگاه باید یک رشته باشد.',
            'agentPhone.max' => 'شماره تماس نماینده فروشگاه نباید بیشتر از 20 کاراکتر باشد.',
            'agentDegree.required_if' => 'سمت نماینده فروشگاه الزامی است زمانی که شخصیت فروشگاه حقوقی است.',
            'agentDegree.string' => 'سمت نماینده فروشگاه باید یک رشته باشد.',
            'agentDegree.max' => 'سمت نماینده فروشگاه نباید بیشتر از 255 کاراکتر باشد.',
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
