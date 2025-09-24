@extends('layout')

@section('title', 'Portfolio')

@section('content')
    <h2>My Portfolio</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Project 1">
                <div class="card-body">
                    <h5 class="card-title">Project 1</h5>
                    <p class="card-text">A Laravel-based e-commerce site.</p>
                    <a href="#" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Project 2">
                <div class="card-body">
                    <h5 class="card-title">Project 2</h5>
                    <p class="card-text">A static blog with Blade templates.</p>
                    <a href="#" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Project 3">
                <div class="card-body">
                    <h5 class="card-title">Project 3</h5>
                    <p class="card-text">API for mobile app backend.</p>
                    <a href="#" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    </div>
@endsection