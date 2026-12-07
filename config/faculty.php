<?php

/*
|--------------------------------------------------------------------------
| Faculty & staff profiles (public website)
|--------------------------------------------------------------------------
| Single source for the Teachers / Staff pages, each person's profile page
| (/teacher-information/{slug}, /staff-information/{slug}) and the
| "Meet our faculty" videos on the home page. Later this can move to the CMS.
|
| group:  teacher | staff   (department may be null when not yet known)
| phone:  teachers' institutional contact number, shown on the public site. Blood groups and
|         personal details from HR records are intentionally NOT stored here.
| experience_years: only when HR records state it (never estimated)
| career: [role, place, period], newest first · philosophy: the teacher's own words, short
| video:  kept for the home page media feed; teacher pages no longer show it
| photo:  headshot under public/frontend/mcc/img (no extension), used on cards and the profile page
| poster: optional video thumbnail under public/frontend/mcc/img (defaults to photo)
| video:  mp4 under public/ — loads only when someone presses play
| lead:   one-line summary shown under the name on the profile page
| date:   when the introduction was published (orders the home page media feed)
*/

return [
    'members' => [
        // ── Faculty (source: Employee information, December 2026) ──
        [
            'slug' => 'masud-rana', 'photo' => 'staff/masud-rana', 'group' => 'teacher',
            'name' => 'Md. Masud Rana',
            'role' => 'Lecturer in ICT',
            'department' => 'ICT',
            'subjects' => ['Information & Communication Technology'],
            'phone' => '+880 1335-252589',
            'experience_years' => 4, 'teaching_since' => 2022,
            'lead' => 'A computer science graduate preparing HSC students for a digital world with practical, hands-on ICT.',
            'education' => [
                ['degree' => 'Computer Science & Engineering (CSE)', 'institution' => 'Gono University'],
            ],
            'career' => [
                ['role' => 'Lecturer in ICT', 'place' => 'Maestro Crown School & College, Savar', 'period' => 'Apr 2023 – Present'],
                ['role' => 'Assistant Teacher, ICT', 'place' => 'Tangail School & College, Hemayetpur, Savar', 'period' => 'Apr 2022 – Mar 2023'],
            ],
            'experience' => 'Assistant Teacher (ICT), Tangail School & College',
            'bio' => 'Md. Masud Rana has taught ICT at Maestro Crown School & College since April 2023. A Computer Science & Engineering graduate of Gono University, he began his teaching career as an Assistant Teacher of ICT at Tangail School & College in Hemayetpur, Savar. In the classroom he connects the HSC syllabus with the tools students will use every day, so that technical skill and responsible use of technology grow together.',
            'philosophy' => 'The right technical skills, joined with an ethical outlook, prepare a generation to lead. My aim is to connect every student with modern knowledge through ICT.',
            'tag' => 'Our faculty', 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'shahin-alam', 'photo' => 'staff/shahin-alam', 'group' => 'teacher',
            'name' => 'Md. Shahin Alam',
            'role' => 'Lecturer in Accounting',
            'department' => 'Business Studies',
            'subjects' => ['Accounting'],
            'phone' => '+880 1335-252590',
            'experience_years' => 9,
            'lead' => 'An accounting and finance specialist (CMA, ICMAB) with nine years of experience making accounts clear and practical.',
            'education' => [
                ['degree' => 'MBA in Finance', 'institution' => 'Institute of Business Administration (IBA), University of Rajshahi'],
                ['degree' => 'BBA (Hons) & MBA in Accounting', 'institution' => null],
                ['degree' => 'CMA (Cost and Management Accountant)', 'institution' => 'Institute of Cost and Management Accountants of Bangladesh (ICMAB)'],
            ],
            'career' => [
                ['role' => 'Lecturer in Accounting', 'place' => 'Maestro Crown School & College, Savar', 'period' => 'Aug 2025 – Present'],
                ['role' => 'Director & Teacher', 'place' => 'Shahin’s Accounting and Finance Care (SSC, HSC & BBA), Rajshahi', 'period' => '2020 – 2025'],
                ['role' => 'Senior English Teacher, HSC preparation', 'place' => 'Nobojagoran Coaching, Durgapur, Rajshahi', 'period' => '2019 – 2020'],
                ['role' => 'Teacher', 'place' => 'Zenith BBA Private Home, Rajshahi', 'period' => '2017 – 2019'],
            ],
            'experience' => 'Director & Teacher, Shahin’s Accounting and Finance Care',
            'bio' => 'Md. Shahin Alam joined Maestro Crown School & College as Lecturer in Accounting in August 2025, bringing nine years of experience teaching accounting and finance to SSC, HSC and BBA students. He holds a BBA (Hons) and an MBA in Accounting, an MBA in Finance from IBA, University of Rajshahi, and the CMA qualification from ICMAB. He explains every topic in a simple, practical way and builds analytical thinking and problem-solving through regular practice.',
            'philosophy' => 'Quality education, proper guidance and continuous learning are the keys to a successful future. I want students to become confident, responsible people who can apply what they learn in real life.',
            'tag' => 'Our faculty', 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'ayub-ali', 'photo' => 'staff/ayub-ali', 'group' => 'teacher',
            'date' => '2026-11-12',
            'name' => 'Md. Ayub Ali',
            'role' => 'Lecturer in Chemistry',
            'department' => 'Science',
            'subjects' => ['Chemistry'],
            'phone' => '+880 1335-252595',
            'lead' => 'A Jahangirnagar University chemist who wants tomorrow’s scientists to rise from his classroom.',
            'education' => [
                ['degree' => 'BSc & MSc in Chemistry', 'institution' => 'Jahangirnagar University'],
            ],
            'career' => [
                ['role' => 'Lecturer in Chemistry', 'place' => 'Maestro Crown School & College, Savar', 'period' => 'Present'],
            ],
            'experience' => null,
            'bio' => 'Md. Ayub Ali teaches Chemistry to our HSC Science students. He completed both his BSc and MSc in Chemistry at Jahangirnagar University and brings a strong academic foundation and a genuine commitment to teaching. He goes beyond reactions on the page, helping students see how chemistry explains the world around them.',
            'philosophy' => 'My vision is not just to teach reactions from a book, but to open up a new world before my students’ eyes. I want tomorrow’s scientists to rise from this very classroom.',
            'tag' => 'Meet our faculty', 'poster' => null,
            'video' => 'frontend/mcc/video/teachers/ayub-ali.mp4',
        ],
        [
            'slug' => 'nur-mohammad', 'photo' => 'staff/nur-mohammad', 'group' => 'teacher',
            'date' => '2026-11-13',
            'name' => 'Nur Mohammad',
            'role' => 'Lecturer in Finance, Banking & Insurance',
            'department' => 'Business Studies',
            'subjects' => ['Finance, Banking & Insurance', 'Business Organisation & Management'],
            'phone' => '+880 1701-302810',
            'lead' => 'A University of Barishal finance graduate building financial literacy and sound judgement in our Business Studies students.',
            'education' => [
                ['degree' => 'BBA & MBA in Finance & Banking', 'institution' => 'University of Barishal'],
            ],
            'career' => [
                ['role' => 'Lecturer in Finance, Banking & Insurance', 'place' => 'Maestro Crown School & College, Savar', 'period' => 'Present'],
            ],
            'experience' => null,
            'bio' => 'Nur Mohammad teaches Finance, Banking & Insurance and Business Organisation & Management to our HSC Business Studies students. He completed both his BBA and MBA in Finance & Banking at the University of Barishal. His classes turn financial theory into practical understanding, with a focus on financial literacy, analytical thinking and ethical decision-making.',
            'philosophy' => 'Finance, banking and insurance are more than academic subjects: they are the foundations of economic progress. I want my students to become competent professionals and responsible citizens.',
            'tag' => 'Meet our faculty', 'poster' => null,
            'video' => 'frontend/mcc/video/teachers/nur-mohammad.mp4',
        ],
        [
            'slug' => 'salma-khatun', 'photo' => 'staff/salma-khatun', 'group' => 'teacher',
            'date' => '2026-11-16',
            'name' => 'Salma Khatun',
            'role' => 'Lecturer in Finance',
            'department' => 'Business Studies',
            'subjects' => ['Finance, Banking & Insurance'],
            'phone' => '+880 1335-252593',
            'lead' => 'A Jagannath University finance graduate who makes finance practical, engaging and meaningful.',
            'education' => [
                ['degree' => 'BBA & MBA in Finance', 'institution' => 'Jagannath University'],
            ],
            'career' => [
                ['role' => 'Lecturer in Finance', 'place' => 'Maestro Crown School & College, Savar', 'period' => 'Present'],
            ],
            'experience' => null,
            'bio' => 'Salma Khatun teaches Finance to our HSC Business Studies students. She completed her BBA and MBA in Finance at Jagannath University. She aims to make learning practical and engaging, encouraging students to think critically, develop ethical values and prepare with confidence for the challenges ahead.',
            'philosophy' => 'Education is the key to knowledge, confidence and personal growth. My goal is to inspire students to think critically and prepare for future challenges.',
            'tag' => 'Meet our faculty', 'poster' => null,
            'video' => 'frontend/mcc/video/teachers/salma-khatun.mp4',
        ],
        [
            'slug' => 'lupa-rani-chowdhury', 'photo' => 'staff/lupa-rani-chowdhury', 'group' => 'teacher',
            'date' => '2026-11-14',
            'name' => 'Lupa Rani Chowdhury',
            'role' => 'Lecturer in Civics & Good Governance',
            'department' => 'Humanities',
            'subjects' => ['Civics & Good Governance'],
            'phone' => '+880 1335-252591',
            'lead' => 'A Public Administration postgraduate and former Lecturer at Mymensingh Girls’ Cadet College.',
            'education' => [
                ['degree' => 'BSS & MSS in Public Administration and Governance Studies', 'institution' => 'Jatiya Kabi Kazi Nazrul Islam University'],
            ],
            'career' => [
                ['role' => 'Lecturer in Civics & Good Governance', 'place' => 'Maestro Crown School & College, Savar', 'period' => 'Present'],
                ['role' => 'Lecturer', 'place' => 'Mymensingh Girls’ Cadet College', 'period' => 'Former'],
            ],
            'experience' => 'Lecturer, Mymensingh Girls’ Cadet College',
            'bio' => 'Lupa Rani Chowdhury teaches Civics & Good Governance to our HSC Humanities students. She holds a BSS and an MSS in Public Administration and Governance Studies from Jatiya Kabi Kazi Nazrul Islam University and previously served as a Lecturer at Mymensingh Girls’ Cadet College. Her lessons are simple, clear and engaging, and she places real value on discipline, responsibility and good communication in the classroom.',
            'philosophy' => 'I believe in making lessons simple, clear and engaging, so that every student understands, and in growing professionally alongside them.',
            'tag' => 'Meet our faculty', 'poster' => null,
            'video' => 'frontend/mcc/video/teachers/lopa-rani-chowdhury.mp4',
        ],
        [
            'slug' => 'shahrin-nahin', 'photo' => 'staff/shahrin-nahin', 'group' => 'teacher',
            'date' => '2026-11-15',
            'name' => 'Shahrin Nahin',
            'role' => 'Lecturer in English',
            'department' => 'Languages',
            'subjects' => ['English Language & Literature', 'Social Work (Humanities)'],
            'phone' => '+880 1335-252594',
            'lead' => 'A Jahangirnagar University English Literature postgraduate who makes English practical, confident and engaging.',
            'education' => [
                ['degree' => 'MA in English Literature', 'institution' => 'Jahangirnagar University'],
                ['degree' => 'BA (Hons) in English Language & Literature', 'institution' => 'Notre Dame University Bangladesh'],
            ],
            'career' => [
                ['role' => 'Lecturer in English', 'place' => 'Maestro Crown School & College, Savar', 'period' => 'Present'],
                ['role' => 'English Teacher', 'place' => 'Boston International School', 'period' => 'Former'],
            ],
            'experience' => 'English Teacher, Boston International School',
            'bio' => 'Shahrin Nahin is a Lecturer in English at Maestro Crown School & College and also teaches Social Work to the Humanities group. She holds an MA in English Literature from Jahangirnagar University and a BA (Hons) in English Language and Literature from Notre Dame University Bangladesh. Beyond the classroom she contributes to the institution’s growth and outreach.',
            'philosophy' => 'My goal is to make English engaging and practical, helping learners build strong communication, critical thinking and confidence for future success.',
            'tag' => 'Meet our faculty', 'poster' => null,
            'video' => 'frontend/mcc/video/teachers/shahrin.mp4',
        ],
        [
            'slug' => 'arshad-chowdhury', 'photo' => 'staff/arshad-chowdhury', 'group' => 'teacher',
            'name' => 'Md. Arshad Chowdhury',
            'role' => 'Lecturer', 'department' => null, 'subjects' => [],
            'phone' => '+880 1335-252592',
            'education' => [], 'career' => [], 'experience' => null, 'tag' => 'Our faculty',
            'lead' => null, 'bio' => null, 'philosophy' => null, 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'shoriful-islam', 'photo' => 'staff/shoriful-islam',
            'date' => '2026-11-11',
            'lead' => 'An MCC alumnus who has come home, now serving the campus where his own journey began.',
            'group' => 'staff',
            'name' => 'Shoriful Islam',
            'role' => 'Accounts Officer',
            'department' => 'Accounts',
            'subjects' => [],
            'education' => [
                ['degree' => 'BBA & MBA', 'institution' => 'Gopalganj Science and Technology University'],
                ['degree' => 'SSC & HSC', 'institution' => 'Maestro Crown School & College'],
            ],
            'experience' => null,
            'alumnus' => true,
            'tag' => 'Welcome home',
            'bio' => 'Some homecomings are more than a return: they are moments of pride and joy. Shoriful Islam, a former student who completed both his SSC and HSC at Maestro Crown School & College, has come back to the campus he knows so well, this time as our Accounts Officer. After MCC he earned his BBA and MBA at Gopalganj Science and Technology University. Welcome home, Shoriful!',
            'video' => 'frontend/mcc/video/teachers/shoriful-islam.mp4',
        ],

        // ── Administration & support staff ──
        [
            'slug' => 'islamul-haque', 'photo' => 'staff/islamul-haque', 'group' => 'staff', 'name' => 'Md. Islamul Haque',
            'role' => 'Administrative & Marketing Officer', 'department' => 'Administration',
            'education' => [], 'experience' => null, 'bio' => null, 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'yasin', 'photo' => 'staff/yasin', 'group' => 'staff', 'name' => 'Md. Yasin',
            'role' => 'Executive, Administration, Marketing & Student Counselling', 'department' => 'Administration',
            'education' => [], 'experience' => null, 'bio' => null, 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'rupa-akter', 'photo' => 'staff/rupa-akter', 'group' => 'staff', 'name' => 'Rupa Akter',
            'role' => 'Front Desk Executive', 'department' => 'Front Office',
            'education' => [], 'experience' => null, 'bio' => null, 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'solaiman-hosen', 'photo' => 'staff/solaiman-hosen', 'group' => 'staff', 'name' => 'Md. Solaiman Hosen',
            'role' => 'Office Assistant', 'department' => 'Support Services',
            'education' => [], 'experience' => null, 'bio' => null, 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'lucky-akter', 'photo' => 'staff/lucky-akter', 'group' => 'staff', 'name' => 'Lucky Akter',
            'role' => 'Care Assistant (Aya)', 'department' => 'Support Services',
            'education' => [], 'experience' => null, 'bio' => null, 'video' => null, 'poster' => null,
        ],
        [
            'slug' => 'abbas-ali', 'photo' => 'staff/abbas-ali', 'group' => 'staff', 'name' => 'Md. Abbas Ali',
            'role' => 'Security Guard', 'department' => 'Support Services',
            'education' => [], 'experience' => null, 'bio' => null, 'video' => null, 'poster' => null,
        ],
    ],

    // Shown at the top of the Teachers page.
    'leadership' => [
        [
            'name' => 'Md. Shoeb Khan', 'role' => 'Principal', 'poster' => 'campus/principal',
            'quote' => 'I believe education is the foundation of a brighter future.',
            'credentials' => ['30 years in education', 'Former Principal, Ashulia College', 'Economics, Jahangirnagar University'],
            'route' => 'frontend.message_principal',
        ],
    ],

    'department_icons' => [
        'Science' => 'fa-flask',
        'Business Studies' => 'fa-briefcase',
        'Humanities' => 'fa-landmark',
        'Languages' => 'fa-language',
        'Administration' => 'fa-building-user',
        'ICT' => 'fa-laptop-code',
        'Accounts' => 'fa-calculator',
        'Front Office' => 'fa-headset',
        'Support Services' => 'fa-handshake-angle',
    ],
];
