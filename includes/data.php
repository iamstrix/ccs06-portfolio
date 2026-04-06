<?php
/**
 * data.php
 * Central PHP data store for all page content.
 * All visible text on the site comes from this file — nothing is hardcoded in HTML.
 */

$site = [
    'title'    => 'My Portfolio',
    'tagline'  => 'Student Developer · Tinkerer · Learner',
    'nav'      => [
        'introduction' => ['label' => 'Introduction', 'href' => 'index.php'],
        'about'        => ['label' => 'About Me',     'href' => 'about.php'],
        'contact'      => ['label' => 'Contact Me',   'href' => 'contact.php'],
        'admin'        => ['label' => 'Admin',         'href' => 'admin.php'],
    ],
];

$pages = [

    /* ── Introduction ───────────────────────────────────────────────── */
    'introduction' => [
        'meta_title'       => 'Introduction – My Portfolio',
        'meta_description' => 'Welcome to my personal portfolio website.',
        'heading'          => 'Hello, I\'m Jose.',
        'subheading'       => 'Welcome to my little corner of the internet.',
        'paragraphs'       => [
            'I am a computer science student with a passion for building clean, functional web applications.',
            'This portfolio showcases who I am, what I have worked on, and how you can reach me.',
            'Feel free to browse around and do not hesitate to send me a message through the Contact page.',
        ],
        'cta_label' => 'Learn More About Me',
        'cta_href'  => 'about.php',
    ],

    /* ── About Me ───────────────────────────────────────────────────── */
    'about' => [
        'meta_title'       => 'About Me – My Portfolio',
        'meta_description' => 'A short biography and skill set overview.',
        'heading'          => 'About Me',
        'bio'              => [
            'I am a third-year BSCS student at a local university in the Philippines.',
            'My interests lie in full-stack web development, database design, and occasionally dabbling in UI/UX.',
            'Outside of code, I enjoy reading, listening to music, and exploring open-source projects.',
        ],
        'details' => [
            ['label' => 'Name',     'value' => 'Jose'],
            ['label' => 'Course',   'value' => 'Bachelor of Science in Computer Science'],
            ['label' => 'Year',     'value' => '3rd Year'],
            ['label' => 'Email',    'value' => 'jose@example.com'],
            ['label' => 'Location', 'value' => 'Philippines'],
        ],
        'skills_heading' => 'Technical Skills',
        'skills'         => [
            'PHP', 'MySQL', 'HTML & CSS', 'JavaScript',
            'Bootstrap', 'Git & GitHub', 'XAMPP', 'Linux CLI',
        ],
    ],

    /* ── Contact Me ─────────────────────────────────────────────────── */
    'contact' => [
        'meta_title'       => 'Contact Me – My Portfolio',
        'meta_description' => 'Send me a message using the contact form below.',
        'heading'          => 'Contact Me',
        'intro'            => 'Have a question, collaboration idea, or just want to say hi? Fill in the form below and I will get back to you soon.',
        'form'             => [
            'label_name'    => 'Your Name',
            'label_email'   => 'Email Address',
            'label_message' => 'Message / Comment',
            'label_captcha' => 'What is',
            'btn_submit'    => 'Send Message',
            'placeholder_name'    => 'e.g. Juan dela Cruz',
            'placeholder_email'   => 'e.g. juan@email.com',
            'placeholder_message' => 'Write your message here…',
            'placeholder_captcha' => 'Enter the answer',
        ],
        'success_message' => 'Your message has been sent successfully. Thank you!',
        'error_captcha'   => 'Incorrect CAPTCHA answer. Please try again.',
        'error_fields'    => 'Please fill in all required fields.',
    ],

    /* ── Admin ───────────────────────────────────────────────────────── */
    'admin' => [
        'meta_title'       => 'Admin – Contact Records',
        'meta_description' => 'Administrator panel for managing contact form submissions.',
        'heading'          => 'Admin Panel',
        'subheading'       => 'Contact Form Submissions',
        'table_headers'    => ['#', 'Name', 'Email', 'Message', 'Date Sent', 'Actions'],
        'btn_edit'         => 'Edit',
        'btn_delete'       => 'Delete',
        'btn_save'         => 'Save Changes',
        'btn_cancel'       => 'Cancel',
        'btn_add'          => 'Add Record',
        'empty_message'    => 'No contact submissions yet.',
        'confirm_delete'   => 'Are you sure you want to delete this record?',
        'modal' => [
            'add_title'  => 'Add New Record',
            'edit_title' => 'Edit Record',
        ],
    ],
];
