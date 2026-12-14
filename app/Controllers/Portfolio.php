<?php

namespace App\Controllers;

class Portfolio extends BaseController
{
    public function index()
    {
        $data = [
            'members' => [
                [
                    'id' => 'mark',
                    'name' => 'Mark Evan Faller',
                    'first_name' => 'Mark Evan',
                    'initials' => 'MF',
                    'role' => 'Web Developer',
                    'image' => 'mark.jpg',
                    'nickname' => 'The Creative Thinker',
                    'bio' => 'A member of THE TRIO who enjoys creating useful and creative digital solutions. He is interested in web development, designing, and learning new technologies.',
                    'quote' => 'Great ideas become meaningful when we turn them into reality.',
                    'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'],
                    'projects' => ['Portfolio Website', 'Inventory Management System'],
                    'hobbies' => ['Web Designing', 'Technology', 'Learning New Skills']
                ],
                [
                    'id' => 'joshuel',
                    'name' => 'Joshuel D. Malto',
                    'first_name' => 'Joshuel',
                    'initials' => 'JM',
                    'role' => 'System Developer',
                    'image' => 'joshuel.jpg',
                    'nickname' => 'The Problem Solver',
                    'bio' => 'A student developer interested in building websites and information systems. He enjoys exploring programming, solving problems, and improving his technical skills.',
                    'quote' => 'Every problem is an opportunity to learn something new.',
                    'skills' => ['PHP', 'CodeIgniter 4', 'HTML', 'CSS', 'JavaScript', 'MySQL'],
                    'projects' => ['THE TRIO Portfolio', 'Web-Based Information System'],
                    'hobbies' => ['Programming', 'Exploring Technology', 'Problem Solving']
                ],
                [
                    'id' => 'alfea',
                    'name' => 'Ma. Alfea Santiana',
                    'first_name' => 'Ma. Alfea',
                    'initials' => 'AS',
                    'role' => 'UI/UX Designer',
                    'image' => 'alfea.jpg',
                    'nickname' => 'The Design Mind',
                    'bio' => 'A creative member of THE TRIO who is interested in design and technology. She enjoys creating organized, attractive, and user-friendly digital experiences.',
                    'quote' => 'Good design makes technology easier for everyone.',
                    'skills' => ['HTML', 'CSS', 'UI Design', 'Creative Design', 'Teamwork'],
                    'projects' => ['THE TRIO Portfolio', 'Website Interface Design'],
                    'hobbies' => ['Creative Designing', 'Digital Creativity', 'Learning']
                ]
            ],

            'projects' => [
                [
                    'number' => '01',
                    'title' => 'THE TRIO Portfolio',
                    'category' => 'Web Development',
                    'description' => 'A collaborative portfolio website that introduces the three members, their skills, interests, and projects.',
                    'technologies' => ['PHP', 'CodeIgniter 4', 'HTML', 'CSS', 'JavaScript']
                ],
                [
                    'number' => '02',
                    'title' => 'Information Management System',
                    'category' => 'System Development',
                    'description' => 'A sample information system designed to organize records and make information easier to manage.',
                    'technologies' => ['PHP', 'MySQL', 'HTML', 'CSS']
                ],
                [
                    'number' => '03',
                    'title' => 'Web Interface Design',
                    'category' => 'UI/UX Design',
                    'description' => 'A website interface concept focused on clean layouts, simple navigation, and user-friendly design.',
                    'technologies' => ['HTML', 'CSS', 'JavaScript']
                ]
            ]
        ];

        return view('portfolio', $data);
    }
}
