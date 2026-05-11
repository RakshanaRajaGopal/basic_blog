@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2>View Blog</h2>

    <div class="card">
        <div class="card-body">
            <h4>{{ $blog->title }}</h4>
            <p>{{ $blog->description }}</p>
            <img src="{{ asset('uploads/blogs/' . $blog->image) }}" width="200">
            <br><br>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection