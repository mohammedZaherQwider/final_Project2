@extends('layouts.app')

@section('title', 'Edit User')

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
<style>
    .cc{
        background-color: rgb(51, 255, 0) !important;
    }
</style>
@section('content')
    <div class="col-12">
        <h1>Edit Project</h1>

        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Update Project Information
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('project.update', $project->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" placeholder="Name">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <input type="text" class="form-control" name="description" value="{{ old('description', $user->description) }}" placeholder="description">
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button class="btn btn-primary px-5 cc"><i class="fas fa-save"></i> Update</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">Cancel</a>
                </form>

            </div>
        </div>
    </div>
@endsection
