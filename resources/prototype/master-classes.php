<?php

/* Short live classes. PLACEHOLDERS: topics and hours. 'in' is days from today, so the samples never go out of date. */

return [
    'reissue-refund-day' => ['code' => 'RRD', 'meeting_url' => 'https://zoom.us/j/0000000000', 'in' => 9, 'time' => '10:00', 'hours' => 5, 'seats' => 14, 'team' => 'instructor-1',
        'title' => t4('Reissue and refund in one day', 'এক দিনে রিইস্যু ও রিফান্ড', 'إعادة الإصدار والاسترداد في يوم واحد', '一天学会改签与退票'),
        'summary' => t4('Calculate penalties and fare differences by hand, then in the system.', 'জরিমানা ও ভাড়ার পার্থক্য আগে হাতে, পরে সিস্টেমে হিসাব করুন।', 'احسب الغرامات وفروق الأسعار يدويًا ثم في النظام.', '先手动计算罚金和差价，再在系统中操作。'),
        'know' => t4('You can already issue a ticket in one GDS.', 'আপনি একটি GDS-এ টিকিট ইস্যু করতে পারেন।', 'تستطيع إصدار تذكرة في أحد أنظمة GDS.', '您已能在一种 GDS 中出票。'),
        'take' => [t4('A calculation sheet for reissue and refund', 'রিইস্যু ও রিফান্ড হিসাবের শিট', 'جدول لحساب إعادة الإصدار والاسترداد', '改签与退票计算表'), t4('Six solved cases', 'ছয়টি সমাধান করা কেস', 'ست حالات محلولة', '六个案例解析')],
        'agenda' => [['10:00', t4('Reading penalty rules', 'জরিমানার নিয়ম পড়া', 'قراءة قواعد الغرامات', '看懂罚金规则')], ['11:15', t4('Fare difference by hand', 'হাতে ভাড়ার পার্থক্য হিসাব', 'حساب فرق السعر يدويًا', '手动计算差价')], ['13:30', t4('Three reissue cases', 'রিইস্যুর তিনটি কেস', 'ثلاث حالات إعادة إصدار', '三个改签案例')], ['14:15', t4('Three refund cases', 'রিফান্ডের তিনটি কেস', 'ثلاث حالات استرداد', '三个退票案例')]]],
    'group-booking' => ['code' => 'GRP', 'in' => 16, 'time' => '19:00', 'hours' => 3, 'seats' => 22, 'team' => 'instructor-1',
        'title' => t4('Group bookings without panic', 'সহজে গ্রুপ বুকিং', 'حجوزات المجموعات بلا توتر', '从容处理团队预订'),
        'summary' => t4('Requests, deposits, name lists and deadlines for groups of 10 or more.', '১০ জনের বেশি গ্রুপের অনুরোধ, ডিপোজিট, নামের তালিকা ও শেষ সময়।', 'الطلبات والعربون وقوائم الأسماء والمواعيد لمجموعات من 10 أفراد فأكثر.', '10 人以上团队的申请、押金、名单和期限。'),
        'know' => t4('You can create a normal booking.', 'আপনি সাধারণ বুকিং তৈরি করতে পারেন।', 'تستطيع إنشاء حجز عادي.', '您已会创建普通预订。'),
        'take' => [t4('A deadline calendar template', 'শেষ সময়ের ক্যালেন্ডার টেমপ্লেট', 'قالب تقويم للمواعيد', '期限日历模板')],
        'agenda' => [['19:00', t4('Asking for a group fare', 'গ্রুপ ভাড়া চাওয়া', 'طلب سعر مجموعة', '申请团队票价')], ['20:00', t4('Deposits and deadlines', 'ডিপোজিট ও শেষ সময়', 'العربون والمواعيد', '押金与期限')], ['21:00', t4('Name lists and changes', 'নামের তালিকা ও পরিবর্তন', 'قوائم الأسماء والتعديلات', '名单与变更')]]],
    'visa-file-clinic' => ['code' => 'VFC', 'in' => 24, 'time' => '15:00', 'hours' => 4, 'seats' => 3, 'team' => 'instructor-2',
        'title' => t4('Visa file clinic', 'ভিসা ফাইল ক্লিনিক', 'عيادة ملفات التأشيرات', '签证材料诊断课'),
        'summary' => t4('Bring a file with the names removed. We find what is weak and fix it together.', 'নাম মুছে একটি ফাইল আনুন। দুর্বল জায়গা খুঁজে একসাথে ঠিক করব।', 'أحضر ملفًا بعد حذف الأسماء. نكتشف نقاط الضعف ونصلحها معًا.', '带一份隐去姓名的材料，我们一起找出问题并改正。'),
        'know' => t4('You have prepared at least one visa file.', 'আপনি অন্তত একটি ভিসা ফাইল তৈরি করেছেন।', 'جهّزت ملف تأشيرة واحدًا على الأقل.', '您至少准备过一份签证材料。'),
        'take' => [t4('A review checklist', 'যাচাইয়ের চেকলিস্ট', 'قائمة مراجعة', '审核清单')],
        'agenda' => [['15:00', t4('How officers read a file', 'কর্মকর্তারা যেভাবে ফাইল পড়েন', 'كيف يقرأ الموظفون الملف', '签证官如何看材料')], ['16:00', t4('Your files, one by one', 'একে একে আপনাদের ফাইল', 'ملفاتكم واحدًا تلو الآخر', '逐份查看学员材料')], ['18:15', t4('Writing a better cover letter', 'আরও ভালো কভার লেটার', 'كتابة خطاب أفضل', '写好说明信')]]],
];
