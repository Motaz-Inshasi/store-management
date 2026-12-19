<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'email' => 'حقل :attribute يجب أن يكون بريدًا إلكترونيًا صحيحًا.',
    'numeric' => 'حقل :attribute يجب أن يكون رقمًا.',
    'integer' => 'حقل :attribute يجب أن يكون عددًا صحيحًا.',
    'exists' => 'قيمة :attribute غير موجودة.',
    'unique' => 'قيمة :attribute مستخدمة من قبل.',
    'string' => 'حقل :attribute يجب أن يكون نصًا.',
    'min' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min حروف.',
    ],
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرفًا.',
    ],

    'attributes' => [
        'name' => 'الاسم',
        'price' => 'السعر',
        'quantity' => 'الكمية',
        'category_id' => 'الصنف',
        'description' => 'الوصف',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
    ],
];
