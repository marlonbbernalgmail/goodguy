@extends('laundry.layouts.master')

@section('title', 'Admin Page')

@section('content')

    <div class="row text-center">
        <div class="col-4">
            <a href="{{ url('/laundry/admin/tags') }}" class="dashboard-button w-100">
                <i class="fas fa-tag menu-icon"></i>
                <span>Tags</span>
            </a>
        </div>
        <div class="col-4">
            <a href="{{ url('/laundry/admin/adminEdits') }}" class="dashboard-button w-100">
                <i class="fas fa-pencil-alt menu-icon"></i>
                <span>Edits</span>
            </a>
        </div>
    </div>

@endsection
