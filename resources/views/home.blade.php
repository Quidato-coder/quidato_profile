@extends('layout')

@section('title', 'Home')

@section('content')
<section class="hero">
    <h1>Welcome to My Laravel Website</h1>
    <p>This project was built using Laravel — a PHP framework for web artisans.</p>
</section>

<section>
    <h2>What is Laravel?</h2>
    <p>Laravel is a PHP framework designed to make web development easier and faster. 
       It provides tools for routing, authentication, database management, and more.</p>

    <h2>How to Set It Up</h2>
    <ul>
        <li>Install Composer</li>
        <li>Run <code>composer create-project laravel/laravel example-app</code></li>
        <li>Start the server using <code>php artisan serve</code></li>
    </ul>
</section>
@endsection
