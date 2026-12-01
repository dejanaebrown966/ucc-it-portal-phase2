<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'code' => 'ITT103',
                'name' => 'Programming Techniques',
                'credits' => 3,
                'prerequisites' => 'ITT107 Computer Information Essentials',
                'description' => 'This course introduces fundamental programming concepts, including problem-solving, algorithms, program design, data types, control structures and functions.',
            ],
            
            [
                'code' => 'ITT107',
                'name' => 'Computer Information Essentials',
                'credits' => 3,
                'prerequisites' => 'none',
                'description' => 'This introductory course provided a foundational understanding of Information Technology, covering basic computer components, workstation setup, software installation, network connectivity, compatibility issues, and cybersecurity fundamentals. The pratical component offered hands-on experience with office productivity tools and basic workstation setup.',
            ],

            [
                'code' => 'ITT200',
                'name' => 'Objected Oriented Programming Design using C++',
                'credits' => 3,
                'prerequisites' => 'ITT103 Programming Techniques',
                'description' => 'This course introduces the principles of object-oriented programming (OOP) using C++, focusing on software design and development through classes, objects, inheritance, polymorphism, encapsulation, and abstraction. Student will gain practical experience in designing, implementing, testing, and debugging applications while applying objecct-oriented design techniques to solve real-world problems.',
            ],

            [
                'code' => 'ITT201',
                'name' => 'Data Communications & Networks I',
                'credits' => 3,
                'prerequisites' => 'ITT107 Computer Information Essentials',
                'description' => 'This course introduces the fundamentals of data communication and computer networking, covering network architectures, transmission media, protocols, network devices, and the internet. Students develop practical skills in network configuration, troubleshooting, and connectivity while gaining an understanding of how data is transmitted and managed across networked systems.',
            ],

            [
                'code' => 'ITT207',
                'name' => 'Management Information Systems',
                'credits' => 3,
                'prerequisites' => 'ITT107 Computer Information Essentials',
                'description' => 'This course examines the role of Information systems in supporting business operations and decision-making. Students learn how organizations use technology to manage information, improve effieciency, and achieve stratgic objectives, while exploring system development, data management, and emerging business technologies.',
            ],
            
            [
                'code' => 'ITT208',
                'name' => 'Internet Authoring I',
                'credits' => 3,
                'prerequisites' => 'ITT103 Programming Techniques',
                'description' => 'This course introduces students to the fundamentals of web development, focusing on the design and creation of interactive websites using HTML, CSS, and basic scripting techniques. Students develop practical skills in webpage layout, navigation, multimedia integration, and web publishing while applying principles of usability and responsive design.',
            ],
            
            [
                'code' => 'ITT210',
                'name' => 'Database Management Systems',
                'credits' => 3,
                'prerequisites' => 'ITT103 Programming Techniques',
                'description' => 'This course introduces the concepts and techniques of database designs, implementation, and management. Students learn data modeling, relational database principles, SQL programming, normalization, and database security while developing skills to create, maintain, and manipulate databases for business and organizational applications.',
            ],

            [
                'code' => 'ITT310',
                'name' => 'Systems Analysis & Design',
                'credits' => 3,
                'prerequisites' => 'ITT210 Database Management Systems',
                'description' => 'This course focuses on the analysis, design, and development of information systems to meet organizational needs. Students learn systems development methodologies, requirements gathering, process modeling, feasibility analysis, and system design techniques while applying structured approaches to solving business problems through technology.',
            ],

            [
                'code' => 'ITT405',
                'name' => 'Human Computer Interaction & Interface Design',
                'credits' => 3,
                'prerequisites' => 'PSY100 Introduction to Psychology, ITT310 Systems Analysis & Design',
                'description' => 'This course examines the principles of human-computer interaction and user-centered design. Students learn to analyze user needs, design intuitive interfaces, and evaluate usability through prototyping, testing, and design methodologies to create effective and engaging digital experiences.',
            ],

            [
                'code' => 'ITT411',
                'name' => 'Project+',
                'credits' => 3,
                'prerequisites' => 'None',
                'description' => 'This course introduces the principles and practices of project management, focusing on project planning, scheduling, resource allocation, risk management, budgeting, and team coordination. Students develop the skills needed to manage projects effectively throughout their lifecycle while applying industry-standard project management methodologies and tools.',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(['code' => $course['code']], $course);
        }
    }
}