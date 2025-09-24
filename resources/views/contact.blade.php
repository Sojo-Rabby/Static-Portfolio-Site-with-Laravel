@extends('layout')

@section('title', 'Contact')

@section('content')
    <h2>Contact Me</h2>
    <p>Feel free to reach out for collaborations or questions.</p>
    <form action="#" method="POST"> <!-- Static form; no processing -->
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" placeholder="Your Name">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" placeholder="Your Email">
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
    <p class="mt-3">Email: your.email@example.com | Phone: (123) 456-7890</p>
@endsection