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
        <h1>Edit User</h1>

        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Update User Information
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('user.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" placeholder="Name">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="text" class="form-control" name="email" value="{{ old('email', $user->email) }}" placeholder="Email">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label>Password (Leave empty to keep current)</label>
                        <input type="password" class="form-control" name="password" placeholder="New Password">
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="role">Role</label>
                        <select class="form-control" name="role" id="role" required>
                            <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Student</option>
                            <option value="supervisor" {{ $user->role == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                        </select>
                        @error('role') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button class="btn btn-primary px-5 cc"><i class="fas fa-save"></i> Update</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">Cancel</a>
                </form>

            </div>
        </div>
    </div>
@endsection
