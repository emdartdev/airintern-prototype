<?php

/*
| Notices that only signed-in students see. PLACEHOLDERS.
| kind: module | lesson | live | info     course: a course slug, or null for every student
| in: days from today when it was published     popup: also opens once after log in
*/

return [
    'new-module' => ['kind' => 'module', 'course' => 'sabre-master-class', 'in' => 0, 'enabled' => true, 'popup' => true, 'image' => 'demo/student-module.webp', 'link' => null,
        'title' => t4('New module: Reissue and refund', 'নতুন মডিউল: রিইস্যু ও রিফান্ড', 'وحدة جديدة: إعادة الإصدار والاسترداد', '新模块：改签与退票'),
        'text' => t4('[Sample] Four new lessons are open in your Sabre course. Start with the penalty calculation.', '[নমুনা] আপনার Sabre কোর্সে চারটি নতুন লেসন খোলা হয়েছে। জরিমানার হিসাব দিয়ে শুরু করুন।', '[نموذج] أربعة دروس جديدة متاحة في دورة Sabre. ابدأ بحساب الغرامات.', '[示例] 您的 Sabre 课程新开放了四节课。请从罚金计算开始。')],
    'class-time' => ['kind' => 'live', 'course' => null, 'in' => -1, 'enabled' => true, 'popup' => false, 'image' => null, 'link' => null,
        'title' => t4('Live classes start at 8 pm this week', 'এ সপ্তাহে লাইভ ক্লাস রাত ৮টায়', 'الحصص المباشرة في الثامنة مساءً هذا الأسبوع', '本周直播课晚上 8 点开始'),
        'text' => t4('[Sample] From Sunday to Thursday. Your join link stays the same.', '[নমুনা] রবি থেকে বৃহস্পতিবার। যোগ দেওয়ার লিংক আগেরটাই থাকবে।', '[نموذج] من الأحد إلى الخميس. رابط الدخول لم يتغير.', '[示例] 周日至周四，加入链接不变。')],
    'visa-lesson' => ['kind' => 'lesson', 'course' => 'visa-processing', 'in' => -4, 'enabled' => true, 'popup' => false, 'image' => null, 'link' => null,
        'title' => t4('Lesson 3 has been updated', 'লেসন ৩ হালনাগাদ হয়েছে', 'تم تحديث الدرس 3', '第 3 课已更新'),
        'text' => t4('[Sample] The document list now follows the latest embassy form.', '[নমুনা] কাগজের তালিকা এখন এম্বাসির নতুন ফর্ম অনুযায়ী।', '[نموذج] قائمة المستندات تتبع الآن أحدث نموذج للسفارة.', '[示例] 材料清单已按使馆最新表格更新。')],
];
