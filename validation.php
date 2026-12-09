<?php
// Arabic overrides for the most common rules; missing keys fall back to English.
return [
    'required' => 'حقل :attribute مطلوب.',
    'email' => 'يجب أن يكون :attribute بريداً إلكترونياً صحيحاً.',
    'unique' => ':attribute مستخدم من قبل.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'min' => ['string' => 'يجب ألا يقل :attribute عن :min أحرف.', 'numeric' => 'يجب ألا يقل :attribute عن :min.'],
    'max' => ['string' => 'يجب ألا يزيد :attribute عن :max حرفاً.', 'numeric' => 'يجب ألا يزيد :attribute عن :max.'],
    'numeric' => 'يجب أن يكون :attribute رقماً.',
    'integer' => 'يجب أن يكون :attribute عدداً صحيحاً.',
    'in' => 'القيمة المختارة في :attribute غير صحيحة.',
    'exists' => 'القيمة المختارة في :attribute غير صحيحة.',
    'attributes' => [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور', 'phone' => 'رقم الهاتف',
        'street' => 'العنوان', 'city' => 'المدينة', 'country' => 'الدولة', 'message' => 'الرسالة', 'subject' => 'الموضوع',
        'quantity' => 'الكمية', 'size' => 'المقاس', 'color' => 'اللون', 'code' => 'الكود',
    ],
];
