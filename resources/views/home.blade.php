@extends('layout')

@section('title', 'Home')

@section('content')
    <div class="jumbotron text-center">
        <h1>Welcome to My Portfolio</h1>
        <p class="lead">I'm a passionate developer showcasing my work and skills.</p>
        <a href="{{ route('portfolio') }}" class="btn btn-primary">View Portfolio</a>
    </div>
@endsection