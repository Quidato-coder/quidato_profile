@extends('layout')

@section('title', 'About Me')

@section('content')
<h1>About Me</h1>
<img src="{{ asset('images/Me5.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:200px;">
<p><strong>Name:</strong> John Marven Quidato</p>
<p><strong>Address:</strong> [Purok Thunder Tempolok Lapu-lapu City Cebu]</p>
<p><strong>Email:</strong> [johnmarvenquidato6@gmail.com]</p>

<h2>Curriculum Vitae</h2>
<ul>
    <li><strong>Education:</strong> [BSIT 3 E]</li>
    <li><strong>Skills:</strong> [Biking, Singing,]</li>
    <li><strong>Experience:</strong> [Playing Competetive Esports Game And Become The Champion]</li>
</ul>
@endsection
