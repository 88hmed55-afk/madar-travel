<?php

namespace App\Http\Requests\Concerns;

trait HasLocalizedMessages
{
    public function messages(): array
    {
        $ar = app()->getLocale() === 'ar';

        return [
            'required' => $ar ? 'هذا الحقل مطلوب.' : 'This field is required.',
            'email' => $ar ? 'يرجى إدخال بريد إلكتروني صحيح.' : 'Enter a valid email address.',
            'string' => $ar ? 'يرجى إدخال نص صحيح.' : 'This field must be text.',
            'integer' => $ar ? 'يرجى إدخال رقم صحيح.' : 'This field must be an integer.',
            'numeric' => $ar ? 'يرجى إدخال قيمة رقمية.' : 'This field must be numeric.',
            'min' => $ar ? 'القيمة صغيرة جداً.' : 'The value is too small.',
            'max' => $ar ? 'القيمة كبيرة جداً.' : 'The value is too large.',
            'exists' => $ar ? 'القيمة المحددة غير موجودة.' : 'The selected value is invalid.',
            'in' => $ar ? 'القيمة المحددة غير مسموحة.' : 'The selected value is invalid.',
            'accepted' => $ar ? 'يجب الموافقة على الشروط والخصوصية.' : 'You must accept the terms and privacy policy.',
            'unique' => $ar ? 'هذه القيمة مستخدمة بالفعل.' : 'This value is already taken.',
            'date' => $ar ? 'يرجى إدخال تاريخ صحيح.' : 'Enter a valid date.',
            'after' => $ar ? 'يجب أن يكون التاريخ لاحقاً للتاريخ السابق.' : 'The date must be after the previous date.',
            'file' => $ar ? 'يرجى رفع ملف صحيح.' : 'Upload a valid file.',
            'mimes' => $ar ? 'نوع الملف غير مدعوم.' : 'Unsupported file type.',
            'mimetypes' => $ar ? 'نوع الملف غير مدعوم.' : 'Unsupported file type.',
            'max.file' => $ar ? 'الملف كبير جداً.' : 'The file is too large.',
            'confirmed' => $ar ? 'التأكيد غير مطابق.' : 'The confirmation does not match.',
        ];
    }

    public function attributes(): array
    {
        return app()->getLocale() === 'ar' ? [
            'contact_name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'travelers_count' => 'عدد المسافرين',
            'departure_id' => 'الموعد',
            'service_type' => 'نوع الخدمة',
            'consent' => 'الموافقة',
            'amount' => 'المبلغ',
            'reason' => 'السبب',
            'password' => 'كلمة المرور',
        ] : [];
    }
}
