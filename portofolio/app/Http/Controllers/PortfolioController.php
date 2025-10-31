<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = [
            [
                'title' => 'E-Commerce Laravel',
                'description' => 'Platform e-commerce lengkap dengan sistem pembayaran dan manajemen inventory',
                'technologies' => ['Laravel', 'MySQL', 'TailwindCSS', 'JavaScript'],
                'github_url' => '#',
                'demo_url' => '#',
                'image' => 'project1.jpg'
            ],
            [
                'title' => 'Flutter Mobile App',
                'description' => 'Aplikasi mobile untuk manajemen tugas dengan fitur kolaborasi real-time',
                'technologies' => ['Flutter', 'Dart', 'Firebase', 'Provider'],
                'github_url' => '#',
                'demo_url' => '#',
                'image' => 'project2.jpg'
            ],
            [
                'title' => 'AI Image Recognition',
                'description' => 'Sistem klasifikasi gambar menggunakan machine learning dan computer vision',
                'technologies' => ['Python', 'TensorFlow', 'OpenCV', 'Flask'],
                'github_url' => '#',
                'demo_url' => '#',
                'image' => 'project3.jpg'
            ]
        ];
          // Data tools sesuai dengan yang Anda berikan
    $tools = [
        ['name' => 'Visual Studio Code', 'category' => 'Code Editor'],
        ['name' => 'React JS', 'category' => 'Framework'],
        ['name' => 'Next JS', 'category' => 'Framework'],
        ['name' => 'Tailwind CSS', 'category' => 'Framework'],
        ['name' => 'Bootstrap', 'category' => 'Framework'],
        ['name' => 'Javascript', 'category' => 'Language'],
        ['name' => 'Node JS', 'category' => 'JavaScript Runtime'],
        ['name' => 'GitHub', 'category' => 'Repository'],
        ['name' => 'Adobe Illustrator', 'category' => 'Design App'],
        ['name' => 'Canva', 'category' => 'Design App'],
        ['name' => 'Figma', 'category' => 'Design App'],
        ['name' => 'Kotlin', 'category' => 'Language'],
        ['name' => 'Firebase', 'category' => 'Framework'],
        ['name' => 'HTML', 'category' => 'Language'],
        ['name' => 'CSS', 'category' => 'Language'],
        ['name' => 'TypeScript', 'category' => 'Language'],
    ];

    $profile = [
        'name' => 'Muhammad Sultan Baqa',
        'title' => 'Full-Stack Developer & AI Enthusiast',
        'photo' => asset('images/profile.jpg'),
        'stats' => [
            'projects' => 10,
            'technologies' => 5,
            'experience' => 2
        ]
    ];

    return view('portfolio.index', compact('projects',  'tools', 'profile'));
    }
}
