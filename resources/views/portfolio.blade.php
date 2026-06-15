@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
    <h1>Portfolio</h1>
    <p class="lead">Here are sample projects and work items from my learning journey.</p>

    <div class="grid">
        <article class="item">
            <h3>Laravel Portfolio</h3>
            <p>A five-page portfolio using Laravel routes and Blade templates.</p>
        </article>
        <article class="item">
            <h3>Profile Page</h3>
            <p>A personal profile layout with sections for background, interests, and contact details.</p>
        </article>
        <article class="item">
            <h3>Skills Showcase</h3>
            <p>A simple page that organizes technical and personal skills for quick scanning.</p>
        </article>
    </div>
@endsection
