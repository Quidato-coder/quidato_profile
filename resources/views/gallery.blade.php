@extends('layout')

@section('title', 'Gallery')

@section('content')
<div class="container">
  <h1>My Photo Gallery</h1>
  <p>Here are some of my favorite photos.</p>

  <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
    <img src="{{ asset('images/me1.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me2.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me3.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me4.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me5.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me6.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me7.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me8.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me9.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me10.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me11.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me12.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me13.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me14.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
    <img src="{{ asset('images/me15.jpg') }}" alt="My Photo" style="max-width:200px;border-radius:200px;margin-bottom:20px;">
  </div>
</div>
@endsection
