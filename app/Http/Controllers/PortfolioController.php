<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolio = [
            'name' => 'Johnree Mathew Go',
            'title' => 'Aspiring Web Developer | IT Student',
            'email' => 'gojohnreemathewabejar@gmail.com',
            'phone' => '+63 907 456 2134',
            'location' => 'Caloocan City, Philippines',
            'bio' => 'A passionate IT student aspiring to become a skilled web developer — driven by curiosity, creativity, and a love for building modern, user-focused websites.',

            'skills' => ['Laravel', 'Python', 'HTML', 'CSS', 'Bootstrap'],

            'Education' => [
                [
                    'School' => 'Global Reciprocal Colleges',
                    'degree' => 'Bachelor of Science in Information Technology',
                    'years' => '2024 - Present'
                ],
            ],

            'social_links' => [
                'github' => 'https://github.com/gotchaTwT',
                'facebook' => 'https://www.facebook.com/johnreemathewgo1',
                'instagram' => 'https://www.instagram.com/mathewgo.jpg/',
            ],

            'profile_image' => asset('images/mathew.jpg'),
        ];

        return view('portfolio.index', compact('portfolio'));
    }
}
