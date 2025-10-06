@extends('layouts.app')

@section('title', 'Edit Supervisor')

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
<style>
    .cc {
        background-color: rgb(51, 255, 0) !important;
    }
</style>
@section('content')
    <div class="col-12">
        <h1>Edit Supervisor</h1>

        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        Update Supervisor Information
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('supervisor.update', $supervisor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}"
                            placeholder="Name">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="department">Department</label>
                        <select class="form-control" name="department_id" id="department" required>
                            <option value="" disabled selected>-- Select Department --</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>


                    <button class="btn btn-primary px-5 cc"><i class="fas fa-save"></i> Update</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">Cancel</a>
                </form>

            </div>
        </div>
    </div>
@endsection
