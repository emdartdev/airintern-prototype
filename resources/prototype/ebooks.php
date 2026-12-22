<?php

/* PLACEHOLDERS: titles and page counts. 'tone' picks the cover color. Sample pages stay in English. */

$sample = [
    ['How to use this book', 'Keep it open on your phone while you work. Each page answers one question. The index at the end lists every question in alphabetical order.'],
    ['Read the code from left to right', 'Codes look difficult because they are short. Split them into parts. DAC is a city, 15JAN is a date and Y is a booking class. When you can name each part, the whole line is easy.'],
];

return [
    'gds-command-handbook' => ['tone' => 'ink', 'icon' => 'terminal', 'pages' => 96, 'preview' => $sample, 'title' => t4('GDS Command Handbook', 'GDS কমান্ড হ্যান্ডবুক', 'دليل أوامر GDS', 'GDS 指令手册'), 'summary' => t4('The everyday commands of Sabre, Amadeus and Galileo, side by side.', 'Sabre, Amadeus ও Galileo-র প্রতিদিনের কমান্ড, পাশাপাশি।', 'الأوامر اليومية في Sabre وAmadeus وGalileo جنبًا إلى جنب.', 'Sabre、Amadeus 和 Galileo 常用指令对照。'),
        'inside' => [t4('Availability, booking and pricing commands', 'সিট, বুকিং ও ভাড়ার কমান্ড', 'أوامر المقاعد والحجز والأسعار', '查询、预订和票价指令'), t4('Error messages and what they mean', 'এরর মেসেজ ও তার অর্থ', 'رسائل الخطأ ومعانيها', '错误提示及含义'), t4('A one-page sheet to print', 'প্রিন্টের জন্য এক পৃষ্ঠার শিট', 'ورقة واحدة للطباعة', '一页打印速查表')]],
    'airline-airport-codes' => ['tone' => 'sign', 'icon' => 'plane', 'pages' => 64, 'preview' => $sample, 'title' => t4('Airline and Airport Codes', 'এয়ারলাইন ও এয়ারপোর্ট কোড', 'رموز شركات الطيران والمطارات', '航空公司与机场代码'), 'summary' => t4('The codes a Bangladeshi agency uses most, with ways to remember them.', 'বাংলাদেশের এজেন্সিতে বেশি লাগে এমন কোড, মনে রাখার উপায়সহ।', 'أكثر الرموز استخدامًا في وكالات بنغلاديش مع طرق لحفظها.', '孟加拉国旅行社最常用的代码及记忆方法。'),
        'inside' => [t4('Codes by region', 'অঞ্চল অনুযায়ী কোড', 'رموز حسب المنطقة', '按地区分类的代码'), t4('Cities with more than one airport', 'একাধিক এয়ারপোর্ট আছে এমন শহর', 'مدن بها أكثر من مطار', '拥有多个机场的城市'), t4('Practice tests', 'অনুশীলন পরীক্ষা', 'اختبارات تدريبية', '练习题')]],
    'visa-file-guide' => ['tone' => 'runway', 'icon' => 'stamp', 'pages' => 80, 'preview' => $sample, 'title' => t4('Visa File Guide', 'ভিসা ফাইল গাইড', 'دليل ملفات التأشيرات', '签证材料指南'), 'summary' => t4('What goes in a file, in which order, and why.', 'ফাইলে কী থাকবে, কোন ক্রমে, কেন।', 'ما الذي يوضع في الملف وبأي ترتيب ولماذا.', '材料包含什么、按什么顺序、为什么。'),
        'inside' => [t4('Tourist, work and student files', 'ট্যুরিস্ট, ওয়ার্ক ও স্টুডেন্ট ফাইল', 'ملفات السياحة والعمل والدراسة', '旅游、工作和学生签证材料'), t4('Sample cover letters', 'নমুনা কভার লেটার', 'نماذج خطابات', '说明信范例'), t4('Questions clients ask', 'গ্রাহকের সাধারণ প্রশ্ন', 'أسئلة العملاء', '客户常问的问题')]],
    'travel-english' => ['tone' => 'white', 'icon' => 'messages-square', 'pages' => 72, 'preview' => $sample, 'title' => t4('English for the Travel Desk', 'ট্রাভেল ডেস্কের ইংরেজি', 'الإنجليزية لمكتب السفر', '旅行柜台英语'), 'summary' => t4('Short sentences for calls, emails and difficult customers.', 'ফোন, ইমেইল ও কঠিন গ্রাহকের জন্য ছোট ছোট বাক্য।', 'جمل قصيرة للمكالمات والرسائل والعملاء الصعبين.', '用于电话、邮件和应对难缠客户的短句。'),
        'inside' => [t4('Phone sentences', 'ফোনের বাক্য', 'جمل الهاتف', '电话用语'), t4('Email templates', 'ইমেইল টেমপ্লেট', 'قوالب رسائل', '邮件模板'), t4('Bangla meaning for each sentence', 'প্রতিটি বাক্যের বাংলা অর্থ', 'المعنى بالبنغالية لكل جملة', '每句附孟加拉语释义')]],
];
