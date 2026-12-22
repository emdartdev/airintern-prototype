<?php

/*
| style: info | offer | urgent      type: bar | popup
| Text is stored per language here because the admin will edit it.
*/

return [
    [
        'id' => 1, 'type' => 'bar', 'style' => 'offer', 'enabled' => true, 'closable' => true,
        'starts_at' => '2026-12-01 00:00', 'ends_at' => '2027-01-31 23:59:59', 'route' => 'all-access',
        'text' => [
            'en' => 'Year-end offer: one payment opens every course until 31 January.',
            'bn' => 'বছর শেষের অফার: ৩১ জানুয়ারি পর্যন্ত এক পেমেন্টেই সব কোর্স।',
            'ar' => 'عرض نهاية العام: دفعة واحدة تفتح لك كل الدورات، حتى 31 يناير.',
            'zh' => '年终优惠：1 月 31 日前，一次付款即可学习全部课程。',
        ],
        'link' => ['en' => 'See the offer', 'bn' => 'অফারটি দেখুন', 'ar' => 'شاهد العرض', 'zh' => '查看优惠'],
    ],
    [
        'id' => 2, 'type' => 'popup', 'style' => 'urgent', 'enabled' => true, 'closable' => true,
        'starts_at' => '2026-12-01 00:00', 'ends_at' => '2027-01-31 23:59:59', 'route' => 'contact',
        'title' => [
            'en' => 'Live classes move to 8 pm this week',
            'bn' => 'এ সপ্তাহে লাইভ ক্লাস রাত ৮টায়',
            'ar' => 'الحصص المباشرة في الثامنة مساءً هذا الأسبوع',
            'zh' => '本周直播课改为晚上 8 点',
        ],
        'text' => [
            'en' => 'This is a sample notice. All live classes from Sunday to Thursday start at 8 pm Bangladesh time. Your class link stays the same.',
            'bn' => 'এটি একটি নমুনা নোটিশ। রবি থেকে বৃহস্পতিবার সব লাইভ ক্লাস বাংলাদেশ সময় রাত ৮টায় শুরু হবে। আপনার ক্লাসের লিংক আগেরটাই থাকবে।',
            'ar' => 'هذا إشعار تجريبي. تبدأ كل الحصص المباشرة من الأحد إلى الخميس في الثامنة مساءً بتوقيت بنغلاديش. رابط حصتك لم يتغير.',
            'zh' => '这是一条示例通知。周日至周四的所有直播课均于孟加拉国时间晚上 8 点开始，上课链接不变。',
        ],
        'link' => ['en' => 'Ask a question', 'bn' => 'প্রশ্ন করুন', 'ar' => 'اطرح سؤالاً', 'zh' => '我要提问'],
    ],
];
