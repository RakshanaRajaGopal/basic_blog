@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="mb-4">Dashboard</h1>
    </div>
</div>

<div class="container-fluid">

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3>Welcome, {{ Auth::user()->name }}</h3>
            <p class="mb-0">Manage your blogs easily from this dashboard.</p>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-4 col-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <p>Total Blogs</p>
                </div>
                <a href="{{ route('blogs.index') }}" class="small-box-footer">
                    View Blogs <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-success">
                <div class="inner">
                    <p>Active Blogs</p>
                </div>
                <a href="{{ route('blogs.index') }}" class="small-box-footer">
                    Manage Active <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-danger">
                <div class="inner">
                    <p>Deleted Blogs</p>
                </div>
                <a href="{{ route('blogs.trashed') }}" class="small-box-footer">
                    View Trash <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection