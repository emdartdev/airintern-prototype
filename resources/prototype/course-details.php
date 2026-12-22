<?php

/*
| Full content for the courses, except the Sabre Master Class (lang/{locale}/course-sabre-master-class.php).
| English and Bangla. Arabic and Chinese show the English text with a note.
| module: [title, [lessons], assignment or null]. The first two lessons are free previews.
| PLACEHOLDERS: sample curriculum, to be confirmed by the instructors.
*/

return [
    'amadeus-master-class' => [
        'headline' => t4('Learn Amadeus from the first search to a finished ticket', 'প্রথম সার্চ থেকে টিকিট পর্যন্ত Amadeus শিখুন', 'تعلّم Amadeus من أول بحث حتى التذكرة', '从第一次查询到出票，学会 Amadeus'),
        'jobs' => ['reservation', 'ticketing'],
        'outcome' => [t4('Search flights and choose the right booking class', 'ফ্লাইট খুঁজে সঠিক বুকিং ক্লাস বেছে নিতে পারবেন'), t4('Create a complete PNR and end it without errors', 'ভুল ছাড়া সম্পূর্ণ PNR তৈরি ও সেভ করতে পারবেন'), t4('Price a booking and store the fare', 'বুকিংয়ের ভাড়া হিসাব করে সংরক্ষণ করতে পারবেন'), t4('Issue and void an e-ticket', 'ই-টিকিট ইস্যু ও ভয়েড করতে পারবেন')],
        'audience' => t4('You want a reservation or ticketing job, especially with an agency or airline that uses Amadeus.', 'আপনি রিজার্ভেশন বা টিকেটিংয়ে কাজ করতে চান, বিশেষ করে Amadeus ব্যবহার করে এমন এজেন্সি বা এয়ারলাইনে।'),
        'not_for' => t4('Your workplace uses Sabre or Galileo. Take that course first.', 'আপনার কর্মস্থলে Sabre বা Galileo চলে। তাহলে আগে সেই কোর্সটি করুন।'),
        'command' => 'AN15JANDACDXB',
        'modules' => [
            [t4('Getting started', 'শুরুর কথা'), [t4('What Amadeus does in an agency', 'এজেন্সিতে Amadeus-এর কাজ'), t4('Encode and decode cities and airlines', 'শহর ও এয়ারলাইন কোড বের করা'), t4('The work area and help pages', 'কাজের স্ক্রিন ও হেল্প পেজ'), t4('Dates, times and flight days', 'তারিখ, সময় ও ফ্লাইটের দিন')], t4('Decode a printed itinerary', 'একটি প্রিন্ট করা ভ্রমণসূচির কোড পড়ুন')],
            [t4('Availability and schedules', 'সিট ও সময়সূচি'), [t4('Availability displays', 'সিট খালি আছে কি না দেখা'), t4('Direct, connecting and return trips', 'ডিরেক্ট, কানেক্টিং ও ফিরতি যাত্রা'), t4('Selling and waitlisting seats', 'সিট সেল ও ওয়েটলিস্ট'), t4('Minimum connection time', 'ন্যূনতম কানেকশন সময়')], null],
            [t4('Building a PNR', 'PNR তৈরি'), [t4('Names, titles and passenger types', 'নাম, টাইটেল ও যাত্রীর ধরন'), t4('Contacts and ticketing time limit', 'যোগাযোগ ও টিকেটিং টাইম লিমিট'), t4('Remarks and special requests', 'রিমার্ক ও বিশেষ অনুরোধ'), t4('End, retrieve and split a PNR', 'PNR সেভ, খোলা ও ভাগ করা')], t4('Build a PNR for two adults and one infant', 'দুইজন বড় ও এক ইনফ্যান্টের PNR তৈরি করুন')],
            [t4('Fares', 'ভাড়া'), [t4('Fare displays and fare basis', 'ভাড়ার তালিকা ও ফেয়ার বেসিস'), t4('Informative pricing', 'বুকিং ছাড়া ভাড়া দেখা'), t4('Pricing and storing a fare', 'ভাড়া হিসাব ও সংরক্ষণ'), t4('Reading fare notes', 'ভাড়ার নিয়ম পড়া')], t4('Find the lowest valid fare for a trip', 'একটি যাত্রার সবচেয়ে কম বৈধ ভাড়া বের করুন')],
            [t4('Ticketing', 'টিকেটিং'), [t4('Checks before ticketing', 'টিকিটের আগের যাচাই'), t4('Issuing an e-ticket', 'ই-টিকিট ইস্যু'), t4('Void and reprint', 'ভয়েড ও রিপ্রিন্ট'), t4('Queues and schedule changes', 'কিউ ও সময়সূচি পরিবর্তন')], t4('Complete one booking from call to ticket', 'ফোন থেকে টিকিট পর্যন্ত একটি বুকিং শেষ করুন')],
        ],
    ],
    'galileo-master-class' => [
        'headline' => t4('Learn Galileo with practice after every lesson', 'প্রতিটি লেসনের পর অনুশীলনসহ Galileo শিখুন', 'تعلّم Galileo مع تمرين بعد كل درس', '学习 Galileo，每课都有练习'),
        'jobs' => ['reservation', 'ticketing'],
        'outcome' => [t4('Search, sell and change flights', 'ফ্লাইট খোঁজা, সেল ও পরিবর্তন করতে পারবেন'), t4('Build a booking file with all required fields', 'প্রয়োজনীয় সব তথ্যসহ বুকিং ফাইল তৈরি করতে পারবেন'), t4('Quote and store fares', 'ভাড়া জানাতে ও সংরক্ষণ করতে পারবেন'), t4('Issue, void and cancel tickets', 'টিকিট ইস্যু, ভয়েড ও বাতিল করতে পারবেন')],
        'audience' => t4('You want to work in an agency that uses Galileo, or you are moving from another GDS.', 'আপনি Galileo ব্যবহার করে এমন এজেন্সিতে কাজ করতে চান, অথবা অন্য GDS থেকে আসছেন।'),
        'not_for' => t4('You need all three systems. GDS Mastery Pro covers them together.', 'আপনার তিনটি সিস্টেমই দরকার। GDS মাস্টারি প্রো-তে একসাথে পাবেন।'),
        'command' => 'A15JANDACDXB',
        'modules' => [
            [t4('First steps', 'প্রথম ধাপ'), [t4('How Galileo is organised', 'Galileo যেভাবে সাজানো'), t4('Codes and time zones', 'কোড ও টাইম জোন'), t4('Sign on and work areas', 'সাইন অন ও কাজের জায়গা'), t4('Using help and shortcuts', 'হেল্প ও শর্টকাট')], t4('Decode 20 codes', '২০টি কোডের অর্থ বের করুন')],
            [t4('Flights and seats', 'ফ্লাইট ও সিট'), [t4('Availability', 'সিট খালি আছে কি না'), t4('Timetables', 'সময়সূচি'), t4('Selling segments', 'সেগমেন্ট সেল'), t4('Seat maps', 'সিট ম্যাপ')], null],
            [t4('The booking file', 'বুকিং ফাইল'), [t4('Name and phone fields', 'নাম ও ফোনের ঘর'), t4('Ticketing and received-from fields', 'টিকেটিং ও received from'), t4('Changing a booking', 'বুকিং পরিবর্তন'), t4('Cancelling and history', 'বাতিল ও আগের রেকর্ড')], t4('Create and change a family booking', 'একটি পরিবারের বুকিং তৈরি ও পরিবর্তন করুন')],
            [t4('Fares', 'ভাড়া'), [t4('Fare display', 'ভাড়ার তালিকা'), t4('Fare quote', 'ফেয়ার কোট'), t4('Lowest fare search', 'সবচেয়ে কম ভাড়া খোঁজা'), t4('Fare rules', 'ভাড়ার নিয়ম')], t4('Quote one trip to three customers', 'একই যাত্রার ভাড়া তিন গ্রাহককে জানান')],
            [t4('Tickets', 'টিকিট'), [t4('Issue a ticket', 'টিকিট ইস্যু'), t4('Void and cancel', 'ভয়েড ও বাতিল'), t4('Queues', 'কিউ'), t4('A full customer case', 'গ্রাহকের সম্পূর্ণ কেস')], t4('Handle a full customer case', 'একজন গ্রাহকের সম্পূর্ণ কেস সামলান')],
        ],
    ],
    'gds-mastery-pro' => [
        'headline' => t4('Three systems, and the difficult work: reissue, refund and groups', 'তিনটি সিস্টেম, সাথে কঠিন কাজ: রিইস্যু, রিফান্ড ও গ্রুপ', 'ثلاثة أنظمة والمهام الصعبة: إعادة الإصدار والاسترداد والمجموعات', '三套系统，加上最难的部分：改签、退票和团队'),
        'jobs' => ['gds', 'ticketing', 'consultant'],
        'outcome' => [t4('Do the same task in Sabre, Amadeus and Galileo', 'একই কাজ Sabre, Amadeus ও Galileo-তে করতে পারবেন'), t4('Reissue a ticket and explain the price difference', 'টিকিট রিইস্যু করে দামের পার্থক্য বোঝাতে পারবেন'), t4('Calculate a refund with penalty and tax', 'জরিমানা ও ট্যাক্সসহ রিফান্ড হিসাব করতে পারবেন'), t4('Handle group bookings and name lists', 'গ্রুপ বুকিং ও নামের তালিকা সামলাতে পারবেন')],
        'audience' => t4('You already sell tickets in one GDS and want a senior role or work in more than one system.', 'আপনি একটি GDS-এ টিকিট বিক্রি করেন এবং সিনিয়র পদ বা একাধিক সিস্টেমে কাজ চান।'),
        'not_for' => t4('You have never used a GDS. Start with the Sabre, Amadeus or Galileo Master Class.', 'আপনি কখনও GDS ব্যবহার করেননি। আগে Sabre, Amadeus বা Galileo মাস্টার ক্লাস করুন।'),
        'command' => '115JANDACDXB',
        'modules' => [
            [t4('One task, three systems', 'এক কাজ, তিন সিস্টেম'), [t4('Comparing the three command styles', 'তিন ধরনের কমান্ডের তুলনা'), t4('Availability side by side', 'পাশাপাশি সিট খোঁজা'), t4('Bookings side by side', 'পাশাপাশি বুকিং'), t4('Your own command sheet', 'নিজের কমান্ড শিট তৈরি')], t4('Make one booking in all three systems', 'তিন সিস্টেমেই একটি বুকিং তৈরি করুন')],
            [t4('Advanced fares', 'ভাড়ার উচ্চতর কাজ'), [t4('Fare construction', 'ভাড়া গঠন'), t4('Private and corporate fares', 'প্রাইভেট ও কর্পোরেট ভাড়া'), t4('Stopovers and open jaw', 'স্টপওভার ও ওপেন জ'), t4('Baggage on mixed airlines', 'একাধিক এয়ারলাইনে ব্যাগেজ')], t4('Price a trip with a stopover', 'স্টপওভারসহ একটি যাত্রার ভাড়া হিসাব করুন')],
            [t4('Reissue and refund', 'রিইস্যু ও রিফান্ড'), [t4('Voluntary changes', 'গ্রাহকের ইচ্ছায় পরিবর্তন'), t4('Airline schedule changes', 'এয়ারলাইনের সময়সূচি পরিবর্তন'), t4('Refund calculation', 'রিফান্ড হিসাব'), t4('Talking to the customer about penalties', 'জরিমানা নিয়ে গ্রাহকের সাথে কথা')], t4('Reissue one ticket and refund another', 'একটি টিকিট রিইস্যু ও আরেকটি রিফান্ড করুন')],
            [t4('Groups and daily control', 'গ্রুপ ও দৈনিক নিয়ন্ত্রণ'), [t4('Group booking requests', 'গ্রুপ বুকিংয়ের অনুরোধ'), t4('Name lists and deadlines', 'নামের তালিকা ও শেষ সময়'), t4('Queue management', 'কিউ সামলানো'), t4('Debit memos and how to avoid them', 'ডেবিট মেমো ও তা এড়ানোর উপায়')], t4('Plan a group of 20', '২০ জনের একটি গ্রুপের পরিকল্পনা করুন')],
        ],
    ],
    'air-ticketing-specialization' => [
        'headline' => t4('Everything a ticketing desk does in a day', 'টিকেটিং ডেস্কে সারা দিনে যা যা হয়', 'كل ما يفعله مكتب التذاكر في يوم واحد', '票务柜台一天的全部工作'),
        'jobs' => ['ticketing', 'consultant'],
        'outcome' => [t4('Read any itinerary and explain it to a customer', 'যেকোনো ভ্রমণসূচি পড়ে গ্রাহককে বোঝাতে পারবেন'), t4('Compare fares, rules and baggage before you sell', 'বিক্রির আগে ভাড়া, নিয়ম ও ব্যাগেজ তুলনা করতে পারবেন'), t4('Avoid the mistakes that cost an agency money', 'যেসব ভুলে এজেন্সির টাকা যায়, সেগুলো এড়াতে পারবেন'), t4('Handle date changes, cancellations and complaints', 'তারিখ পরিবর্তন, বাতিল ও অভিযোগ সামলাতে পারবেন')],
        'audience' => t4('You are new to travel and want the wider picture before, or together with, a GDS course.', 'আপনি এই পেশায় নতুন এবং GDS কোর্সের আগে বা সাথে পুরো কাজটি বুঝতে চান।'),
        'not_for' => t4('You only need GDS commands. Choose a GDS Master Class.', 'আপনার শুধু GDS কমান্ড দরকার। একটি GDS মাস্টার ক্লাস বেছে নিন।'),
        'command' => null,
        'modules' => [
            [t4('How the industry works', 'এই শিল্প যেভাবে চলে'), [t4('Airlines, agencies and IATA', 'এয়ারলাইন, এজেন্সি ও IATA'), t4('World areas and airport codes', 'বিশ্বের অঞ্চল ও এয়ারপোর্ট কোড'), t4('Types of trips and tickets', 'যাত্রা ও টিকিটের ধরন')], t4('Read three real-style itineraries', 'বাস্তবের মতো তিনটি ভ্রমণসূচি পড়ুন')],
            [t4('Fares and rules', 'ভাড়া ও নিয়ম'), [t4('What makes up a fare', 'ভাড়ায় কী কী থাকে'), t4('Classes, seasons and restrictions', 'ক্লাস, মৌসুম ও শর্ত'), t4('Taxes and service charge', 'ট্যাক্স ও সার্ভিস চার্জ')], t4('Explain two fares to a customer', 'গ্রাহককে দুটি ভাড়া বুঝিয়ে বলুন')],
            [t4('Passengers and documents', 'যাত্রী ও কাগজপত্র'), [t4('Passport names and common errors', 'পাসপোর্টের নাম ও সাধারণ ভুল'), t4('Transit and visa checks', 'ট্রানজিট ও ভিসা যাচাই'), t4('Baggage and special assistance', 'ব্যাগেজ ও বিশেষ সহায়তা')], null],
            [t4('Selling and serving', 'বিক্রি ও সেবা'), [t4('Questions to ask first', 'শুরুতে যেসব প্রশ্ন করবেন'), t4('Changes, cancellations and refunds', 'পরিবর্তন, বাতিল ও রিফান্ড'), t4('Handling an upset customer', 'রাগান্বিত গ্রাহককে সামলানো')], t4('Role play: a customer who missed a flight', 'রোল প্লে: ফ্লাইট মিস করা একজন গ্রাহক')],
        ],
    ],
    'visa-processing' => [
        'headline' => t4('Prepare a visa file that is complete the first time', 'প্রথমবারেই সম্পূর্ণ ভিসা ফাইল তৈরি করুন', 'جهّز ملف تأشيرة مكتملاً من المرة الأولى', '一次就把签证材料准备齐全'),
        'jobs' => ['visa', 'consultant'],
        'outcome' => [t4('Tell a client which visa type fits the trip', 'কোন যাত্রায় কোন ভিসা লাগে, বলতে পারবেন'), t4('Build a document checklist for each case', 'প্রতিটি কেসের কাগজপত্রের তালিকা বানাতে পারবেন'), t4('Fill in forms and book appointments correctly', 'সঠিকভাবে ফর্ম পূরণ ও অ্যাপয়েন্টমেন্ট নিতে পারবেন'), t4('Explain risks honestly, without promising a visa', 'ভিসার নিশ্চয়তা না দিয়ে সৎভাবে ঝুঁকি বোঝাতে পারবেন')],
        'audience' => t4('You want to work on a visa desk, or your agency wants to add visa service.', 'আপনি ভিসা ডেস্কে কাজ করতে চান, অথবা আপনার এজেন্সিতে ভিসা সেবা যোগ করতে চান।'),
        'not_for' => t4('You are looking for help with your own visa. This is a training course, not a visa service.', 'আপনি নিজের ভিসার জন্য সাহায্য খুঁজছেন। এটি প্রশিক্ষণ, ভিসা সেবা নয়।'),
        'command' => null,
        'modules' => [
            [t4('Visa basics', 'ভিসার মূল কথা'), [t4('Visa types in simple words', 'সহজ ভাষায় ভিসার ধরন'), t4('Embassy, visa centre and agency roles', 'দূতাবাস, ভিসা সেন্টার ও এজেন্সির কাজ'), t4('Where to find official rules', 'সরকারি নিয়ম কোথায় পাবেন')], t4('Find the official rules for one country', 'একটি দেশের সরকারি নিয়ম খুঁজে বের করুন')],
            [t4('Documents', 'কাগজপত্র'), [t4('Passport, photo and forms', 'পাসপোর্ট, ছবি ও ফর্ম'), t4('Bank and income papers', 'ব্যাংক ও আয়ের কাগজ'), t4('Cover letters and itineraries', 'কভার লেটার ও ভ্রমণসূচি')], t4('Check a sample file and list what is missing', 'একটি নমুনা ফাইল দেখে কী নেই তা লিখুন')],
            [t4('Tourist, work and student files', 'ট্যুরিস্ট, ওয়ার্ক ও স্টুডেন্ট ফাইল'), [t4('A tourist visa file', 'ট্যুরিস্ট ভিসার ফাইল'), t4('A work visa file', 'ওয়ার্ক ভিসার ফাইল'), t4('A student visa file', 'স্টুডেন্ট ভিসার ফাইল')], t4('Prepare one complete file', 'একটি সম্পূর্ণ ফাইল তৈরি করুন')],
            [t4('Working with clients', 'গ্রাহকের সাথে কাজ'), [t4('First meeting questions', 'প্রথম সাক্ষাতের প্রশ্ন'), t4('After a refusal', 'ভিসা না হলে কী করবেন'), t4('Records, privacy and fraud', 'রেকর্ড, গোপনীয়তা ও জালিয়াতি')], null],
        ],
    ],
    'travel-accounting' => [
        'headline' => t4('Know every day what your agency earned and what it owes', 'এজেন্সির আয় ও দেনা প্রতিদিন জানুন', 'اعرف كل يوم ما ربحته وكالتك وما عليها', '每天清楚旅行社赚了多少、欠了多少'),
        'jobs' => ['accounts'],
        'outcome' => [t4('Record ticket, visa and package sales', 'টিকিট, ভিসা ও প্যাকেজ বিক্রির হিসাব রাখতে পারবেন'), t4('Track what suppliers and customers owe', 'সাপ্লায়ার ও গ্রাহকের বাকি হিসাব রাখতে পারবেন'), t4('Record commission, refunds and penalties', 'কমিশন, রিফান্ড ও জরিমানার হিসাব রাখতে পারবেন'), t4('Prepare a monthly report the owner can read', 'মালিক বুঝবেন এমন মাসিক রিপোর্ট বানাতে পারবেন')],
        'audience' => t4('You keep the accounts of an agency, or you own one and want to understand the numbers.', 'আপনি এজেন্সির হিসাব রাখেন, অথবা মালিক হিসেবে হিসাব বুঝতে চান।'),
        'not_for' => t4('You need tax or audit advice. Please speak to a qualified accountant.', 'আপনার কর বা অডিট পরামর্শ দরকার। একজন যোগ্য হিসাববিদের সাথে কথা বলুন।'),
        'command' => null,
        'modules' => [
            [t4('How money moves in an agency', 'এজেন্সিতে টাকা যেভাবে চলে'), [t4('Customer, agency and supplier', 'গ্রাহক, এজেন্সি ও সাপ্লায়ার'), t4('Net fare, markup and commission', 'নেট ভাড়া, মার্কআপ ও কমিশন'), t4('Setting up your sheet', 'হিসাবের শিট তৈরি')], t4('Record ten sample sales', 'দশটি নমুনা বিক্রির হিসাব লিখুন')],
            [t4('Daily records', 'দৈনিক হিসাব'), [t4('Sales and receipts', 'বিক্রি ও রসিদ'), t4('Supplier payments', 'সাপ্লায়ার পেমেন্ট'), t4('Cash, bank and mobile payments', 'নগদ, ব্যাংক ও মোবাইল পেমেন্ট')], null],
            [t4('Difficult entries', 'কঠিন হিসাব'), [t4('Refunds and voids', 'রিফান্ড ও ভয়েড'), t4('Reissue and penalties', 'রিইস্যু ও জরিমানা'), t4('Agent and staff commission', 'এজেন্ট ও কর্মীর কমিশন')], t4('Correct a sheet with five mistakes', 'পাঁচটি ভুল আছে এমন শিট ঠিক করুন')],
            [t4('Reports', 'রিপোর্ট'), [t4('Money owed to you', 'আপনার পাওনা'), t4('Profit by service', 'সেবা অনুযায়ী লাভ'), t4('The monthly report', 'মাসিক রিপোর্ট')], t4('Prepare one monthly report', 'একটি মাসিক রিপোর্ট তৈরি করুন')],
        ],
    ],
    'website-management' => [
        'headline' => t4('Keep an agency website correct, fast and safe', 'এজেন্সির ওয়েবসাইট সঠিক, দ্রুত ও নিরাপদ রাখুন', 'حافظ على موقع الوكالة صحيحًا وسريعًا وآمنًا', '让旅行社网站准确、快速、安全'),
        'jobs' => ['web'],
        'outcome' => [t4('Add and update tour packages', 'ট্যুর প্যাকেজ যোগ ও আপডেট করতে পারবেন'), t4('Prepare photos that load quickly', 'দ্রুত লোড হয় এমন ছবি তৈরি করতে পারবেন'), t4('Answer and record enquiries', 'গ্রাহকের প্রশ্নের উত্তর ও রেকর্ড রাখতে পারবেন'), t4('Take backups and spot problems early', 'ব্যাকআপ নিতে ও আগেই সমস্যা ধরতে পারবেন')],
        'audience' => t4('You look after a travel agency website, or you want that job. No coding needed.', 'আপনি এজেন্সির ওয়েবসাইট দেখাশোনা করেন বা সেই কাজ চান। কোডিং জানতে হবে না।'),
        'not_for' => t4('You want to build websites from code. This course is about managing one.', 'আপনি কোড লিখে ওয়েবসাইট বানাতে চান। এই কোর্স ওয়েবসাইট চালানো নিয়ে।'),
        'command' => null,
        'modules' => [
            [t4('Know your website', 'ওয়েবসাইট চেনা'), [t4('Domain, hosting and pages', 'ডোমেইন, হোস্টিং ও পেজ'), t4('What visitors look for', 'ভিজিটর কী খোঁজেন'), t4('Admin panel and user roles', 'অ্যাডমিন প্যানেল ও ইউজারের ভূমিকা')], t4('Review one agency website', 'একটি এজেন্সির ওয়েবসাইট পর্যালোচনা করুন')],
            [t4('Packages and offers', 'প্যাকেজ ও অফার'), [t4('Writing a clear package page', 'পরিষ্কার প্যাকেজ পেজ লেখা'), t4('Prices, dates and conditions', 'দাম, তারিখ ও শর্ত'), t4('Photos: size and rights', 'ছবি: মাপ ও ব্যবহারের অধিকার')], t4('Publish a sample package', 'একটি নমুনা প্যাকেজ প্রকাশ করুন')],
            [t4('Enquiries and search', 'গ্রাহকের বার্তা ও সার্চ'), [t4('Forms, WhatsApp and reply times', 'ফর্ম, WhatsApp ও উত্তরের সময়'), t4('Being found on Google', 'Google-এ খুঁজে পাওয়া'), t4('Reading simple statistics', 'সহজ পরিসংখ্যান পড়া')], null],
            [t4('Safety', 'নিরাপত্তা'), [t4('Passwords and access', 'পাসওয়ার্ড ও প্রবেশাধিকার'), t4('Backups', 'ব্যাকআপ'), t4('When to call a developer', 'কখন ডেভেলপার ডাকবেন')], t4('Make a monthly care checklist', 'মাসিক দেখাশোনার চেকলিস্ট বানান')],
        ],
    ],
    'graphic-design-canva-ai' => [
        'headline' => t4('Offers and posters people can read in three seconds', 'তিন সেকেন্ডে পড়া যায় এমন অফার ও পোস্টার', 'عروض وملصقات تُقرأ في ثلاث ثوانٍ', '三秒就能看懂的优惠图和海报'),
        'jobs' => ['marketing'],
        'outcome' => [t4('Design a fare offer with the right order of information', 'সঠিক ক্রমে তথ্য সাজিয়ে ভাড়ার অফার ডিজাইন করতে পারবেন'), t4('Keep one style across all posts', 'সব পোস্টে একই ধাঁচ রাখতে পারবেন'), t4('Use AI images honestly and safely', 'সৎ ও নিরাপদভাবে AI ছবি ব্যবহার করতে পারবেন'), t4('Export the right size for print and social media', 'প্রিন্ট ও সোশ্যাল মিডিয়ার সঠিক মাপে ফাইল দিতে পারবেন')],
        'audience' => t4('You make posts for an agency, or you want to start. No design experience needed.', 'আপনি এজেন্সির জন্য পোস্ট বানান বা শুরু করতে চান। ডিজাইনের অভিজ্ঞতা লাগবে না।'),
        'not_for' => t4('You want to learn professional tools such as Illustrator.', 'আপনি Illustrator-এর মতো পেশাদার টুল শিখতে চান।'),
        'command' => null,
        'modules' => [
            [t4('Design basics', 'ডিজাইনের মূল কথা'), [t4('What to read first, second, third', 'কোনটি আগে, কোনটি পরে পড়বে'), t4('Color and contrast', 'রং ও কনট্রাস্ট'), t4('Bangla and English fonts together', 'বাংলা ও ইংরেজি ফন্ট একসাথে')], t4('Fix a poster that is hard to read', 'পড়তে কষ্ট হয় এমন একটি পোস্টার ঠিক করুন')],
            [t4('Working in Canva', 'Canva-তে কাজ'), [t4('Pages, grids and brand kit', 'পেজ, গ্রিড ও ব্র্যান্ড কিট'), t4('Fare offers and tour posters', 'ভাড়ার অফার ও ট্যুর পোস্টার'), t4('Reusable templates', 'বারবার ব্যবহারের টেমপ্লেট')], t4('Make three posts in one style', 'একই ধাঁচে তিনটি পোস্ট বানান')],
            [t4('AI images', 'AI ছবি'), [t4('Asking for the image you need', 'যে ছবি দরকার তা চাওয়া'), t4('Checking for mistakes', 'ভুল যাচাই'), t4('Rights and honesty', 'অধিকার ও সততা')], null],
            [t4('Delivery', 'কাজ জমা'), [t4('Sizes for each channel', 'কোন মাধ্যমে কোন মাপ'), t4('Print files', 'প্রিন্টের ফাইল'), t4('Taking feedback', 'মতামত নেওয়া')], t4('Deliver a full Eid offer set', 'ঈদের অফারের পুরো সেট জমা দিন')],
        ],
    ],
    'ai-literacy' => [
        'headline' => t4('Use AI for daily agency work, and know when to check it', 'এজেন্সির প্রতিদিনের কাজে AI ব্যবহার করুন, কখন যাচাই করবেন তাও জানুন', 'استخدم الذكاء الاصطناعي في عمل الوكالة واعرف متى تراجعه', '把 AI 用在日常工作中，并知道何时要核实'),
        'jobs' => ['consultant', 'marketing'],
        'outcome' => [t4('Write clear requests to an AI tool', 'AI টুলকে পরিষ্কার নির্দেশ দিতে পারবেন'), t4('Draft emails and itineraries faster', 'দ্রুত ইমেইল ও ভ্রমণসূচির খসড়া বানাতে পারবেন'), t4('Check facts before they reach a customer', 'গ্রাহকের কাছে যাওয়ার আগে তথ্য যাচাই করতে পারবেন'), t4('Keep passport and payment data out of AI tools', 'পাসপোর্ট ও পেমেন্টের তথ্য AI টুলের বাইরে রাখতে পারবেন')],
        'audience' => t4('You work in an agency and want to save time on writing and research.', 'আপনি এজেন্সিতে কাজ করেন এবং লেখা ও তথ্য খোঁজায় সময় বাঁচাতে চান।'),
        'not_for' => t4('You want to program AI systems. This is a course for users.', 'আপনি AI প্রোগ্রাম বানাতে চান। এটি ব্যবহারকারীদের কোর্স।'),
        'command' => null,
        'modules' => [
            [t4('What AI can and cannot do', 'AI কী পারে, কী পারে না'), [t4('How a chat assistant answers', 'চ্যাট অ্যাসিস্ট্যান্ট যেভাবে উত্তর দেয়'), t4('Why it is sometimes wrong', 'কেন মাঝে মাঝে ভুল বলে'), t4('Choosing a tool', 'টুল বাছাই')], null],
            [t4('Asking well', 'ভালোভাবে চাওয়া'), [t4('Goal, details, format', 'উদ্দেশ্য, বিস্তারিত, ধরন'), t4('Emails and replies', 'ইমেইল ও উত্তর'), t4('Itineraries and package text', 'ভ্রমণসূচি ও প্যাকেজের লেখা')], t4('Write a three-day itinerary with AI and correct it', 'AI দিয়ে তিন দিনের ভ্রমণসূচি লিখে সংশোধন করুন')],
            [t4('Checking', 'যাচাই'), [t4('Visa and fare facts', 'ভিসা ও ভাড়ার তথ্য'), t4('Sources you can trust', 'বিশ্বাসযোগ্য উৎস'), t4('A two-minute check', 'দুই মিনিটের যাচাই')], t4('Find five errors in an AI answer', 'AI-এর উত্তরে পাঁচটি ভুল খুঁজুন')],
            [t4('Safe use', 'নিরাপদ ব্যবহার'), [t4('Customer data', 'গ্রাহকের তথ্য'), t4('Telling customers about AI', 'গ্রাহককে AI-এর কথা জানানো'), t4('An AI rule sheet for your agency', 'এজেন্সির জন্য AI নিয়মের তালিকা')], null],
        ],
    ],
    'digital-marketing-ai' => [
        'headline' => t4('Bring customers to an agency and prove which ad did it', 'এজেন্সিতে গ্রাহক আনুন এবং কোন বিজ্ঞাপনে এল, তা প্রমাণ করুন', 'اجلب العملاء للوكالة وأثبت أي إعلان جلبهم', '为旅行社带来客户，并证明是哪条广告的功劳'),
        'jobs' => ['marketing'],
        'outcome' => [t4('Plan a campaign for one service and one audience', 'এক সেবা ও এক ধরনের গ্রাহকের জন্য ক্যাম্পেইন সাজাতে পারবেন'), t4('Set up and run Facebook and Google ads', 'Facebook ও Google বিজ্ঞাপন চালাতে পারবেন'), t4('Use AI for ideas, copy and testing', 'আইডিয়া, লেখা ও পরীক্ষায় AI ব্যবহার করতে পারবেন'), t4('Report cost per enquiry, not only likes', 'শুধু লাইক নয়, প্রতি গ্রাহকের খরচ জানাতে পারবেন')],
        'audience' => t4('You run marketing for an agency, or you want to offer it as a service.', 'আপনি এজেন্সির মার্কেটিং করেন, অথবা সার্ভিস হিসেবে দিতে চান।'),
        'not_for' => t4('You only want to make graphics. Take Graphic Design with Canva & AI.', 'আপনি শুধু গ্রাফিক বানাতে চান। Canva ও AI দিয়ে গ্রাফিক ডিজাইন কোর্সটি করুন।'),
        'command' => null,
        'modules' => [
            [t4('Plan', 'পরিকল্পনা'), [t4('Who buys travel and why', 'কারা ভ্রমণ কেনেন, কেন কেনেন'), t4('One offer, one message', 'এক অফার, এক বার্তা'), t4('Budget and expectations', 'বাজেট ও প্রত্যাশা')], t4('Write a one-page campaign plan', 'এক পৃষ্ঠার ক্যাম্পেইন পরিকল্পনা লিখুন')],
            [t4('Facebook and Instagram', 'Facebook ও Instagram'), [t4('Page setup and content plan', 'পেজ ও কনটেন্ট পরিকল্পনা'), t4('Your first ad', 'আপনার প্রথম বিজ্ঞাপন'), t4('Messages into customers', 'মেসেজ থেকে গ্রাহক')], t4('Build one ad set', 'একটি অ্যাড সেট তৈরি করুন')],
            [t4('Google', 'Google'), [t4('Business profile and maps', 'বিজনেস প্রোফাইল ও ম্যাপ'), t4('Search ads', 'সার্চ বিজ্ঞাপন'), t4('Keywords for travel', 'ট্রাভেলের কিওয়ার্ড')], null],
            [t4('AI and measuring', 'AI ও মাপ'), [t4('Ad copy with AI', 'AI দিয়ে বিজ্ঞাপনের লেখা'), t4('Testing two versions', 'দুই সংস্করণ পরীক্ষা'), t4('A report the owner understands', 'মালিক বোঝেন এমন রিপোর্ট')], t4('Report on a sample campaign', 'একটি নমুনা ক্যাম্পেইনের রিপোর্ট দিন')],
        ],
    ],
    'office-workspace' => [
        'headline' => t4('The office tools every agency job expects', 'এজেন্সির প্রতিটি চাকরিতে যে অফিস টুল লাগে', 'أدوات المكتب المطلوبة في كل وظيفة بالوكالة', '每个旅行社岗位都需要的办公软件'),
        'jobs' => ['consultant', 'accounts'],
        'outcome' => [t4('Write quotations and letters that look professional', 'পেশাদার কোটেশন ও চিঠি লিখতে পারবেন'), t4('Keep passenger and payment lists in Excel', 'Excel-এ যাত্রী ও পেমেন্টের তালিকা রাখতে পারবেন'), t4('Share files with a team without losing versions', 'সংস্করণ না হারিয়ে টিমের সাথে ফাইল শেয়ার করতে পারবেন'), t4('Prepare a daily report in minutes', 'কয়েক মিনিটে দৈনিক রিপোর্ট বানাতে পারবেন')],
        'audience' => t4('You are preparing for any office job in travel, or you want to work faster.', 'আপনি ট্রাভেলের যেকোনো অফিস চাকরির প্রস্তুতি নিচ্ছেন, অথবা দ্রুত কাজ করতে চান।'),
        'not_for' => t4('You already build pivot tables and shared workflows.', 'আপনি আগে থেকেই পিভট টেবিল ও শেয়ার করা কাজের ধারা বানাতে পারেন।'),
        'command' => null,
        'modules' => [
            [t4('Word and Docs', 'Word ও Docs'), [t4('Styles, pages and headers', 'স্টাইল, পেজ ও হেডার'), t4('Quotations and invoices', 'কোটেশন ও ইনভয়েস'), t4('Bangla typing', 'বাংলা টাইপিং')], t4('Make a quotation template', 'একটি কোটেশন টেমপ্লেট বানান')],
            [t4('Excel and Sheets', 'Excel ও Sheets'), [t4('Clean tables', 'পরিষ্কার টেবিল'), t4('Formulas you use every day', 'প্রতিদিনের ফর্মুলা'), t4('Sort, filter and find', 'সাজানো, ফিল্টার ও খোঁজা')], t4('Build a passenger list', 'একটি যাত্রী তালিকা বানান')],
            [t4('Email and calendar', 'ইমেইল ও ক্যালেন্ডার'), [t4('Clear business emails', 'পরিষ্কার ব্যবসায়িক ইমেইল'), t4('Labels and templates', 'লেবেল ও টেমপ্লেট'), t4('Deadlines in a calendar', 'ক্যালেন্ডারে শেষ সময়')], null],
            [t4('Working together', 'একসাথে কাজ'), [t4('Drive folders and access', 'Drive ফোল্ডার ও প্রবেশাধিকার'), t4('Comments and versions', 'মন্তব্য ও সংস্করণ'), t4('A daily report from a form', 'ফর্ম থেকে দৈনিক রিপোর্ট')], t4('Set up a small shared office', 'ছোট একটি শেয়ার করা অফিস সাজান')],
        ],
    ],
];
