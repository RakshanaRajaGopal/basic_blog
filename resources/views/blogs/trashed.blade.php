@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Deleted Blogs</h3>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td>
                                @if($blog->image)
                                    <img src="{{ asset('storage/' . $blog->image) }}" width="80" height="60" style="object-fit:cover;">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->deleted_at }}</td>
                            <td class="d-flex gap-2">
                                <form action="{{ route('blogs.restore', $blog->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Restore</button>
                                </form>

                                <form action="{{ route('blogs.forceDelete', $blog->id) }}" method="POST" onsubmit="return confirm('Permanently delete this blog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete Permanently</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No deleted blogs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection