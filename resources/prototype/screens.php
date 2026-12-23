<?php

/*
| Every screen and state for /prototype. PROTOTYPE ONLY.
| Row: name => [route, route parameters, role, [state name => extra query or [parameters, query]]]
*/

$sabre = ['course' => 'sabre-master-class'];
$work = ['assignment' => 'sabre-master-class-4'];

return [
    'Public pages' => [
        'Home' => ['home', [], 'guest', ['Image notice' => ['notices' => 'image', 'campaign' => 'on'], 'Text notice popup' => ['notices' => 'popup'], 'Notice bar only' => ['notices' => 'bar'], 'First visit from Bangladesh' => ['country' => 'BD'], 'First visit from Saudi Arabia' => ['country' => 'SA'], 'First visit from the UK' => ['country' => 'GB'], 'No notices' => ['notices' => 'off'], 'No campaign' => ['campaign' => 'off']]],
        'All courses' => ['courses.index', [], 'guest', ['Loading' => ['state' => 'loading'], 'Search with no result' => ['q' => 'zzz']]],
        'Course details' => ['courses.show', $sabre, 'guest', ['Recorded course' => [['course' => 'visa-processing'], []], 'Already enrolled' => ['as' => 'student'], 'Completed' => ['as' => 'completed'], 'Seen by admin' => ['as' => 'admin']]],
        'Career track' => ['tracks.show', ['course' => 'air-ticketing-visa-specialization'], 'guest', []],
        'Master Classes' => ['master-classes.index', [], 'guest', ['Details' => ['route' => 'master-classes.show', 'class' => 'reissue-refund-day']]],
        'Webinars & Seminars' => ['events.index', [], 'guest', ['Past, with recordings' => ['show' => 'past'], 'Nothing planned' => ['state' => 'empty'], 'Free webinar' => ['route' => 'events.show', 'event' => 'first-job-in-ticketing'], 'Seminar in person' => ['route' => 'events.show', 'event' => 'agency-numbers'], 'Recording' => ['route' => 'events.show', 'event' => 'visa-mistakes']]],
        'Simulators' => ['simulators', [], 'guest', ['Amadeus' => ['system' => 'amadeus'], 'Galileo' => ['system' => 'galileo']]],
        'Ebooks' => ['ebooks.index', [], 'guest', ['Details and preview' => ['route' => 'ebooks.show', 'ebook' => 'gds-command-handbook']]],
        'Resources' => ['resources.index', [], 'guest', []],
        'All-Access campaign' => ['all-access', [], 'guest', ['Running' => ['campaign' => 'on'], 'Off' => ['campaign' => 'off']]],
        'Services' => ['services.index', [], 'guest', ['Details and quote form' => ['route' => 'services.show', 'service' => 'web-development'], 'Quote form fails first' => ['route' => 'services.show', 'service' => 'web-development', 'form' => 'error']]],
        'Study Abroad' => ['study-abroad', [], 'guest', ['Form fails first' => ['form' => 'error']]],
        'Career Consultation' => ['consultation', [], 'guest', ['Form fails first' => ['form' => 'error']]],
        'Verify Certificate' => ['verify', [], 'guest', ['Valid' => ['code' => 'TKA-7K2M-94QX'], 'Not found' => ['code' => 'TKA-0000-0000'], 'Cancelled' => ['code' => 'TKA-9RVK-22DN'], 'Wrong format' => ['code' => 'ABC']]],
        'Affiliate Program' => ['affiliate', [], 'guest', []],
        'Team' => ['team.index', [], 'guest', ['Profile' => ['route' => 'team.show', 'person' => 'instructor-1']]],
        'Success Stories' => ['stories.index', [], 'guest', ['Story' => ['route' => 'stories.show', 'story' => 'first-desk-job']]],
        'Blog' => ['blog.index', [], 'guest', ['Category' => ['route' => 'blog.category', 'category' => 'gds'], 'Article' => ['route' => 'blog.show', 'article' => 'what-is-a-pnr']]],
        'Contact' => ['contact', [], 'guest', ['Form fails first' => ['form' => 'error']]],
        'FAQ' => ['faq', [], 'guest', []],
        'Policies' => ['privacy', [], 'guest', ['Terms' => ['route' => 'terms'], 'Refund Policy' => ['route' => 'refunds']]],
        'Maintenance' => ['maintenance', [], 'guest', []],
    ],
    'Buying and signing in' => [
        'Cart' => ['cart', ['add' => 'course:sabre-master-class'], 'guest', ['Empty' => ['add' => null, 'state' => 'empty']]],
        'Checkout' => ['checkout', ['add' => 'course:sabre-master-class'], 'guest', ['Payment fails first' => ['form' => 'error']]],
        'Order result' => ['order.result', ['status' => 'success'], 'student', ['Failed' => ['status' => 'failed'], 'Pending' => ['status' => 'pending']]],
        'Log in' => ['login', [], 'guest', ['Login fails first' => ['form' => 'error']]],
        'Sign up' => ['register', [], 'guest', []],
        'Forgot password' => ['forgot', [], 'guest', []],
    ],
    'Student area' => [
        'Dashboard' => ['student.dashboard', [], 'student', ['After completing a course' => ['as' => 'completed'], 'Active affiliate' => ['as' => 'affiliate']]],
        'Notices (student)' => ['student.notices', [], 'student', ['Empty' => ['state' => 'empty']]],
        'Live classes and recordings' => ['student.live', [], 'student', ['Join a class' => ['route' => 'student.join', 'type' => 'course', 'item' => 'sabre-master-class'], 'Join a master class' => ['route' => 'student.join', 'type' => 'class', 'item' => 'reissue-refund-day'], 'Recording' => ['route' => 'student.recording', 'type' => 'event', 'item' => 'sabre-or-amadeus']]],
        'My Learning' => ['student.learning', [], 'student', ['Completed' => ['as' => 'completed']]],
        'Course player' => ['student.player', $sabre, 'student', ['Assistant connected' => ['assistant' => 'connected'], 'First lesson' => ['lesson' => 1]]],
        'AI Learning Assistant' => ['student.assistant', [], 'student', ['Connected' => ['assistant' => 'connected'], 'Key does not work' => ['assistant' => 'invalid'], 'Out of credit' => ['assistant' => 'credit'], 'Answer fails' => ['assistant' => 'error']]],
        'Assignments' => ['student.assignments', [], 'student', ['Empty' => ['state' => 'empty'], 'Not submitted' => ['route' => 'student.assignment', 'state' => 'todo', ...$work], 'Submitted' => ['route' => 'student.assignment', 'state' => 'submitted', ...$work], 'Being reviewed' => ['route' => 'student.assignment', 'state' => 'review', ...$work], 'Needs changes' => ['route' => 'student.assignment', 'state' => 'changes', ...$work], 'Approved' => ['route' => 'student.assignment', 'state' => 'approved', ...$work]]],
        'Certificate progress' => ['student.requirements', $sabre, 'student', ['Complete' => ['as' => 'completed']]],
        'Certificates' => ['student.certificates', [], 'completed', ['None yet' => ['as' => 'student'], 'View and print' => ['route' => 'student.certificate', 'code' => 'TKA-7K2M-94QX']]],
        'My Ebooks and Resources' => ['student.library', [], 'student', []],
        'Ebook reader' => ['student.reader', ['ebook' => 'gds-command-handbook'], 'student', ['A page' => ['ebook' => 'gds-command-handbook', 'page' => 3]]],
        'Licences and devices' => ['student.licences', [], 'student', []],
        'My Simulators' => ['student.simulators', [], 'student', []],
        'Orders' => ['student.orders', [], 'student', []],
        'Subscriptions' => ['student.subscriptions', [], 'student', ['Empty' => ['state' => 'empty']]],
        'Affiliate' => ['student.affiliate', [], 'affiliate', ['Locked' => ['as' => 'student'], 'Ready to join' => ['as' => 'completed']]],
        'Profile' => ['student.profile', [], 'student', []],
    ],
    'Admin area' => [
        'Overview' => ['admin.overview', [], 'admin', []],
        'Notices' => ['admin.section', ['section' => 'notices'], 'admin', ['New' => ['route' => 'admin.create'], 'Edit with live preview' => ['route' => 'admin.edit', 'id' => '2'], 'Image notice' => ['route' => 'admin.edit', 'id' => '3'], 'Empty' => ['state' => 'empty'], 'No match' => ['q' => 'zzz']]],
        'Student notices' => ['admin.section', ['section' => 'student-notices'], 'admin', ['New' => ['route' => 'admin.create'], 'Edit' => ['route' => 'admin.edit', 'id' => 'new-module']]],
        'Licences' => ['admin.section', ['section' => 'licences'], 'admin', []],
        'Copying attempts' => ['admin.section', ['section' => 'security'], 'admin', []],
        'Campaigns' => ['admin.section', ['section' => 'campaigns'], 'admin', ['Edit' => ['route' => 'admin.edit', 'id' => 'all-access'], 'New' => ['route' => 'admin.create']]],
        'Courses' => ['admin.section', ['section' => 'courses'], 'admin', ['New' => ['route' => 'admin.create'], 'Details' => ['route' => 'admin.edit', 'id' => 'sabre-master-class'], 'Curriculum builder' => ['route' => 'admin.edit', 'id' => 'sabre-master-class', 'tab' => 'curriculum'], 'Assignments' => ['route' => 'admin.edit', 'id' => 'sabre-master-class', 'tab' => 'assignments'], 'Certificate rules' => ['route' => 'admin.edit', 'id' => 'sabre-master-class', 'tab' => 'rules']]],
        'Assignment review' => ['admin.section', ['section' => 'reviews'], 'admin', ['Review one' => ['route' => 'admin.edit', 'id' => 'r1'], 'Nothing waiting' => ['state' => 'empty']]],
        'Certificates (admin)' => ['admin.section', ['section' => 'certificates'], 'admin', ['Issue' => ['route' => 'admin.create'], 'Cancelled' => ['show' => 'revoked']]],
        'Orders (admin)' => ['admin.section', ['section' => 'orders'], 'admin', ['One order' => ['route' => 'admin.edit', 'id' => 'TKA-10482'], 'Waiting for payment' => ['show' => 'pending']]],
        'Messages' => ['admin.section', ['section' => 'messages'], 'admin', ['One message' => ['route' => 'admin.edit', 'id' => 'm1']]],
        ...collect(['master-classes' => 'Master Classes', 'events' => 'Webinars & Seminars', 'ebooks' => 'Ebooks', 'resources' => 'Resources', 'coupons' => 'Coupons', 'students' => 'Students', 'blog' => 'Blog', 'stories' => 'Success Stories', 'team' => 'Team', 'services' => 'Services', 'faq' => 'FAQ'])
            ->mapWithKeys(fn ($label, $section) => ["$label (admin)" => ['admin.section', ['section' => $section], 'admin', ['New' => ['route' => 'admin.create']]]])->all(),
        'Simulator plans' => ['admin.section', ['section' => 'simulators'], 'admin', []],
        'Ebook bundles' => ['admin.section', ['section' => 'bundles'], 'admin', []],
        'Affiliates' => ['admin.section', ['section' => 'affiliates'], 'admin', ['Edit' => ['route' => 'admin.edit', 'id' => 'a2']]],
        'Settings' => ['admin.settings', [], 'admin', []],
    ],
];
