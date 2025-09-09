@extends('layouts.app')

@section('content')
    <div class="breadcrumb mb-3">
        <a href="{{ url('/') }}">Home</a> / Dashboard v1
    </div>

    <h1 class="mb-4">Dashboard</h1>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">150</h2>
                    <p class="card-text">New Orders</p>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ url('index') }}" class="text-white text-decoration-none">More info →</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">53%</h2>
                    <p class="card-text">Bounce Rate</p>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ url('index') }}" class="text-white text-decoration-none">More info →</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">44</h2>
                    <p class="card-text">User Registrations</p>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ url('index') }}" class="text-dark text-decoration-none">More info →</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">65</h2>
                    <p class="card-text">Unique Visitors</p>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ url('index') }}" class="text-white text-decoration-none">More info →</a>
                </div>
            </div>
        </div>
    </div>
@endsection
