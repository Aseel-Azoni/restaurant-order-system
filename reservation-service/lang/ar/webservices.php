<?php

return [
    'nav'          => 'خدمات الويب',
    'title'        => 'REST و SOAP: عملية واحدة بأسلوبين',
    'intro'        => 'نفس السؤال "هل توجد غرفة أو طاولة متاحة؟" يُرسل إلى نقطة REST وإلى نقطة SOAP في هذه الخدمة. الاثنتان تشغّلان نفس كود ReservationService، والفرق فقط في أسلوب الرسالة.',
    'form_title'   => 'فحص التوفر',
    'send'         => 'إرسال إلى REST و SOAP',
    'hint_invalid' => 'جرّب عدد ضيوف = 0 أو تاريخاً قديماً أو وقت نهاية قبل البداية. يرد REST بالرمز HTTP 422 مع قائمة أخطاء JSON، ويرد SOAP بـ Fault.',

    'rest_title' => 'REST (‏JSON فوق HTTP)',
    'soap_title' => 'SOAP (غلاف XML)',
    'request'    => 'الطلب',
    'response'   => 'الرد',

    'rest_note' => 'المورد هو /api/availability والإجراء هو أسلوب HTTP (‏GET). الرد رمز حالة وجسم JSON. الخادم لا يتذكر شيئاً بين طلبين (stateless).',
    'soap_note' => 'طلب POST واحد إلى نقطة واحدة. العملية (CheckAvailability) داخل Body في ملف XML، وملف WSDL يصف العمليات. الخطأ يعود على شكل Fault.',
    'wsdl'      => 'فتح ملف WSDL (عقد الخدمة)',

    'token_hidden' => 'رمز Bearer مخفي في هذه الصفحة.',

    'parts_title' => 'الأجزاء الأربعة لرسالة SOAP',
    'parts'       => [
        ['name' => 'Envelope', 'required' => 'إلزامي', 'text' => 'يحدد أن ملف XML هو رسالة SOAP ويغلّف كل شيء.'],
        ['name' => 'Header', 'required' => 'اختياري', 'text' => 'معلومات إضافية مثل رمز الأمان. هنا يسافر الرمز في ترويسة HTTP Authorization، لذلك لا نستخدم Header الخاص بـ SOAP.'],
        ['name' => 'Body', 'required' => 'إلزامي', 'text' => 'العملية ومعاملاتها، أو الرد.'],
        ['name' => 'Fault', 'required' => 'اختياري، داخل Body', 'text' => 'الخطأ. الرمز Client يعني أن المرسل أخطأ (مثل HTTP 4xx)، والرمز Server يعني أن الخدمة فشلت (مثل HTTP 5xx). في SOAP 1.2 يسميان Sender و Receiver.'],
    ],

    'compare_title' => 'REST مقابل SOAP',
    'feature'       => 'الخاصية',
    'rows'          => [
        ['feature' => 'ما هو', 'rest' => 'نمط معماري (مجموعة مبادئ)', 'soap' => 'بروتوكول اتصال'],
        ['feature' => 'صيغة الرسالة', 'rest' => 'JSON أو XML أو نص عادي', 'soap' => 'XML فقط'],
        ['feature' => 'النقل', 'rest' => 'HTTP (‏GET و POST و PUT و DELETE)', 'soap' => 'HTTP أو SMTP أو TCP'],
        ['feature' => 'الأداء', 'rest' => 'خفيف وأسرع', 'soap' => 'أبطأ بسبب حجم XML'],
        ['feature' => 'الأمان', 'rest' => 'HTTPS مع OAuth أو JWT أو مفاتيح API', 'soap' => 'WS-Security مدمج'],
        ['feature' => 'المرونة', 'rest' => 'مرن وبصيغ كثيرة', 'soap' => 'صارم بقواعد XML محددة'],
        ['feature' => 'الحالة', 'rest' => 'بدون حالة (stateless)', 'soap' => 'بحالة أو بدونها'],
        ['feature' => 'سهولة الاستخدام', 'rest' => 'بسيط في البناء والاختبار', 'soap' => 'معقد: يحتاج WSDL وأغلفة'],
        ['feature' => 'الأنسب لـ', 'rest' => 'تطبيقات الويب والجوال وواجهات API العامة', 'soap' => 'المؤسسات والبنوك والمعاملات'],
        ['feature' => 'في هذا المشروع', 'rest' => 'GET /api/availability والرد JSON', 'soap' => 'POST /api/soap/reservations والرد XML'],
    ],
];