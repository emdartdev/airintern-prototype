<?php

/* PLACEHOLDERS: sample records that only the admin sees. Days are counted back from today. */

$student = fn (int $n) => t4("Sample student $n", 'নমুনা শিক্ষার্থী '.strtr((string) $n, ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']), "طالب تجريبي $n", "示例学员 $n");

return [
    'sales' => [18500, 9500, 0, 26000, 14200, 31800, 12700], // oldest first, last one is today
    'enrolments' => [2, 1, 0, 3, 2, 4, 1],
    'students' => [
        's1' => ['name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'email' => 'student@example.com', 'phone' => '01700000000', 'courses' => 2, 'status' => 'active'],
        's2' => ['name' => $student(2), 'email' => 'student2@example.com', 'phone' => '01700000002', 'courses' => 1, 'status' => 'active'],
        's3' => ['name' => $student(3), 'email' => 'student3@example.com', 'phone' => '01700000003', 'courses' => 3, 'status' => 'active'],
        's4' => ['name' => $student(4), 'email' => 'student4@example.com', 'phone' => '01700000004', 'courses' => 1, 'status' => 'blocked'],
    ],
    'licences' => [
        'L-4F7Q-SBR' => ['name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'item' => 'course:sabre-master-class', 'email' => 'student@example.com', 'devices' => '2 / 2', 'status' => 'active', 'own' => true],
        'L-4F7Q-VSA' => ['name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'item' => 'course:visa-processing', 'email' => 'student@example.com', 'devices' => '2 / 2', 'status' => 'active', 'own' => true],
        'L-4F7Q-RRD' => ['name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'item' => 'mc:reissue-refund-day', 'email' => 'student@example.com', 'devices' => '1 / 2', 'status' => 'active', 'own' => true],
        'L-4F7Q-GCH' => ['name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'item' => 'ebook:gds-command-handbook', 'email' => 'student@example.com', 'devices' => '1 / 2', 'status' => 'active', 'own' => true],
        'L-4F7Q-VFG' => ['name' => t4('Sample student', 'নমুনা শিক্ষার্থী', 'طالب تجريبي', '示例学员'), 'item' => 'ebook:visa-file-guide', 'email' => 'student@example.com', 'devices' => '1 / 2', 'status' => 'active', 'own' => true],
        'L-9KD2-VSA' => ['name' => $student(4), 'item' => 'course:visa-processing', 'email' => 'student4@example.com', 'devices' => '2 / 2', 'status' => 'blocked'],
    ],
    'security' => [
        'g1' => ['name' => $student(4), 'item' => 'course:visa-processing', 'guard' => 'screenshot', 'days' => 0, 'status' => 'new'],
        'g2' => ['name' => $student(3), 'item' => 'ebook:gds-command-handbook', 'guard' => 'print', 'days' => 1, 'status' => 'new'],
        'g3' => ['name' => $student(4), 'item' => 'course:visa-processing', 'guard' => 'record', 'days' => 3, 'status' => 'warned'],
    ],
    'orders' => [
        'TKA-10483' => ['name' => $student(2), 'item' => 'course:visa-processing', 'days' => 0, 'method' => 'bKash', 'status' => 'pending'],
        'TKA-10482' => ['name' => $student(1), 'item' => 'sim:sabre:standard', 'days' => 3, 'method' => 'bKash', 'status' => 'paid'],
        'TKA-10480' => ['name' => $student(3), 'item' => 'access:1y', 'days' => 3, 'method' => 'Card', 'status' => 'paid'],
        'TKA-10479' => ['name' => $student(4), 'item' => 'course:amadeus-master-class', 'days' => 4, 'method' => 'Nagad', 'status' => 'failed'],
        'TKA-10477' => ['name' => $student(1), 'item' => 'ebook:travel-english', 'days' => 4, 'method' => 'Nagad', 'status' => 'pending'],
        'TKA-10290' => ['name' => $student(1), 'item' => 'resource:group-deadlines', 'days' => 46, 'method' => 'Card', 'status' => 'refunded'],
    ],
    'coupons' => [
        'WELCOME10' => ['percent' => 10, 'in' => 40, 'used' => 12, 'enabled' => true],
        'OLD5' => ['percent' => 5, 'in' => -20, 'used' => 31, 'enabled' => true],
    ],
    'affiliates' => [
        'a1' => ['name' => $student(1), 'status' => 'active', 'rate' => 10, 'owed' => 950, 'method' => 'bKash'],
        'a2' => ['name' => $student(3), 'status' => 'waiting', 'rate' => 10, 'owed' => 0, 'method' => 'Nagad'],
        'a3' => ['name' => $student(4), 'status' => 'paused', 'rate' => 10, 'owed' => 0, 'method' => 'bKash'],
    ],
    'messages' => [
        'm1' => ['name' => t4('Sample visitor 1', 'নমুনা ভিজিটর ১', 'زائر تجريبي 1', '示例访客 1'), 'type' => 'consultation', 'days' => 0, 'status' => 'new', 'email' => 'visitor1@example.com', 'phone' => '01700000011', 'message' => t4('[Sample] I want a first job in travel. Saturday at 18:00 is good for me.', '[নমুনা] ট্রাভেলে প্রথম চাকরি চাই। শনিবার ১৮:০০টায় সুবিধা হবে।', '[نموذج] أريد أول وظيفة في السفر. يناسبني السبت الساعة 18:00.', '[示例] 我想找第一份旅游业工作，周六 18:00 方便。')],
        'm2' => ['name' => t4('Sample agency', 'নমুনা এজেন্সি', 'وكالة تجريبية', '示例旅行社'), 'type' => 'quote', 'days' => 1, 'status' => 'new', 'email' => 'agency@example.com', 'phone' => '01700000012', 'message' => t4('[Sample] We need a website with tour packages and a visa page.', '[নমুনা] ট্যুর প্যাকেজ ও ভিসা পেজসহ একটি ওয়েবসাইট দরকার।', '[نموذج] نحتاج موقعًا به باقات رحلات وصفحة تأشيرات.', '[示例] 我们需要一个包含旅游线路和签证页面的网站。')],
        'm3' => ['name' => t4('Sample visitor 2', 'নমুনা ভিজিটর ২', 'زائر تجريبي 2', '示例访客 2'), 'type' => 'abroad', 'days' => 2, 'status' => 'answered', 'email' => 'visitor2@example.com', 'phone' => '01700000013', 'message' => t4('[Sample] Interested in Malaysia, hotel management.', '[নমুনা] মালয়েশিয়ায় হোটেল ম্যানেজমেন্ট পড়তে আগ্রহী।', '[نموذج] مهتم بماليزيا، إدارة الفنادق.', '[示例] 对马来西亚的酒店管理感兴趣。')],
        'm4' => ['name' => t4('Sample visitor 3', 'নমুনা ভিজিটর ৩', 'زائر تجريبي 3', '示例访客 3'), 'type' => 'contact', 'days' => 5, 'status' => 'answered', 'email' => 'visitor3@example.com', 'phone' => '01700000014', 'message' => t4('[Sample] Can I pay in two parts?', '[নমুনা] দুই ভাগে পেমেন্ট করা যাবে?', '[نموذج] هل يمكنني الدفع على دفعتين؟', '[示例] 可以分两次付款吗？')],
    ],
    'reviews' => [ // The sample student's own work is added to this list by AdminStore.
        'r1' => ['name' => $student(2), 'course' => 'visa-processing', 'assignment' => t4('Find the official rules for one country', 'একটি দেশের সরকারি নিয়ম খুঁজে বের করুন'), 'days' => 1, 'status' => 'submitted'],
        'r2' => ['name' => $student(3), 'course' => 'travel-accounting', 'assignment' => t4('Record ten sample sales', 'দশটি নমুনা বিক্রির হিসাব লিখুন'), 'days' => 2, 'status' => 'submitted'],
        'r3' => ['name' => $student(4), 'course' => 'visa-processing', 'assignment' => t4('Prepare one complete file', 'একটি সম্পূর্ণ ফাইল তৈরি করুন'), 'days' => 9, 'status' => 'approved'],
    ],
];
