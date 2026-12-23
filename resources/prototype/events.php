<?php

/* PLACEHOLDERS. 'in' is days from today; a negative number is a past event. */

return [
    'first-job-in-ticketing' => ['meeting_url' => 'https://meet.google.com/xxx-xxxx-xxx', 'type' => 'online', 'in' => 6, 'time' => '20:00', 'minutes' => 75, 'seats' => 48, 'price' => 0, 'team' => 'instructor-1',
        'title' => t4('Your first job in ticketing: what to prepare', 'টিকেটিংয়ে প্রথম চাকরি: যেভাবে প্রস্তুতি নেবেন', 'أول وظيفة في التذاكر: كيف تستعد', '第一份票务工作：如何准备'),
        'summary' => t4('What the desk does, which skills to learn first and what an interview looks like.', 'ডেস্কে কী কাজ, কোন দক্ষতা আগে শিখবেন, ইন্টারভিউ কেমন হয়।', 'ماذا يفعل المكتب وأي المهارات تتعلم أولاً وكيف تكون المقابلة.', '柜台做什么、先学哪些技能、面试是什么样的。'),
        'points' => [t4('A normal day on a ticketing desk', 'টিকেটিং ডেস্কের একটি সাধারণ দিন', 'يوم عادي في مكتب التذاكر', '票务柜台的一天'), t4('Skills to learn in your first three months', 'প্রথম তিন মাসে যা শিখবেন', 'مهارات أول ثلاثة أشهر', '前三个月要学的技能'), t4('Questions and answers', 'প্রশ্ন ও উত্তর', 'أسئلة وأجوبة', '问答')]],
    'agency-numbers' => ['type' => 'in_person', 'in' => 19, 'time' => '16:00', 'minutes' => 120, 'seats' => 0, 'price' => 500, 'team' => 'instructor-3',
        'title' => t4('Agency owners: read your numbers in 10 minutes', 'এজেন্সি মালিক: ১০ মিনিটে নিজের হিসাব বুঝুন', 'لأصحاب الوكالات: اقرأ أرقامك في 10 دقائق', '旅行社老板：10 分钟看懂账目'),
        'summary' => t4('Three reports that show if your agency is healthy.', 'আপনার এজেন্সি ঠিক আছে কি না, তিনটি রিপোর্টে বুঝুন।', 'ثلاثة تقارير تبيّن وضع وكالتك.', '三份报表看出旅行社经营状况。'),
        'points' => [t4('Money you are owed', 'আপনার পাওনা টাকা', 'المبالغ المستحقة لك', '应收款'), t4('Profit by service', 'সেবা অনুযায়ী লাভ', 'الربح حسب الخدمة', '各项服务的利润'), t4('Cash for the next 30 days', 'আগামী ৩০ দিনের নগদ টাকা', 'السيولة للثلاثين يومًا القادمة', '未来 30 天的现金')]],
    'ai-for-agents' => ['type' => 'online', 'in' => 27, 'time' => '20:30', 'minutes' => 60, 'seats' => 95, 'price' => 0, 'team' => 'instructor-4',
        'title' => t4('AI for travel agents: five safe uses', 'ট্রাভেল এজেন্টের জন্য AI: পাঁচটি নিরাপদ ব্যবহার', 'الذكاء الاصطناعي لوكلاء السفر: خمسة استخدامات آمنة', '旅行顾问用 AI：五种安全用法'),
        'summary' => t4('Live examples with emails, itineraries and offers.', 'ইমেইল, ভ্রমণসূচি ও অফারের সরাসরি উদাহরণ।', 'أمثلة مباشرة على الرسائل وبرامج الرحلات والعروض.', '邮件、行程和优惠文案的现场示例。'),
        'points' => [t4('What to never paste into AI', 'AI-তে যা কখনও দেবেন না', 'ما لا تلصقه أبدًا في الأداة', '哪些内容绝不能粘贴给 AI'), t4('Five prompts you can reuse', 'বারবার ব্যবহারের পাঁচটি নির্দেশ', 'خمسة أوامر قابلة لإعادة الاستخدام', '五条可重复使用的提示词')]],
    'sabre-or-amadeus' => ['type' => 'online', 'in' => -20, 'time' => '20:00', 'minutes' => 58, 'seats' => 0, 'price' => 0, 'team' => 'instructor-1', 'recording' => true,
        'title' => t4('Sabre or Amadeus: which should you learn first?', 'Sabre নাকি Amadeus: আগে কোনটি শিখবেন?', 'Sabre أم Amadeus: أيهما تتعلم أولاً؟', 'Sabre 还是 Amadeus：先学哪个？'),
        'summary' => t4('We compare the two and explain how to choose by the jobs near you.', 'দুটির তুলনা আর আপনার এলাকার চাকরি দেখে বাছাইয়ের উপায়।', 'نقارن بينهما ونشرح كيف تختار حسب الوظائف القريبة منك.', '对比两者，并根据您所在地的岗位来选择。'),
        'points' => [t4('What is the same', 'কোথায় মিল', 'أوجه التشابه', '相同之处'), t4('What is different', 'কোথায় পার্থক্য', 'أوجه الاختلاف', '不同之处'), t4('How to choose', 'কীভাবে বাছবেন', 'كيف تختار', '如何选择')]],
    'visa-mistakes' => ['type' => 'in_person', 'in' => -45, 'time' => '15:00', 'minutes' => 90, 'seats' => 0, 'price' => 0, 'team' => 'instructor-2', 'recording' => false,
        'title' => t4('Common mistakes in visa files', 'ভিসা ফাইলের সাধারণ ভুল', 'أخطاء شائعة في ملفات التأشيرات', '签证材料的常见错误'),
        'summary' => t4('A seminar with sample files.', 'নমুনা ফাইল নিয়ে একটি সেমিনার।', 'ندوة مع ملفات نموذجية.', '结合样本材料的讲座。'),
        'points' => [t4('Names and dates', 'নাম ও তারিখ', 'الأسماء والتواريخ', '姓名与日期'), t4('Bank papers', 'ব্যাংকের কাগজ', 'أوراق البنك', '银行材料')]],
];
