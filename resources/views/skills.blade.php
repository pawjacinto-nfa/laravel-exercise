@extends('layouts.app')

@section('title', 'Skills')

@section('content')
    <h1>Skills</h1>
    <p class="lead">These are the skills I am developing as I build web projects.</p>

    <div class="grid">
        <div class="item">
            <h3>Web Development</h3>
            <ul>
                <li>HTML and CSS</li>
                <li>Laravel routing</li>
                <li>Blade templating</li>
            </ul>
        </div>
        <div class="item">
            <h3>Programming</h3>
            <ul>
                <li>PHP basics</li>
                <li>Reusable layouts</li>
                <li>Page organization</li>
            </ul>
        </div>
        <div class="item">
            <h3>Personal Skills</h3>
            <ul>
                <li>Problem solving</li>
                <li>Communication</li>
                <li>Continuous learning</li>
            </ul>
        </div>
    </div>
@endsection
