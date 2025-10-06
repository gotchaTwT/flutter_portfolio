@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<section class="hero-section">
    <div class="container">
        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">
        <h1 class="display-5 fw-bold">{{ $portfolio['name'] }}</h1>
        <h3 class="fw-semibold mb-3">{{ $portfolio['title'] }}</h3>
        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>
    </div>
</section>

<section id="about" class="section">
    <div class="container text-center">
        <h2 class="section-title">About Me</h2>
        <p>Currently pursuing my BS Information Technology degree at <strong>{{ $portfolio['Education'][0]['School'] }}</strong>.
        I’m passionate about clean design, code efficiency, and continuous learning in modern web development.</p>
    </div>
</section>

<section id="skills" class="section bg-light text-center">
    <div class="container">
        <h2 class="section-title">Skills</h2>
        @foreach ($portfolio['skills'] as $skill)
            <span class="skill-tag">{{ $skill }}</span>
        @endforeach
    </div>
</section>

<section id="contact" class="section">
    <div class="container text-center">
        <h2 class="section-title">Contact Me</h2>
        <p>Email: <a href="mailto:{{ $portfolio['email'] }}">{{ $portfolio['email'] }}</a></p>
        <p>Phone: {{ $portfolio['phone'] }}</p>
        <div class="mt-3">
            <a href="{{ $portfolio['social_links']['github'] }}" target="_blank">GitHub</a> |
            <a href="{{ $portfolio['social_links']['instagram'] }}" target="_blank">Instagram</a> |
            <a href="{{ $portfolio['social_links']['facebook'] }}" target="_blank">Facebook</a>
        </div>
    </div>
</section>
@endsection
