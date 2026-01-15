<?php

return [
    'order' => [
        'not_found' => 'الطلب غير موجود',
        'cannot_update_with_payments' => 'لا يمكن تحديث الطلب لأنه يحتوي على مدفوعات مرتبطة',
        'cannot_delete_with_payments' => 'لا يمكن حذف الطلب لأنه يحتوي على مدفوعات مرتبطة',
        'invalid_status' => 'حالة غير صحيحة. يجب أن تكون: قيد الانتظار، مؤكد، أو ملغي',
        'create_failed' => 'فشل إنشاء الطلب',
        'update_failed' => 'فشل تحديث الطلب',
        'delete_failed' => 'فشل حذف الطلب',
    ],
    'payment' => [
        'not_found' => 'الدفعة غير موجودة',
        'order_not_found' => 'الطلب غير موجود',
        'order_not_confirmed' => 'يمكن معالجة المدفوعات فقط للطلبات في حالة مؤكدة',
        'order_already_paid' => 'هذا الطلب لديه دفعة ناجحة بالفعل ولا يمكن الدفع مرة أخرى',
        'gateway_not_available' => 'بوابة الدفع غير متاحة',
        'gateway_not_found' => 'بوابة الدفع غير موجودة',
        'gateway_not_active' => 'بوابة الدفع غير نشطة',
        'gateway_class_not_found' => 'فئة بوابة الدفع :class غير موجودة',
        'gateway_invalid_interface' => 'يجب أن تطبق الفئة :class واجهة PaymentGatewayInterface',
        'gateway_invalid_instance' => 'يجب أن تطبق مثيل بوابة الدفع واجهة PaymentGatewayInterface',
        'gateway_creation_failed' => 'فشل إنشاء بوابة الدفع: :error',
        'processing_failed' => 'فشل معالجة الدفع',
    ],
    'auth' => [
        'invalid_credentials' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة',
        'registration_failed' => 'فشل التسجيل',
        'login_failed' => 'فشل تسجيل الدخول',
        'logout_failed' => 'فشل تسجيل الخروج',
        'token_refresh_failed' => 'فشل تحديث الرمز المميز',
        'get_user_failed' => 'فشل الحصول على معلومات المستخدم',
    ],
    'common' => [
        'validation_failed' => 'فشل التحقق',
        'unauthenticated' => 'غير مصادق',
        'resource_not_found' => 'المورد غير موجود',
        'generic_error' => 'حدث خطأ أثناء معالجة طلبك',
    ],
];
