<?php

return [
    'required'         => 'حقل :attribute مطلوب.',
    'required_without' => 'حقل :attribute مطلوب عند عدم وجود :values.',
    'prohibits'        => 'حقل :attribute لا يسمح بوجود :other.',
    'email'            => 'يجب أن يكون :attribute بريدًا إلكترونيًا صحيحًا.',
    'string'           => 'يجب أن يكون :attribute نصًا.',
    'integer'          => 'يجب أن يكون :attribute رقمًا صحيحًا.',
    'boolean'          => 'قيمة :attribute غير صحيحة.',
    'date'             => 'حقل :attribute ليس تاريخًا صحيحًا.',
    'date_format'      => 'حقل :attribute لا يطابق الصيغة :format.',
    'after'            => 'يجب أن يكون :attribute بعد :date.',
    'after_or_equal'   => 'يجب أن يكون :attribute تاريخًا لاحقًا أو مساويًا لـ :date.',
    'unique'           => 'قيمة :attribute مستخدمة من قبل.',
    'exists'           => 'القيمة المحددة في :attribute غير صالحة.',
    'in'               => 'القيمة المحددة في :attribute غير صالحة.',

    'max' => [
        'numeric' => 'يجب ألا تزيد قيمة :attribute عن :max.',
        'string'  => 'يجب ألا يزيد :attribute عن :max حرفًا.',
    ],
    'min' => [
        'numeric' => 'يجب أن تكون قيمة :attribute :min على الأقل.',
        'string'  => 'يجب ألا يقل :attribute عن :min أحرف.',
    ],

    'custom' => [
        'reservation_date' => [
            'after_or_equal' => 'لا يمكن أن يكون تاريخ الحجز في الماضي.',
        ],
        'end_time' => [

            'after' => 'يجب أن يكون وقت النهاية بعد وقت البداية.',
        ],
    ],

    // Field names shown inside the error messages.
    'attributes' => [
        'name'             => 'الاسم',
        'capacity'         => 'السعة',
        'is_active'        => 'نشطة',
        'room_id'          => 'الغرفة',
        'table_id'         => 'الطاولة',
        'customer_name'    => 'اسم العميل',
        'customer_phone'   => 'رقم الجوال',
        'guests'           => 'عدد الضيوف',
        'reservation_date' => 'التاريخ',
        'start_time'       => 'وقت البداية',
        'end_time'         => 'وقت النهاية',
        'email'            => 'البريد الإلكتروني',
        'password'         => 'كلمة المرور',
        'status'           => 'الحالة',
    ],
];