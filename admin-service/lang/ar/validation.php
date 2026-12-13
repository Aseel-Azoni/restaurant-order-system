<?php

return [
    'required'  => 'حقل :attribute مطلوب.',
    'string'    => 'حقل :attribute يجب أن يكون نصاً.',
    'email'     => 'يجب أن يكون :attribute بريداً إلكترونياً صحيحاً.',
    'unique'    => ':attribute مستخدم من قبل.',
    'exists'    => ':attribute المحدد غير صحيح.',
    'numeric'   => 'حقل :attribute يجب أن يكون رقماً.',
    'boolean'   => 'حقل :attribute يجب أن يكون صح أو خطأ.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'max' => [
        'string'  => 'يجب ألا يزيد :attribute عن :max حرفاً.',
        'numeric' => 'يجب ألا يزيد :attribute عن :max.',
    ],
    'min' => [
        'string'  => 'يجب ألا يقل :attribute عن :min أحرف.',
        'numeric' => 'يجب ألا يقل :attribute عن :min.',
    ],

    'attributes' => [
        'name'         => 'الاسم',
        'email'        => 'البريد الإلكتروني',
        'password'     => 'كلمة المرور',
        'role_id'      => 'الدور',
        'category_id'  => 'التصنيف',
        'name_en'      => 'الاسم بالإنجليزية',
        'name_ar'      => 'الاسم بالعربية',
        'price'        => 'السعر',
        'is_available' => 'التوفر',
        'number'       => 'رقم الطاولة',
        'seats'        => 'عدد المقاعد',
        'capacity'     => 'السعة',
        'is_active'    => 'الحالة',
        'status'       => 'الحالة',
    ],
];
