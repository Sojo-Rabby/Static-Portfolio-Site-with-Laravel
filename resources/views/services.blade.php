@extends('layout')

@section('title', 'Services')

@section('content')
    <h2>My Services</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Web Development</h5>
                    <p class="card-text">Building responsive websites using Laravel and Blade.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">API Integration</h5>
                    <p class="card-text">Seamless integration with third-party APIs.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Consulting</h5>
                    <p class="card-text">Expert advice on project architecture and best practices.</p>
                </div>
            </div>
        </div>
    </div>
@endsection