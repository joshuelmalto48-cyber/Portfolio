<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', static function () {

    $members = [
        [
            'id' => 1,
            'initials' => 'JM',
            'name' => 'Joshuel D. Malto',
            'role' => 'Web Developer',
            'image' => 'joshuel.jpg',
            'nickname' => 'JOSHUEL',
            'bio' => 'An aspiring web developer who enjoys learning programming and creating useful digital solutions.',
            'quote' => 'Keep learning, keep improving, and never stop creating.',
            'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'],
            'hobbies' => ['Coding', 'Technology', 'Web Design']
        ],
        [
            'id' => 2,
            'initials' => 'MF',
            'name' => 'Mark Evan Faller',
            'role' => 'Web Developer',
            'image' => 'mark.jpg',
            'nickname' => 'MARK',
            'bio' => 'An aspiring IT professional interested in programming, technology, and developing creative projects.',
            'quote' => 'Great things happen when we work together.',
            'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'],
            'hobbies' => ['Programming', 'Gaming', 'Technology']
        ],
        [
            'id' => 3,
            'initials' => 'AS',
            'name' => 'Ma. Alfea Santiana',
            'role' => 'Web Developer',
            'image' => 'alfea.jpg',
            'nickname' => 'ALFEA',
            'bio' => 'An aspiring IT professional who enjoys creativity, learning, and exploring new technologies.',
            'quote' => 'Creativity and teamwork turn ideas into reality.',
            'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'],
            'hobbies' => ['Design', 'Creativity', 'Learning']
        ]
    ];

    $projects = [
        [
            'number' => '01',
            'category' => 'WEB DEVELOPMENT',
            'title' => 'THE TRIO Portfolio',
            'description' => 'A collaborative portfolio website that introduces our team, individual profiles, skills, and projects.',
            'technologies' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'CodeIgniter 4']
        ],
        [
            'number' => '02',
            'category' => 'SYSTEM DEVELOPMENT',
            'title' => 'Student System Project',
            'description' => 'A student development project focused on creating a useful and user-friendly information system.',
            'technologies' => ['PHP', 'MySQL', 'HTML', 'CSS']
        ],
        [
            'number' => '03',
            'category' => 'COLLABORATIVE PROJECT',
            'title' => 'Team Development',
            'description' => 'A collaborative project where we share ideas, divide tasks, and work together to develop digital solutions.',
            'technologies' => ['Teamwork', 'Planning', 'Development']
        ]
    ];

    return view('portfolio', [
        'members' => $members,
        'projects' => $projects
    ]);
});

$routes->get('portfolio', static function () {
    return redirect()->to('/');
});
