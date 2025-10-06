@extends('layouts.app')

@section('title', 'Edit Group')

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
    <h1>Edit Group</h1>

    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head kt-portlet__head--lg">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">
                    Update Group Information
                </h3>
            </div>
        </div>
        <div class="kt-portlet__body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('group.update', $group->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Project</label>
                    <select class="form-control" name="project_id" required>
                        <option value="" disabled>-- Select Project --</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $group->project_id == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label>Supervisor</label>
                    <select class="form-control" name="supervisor_id" required>
                        <option value="" disabled>-- Select Supervisor --</option>
                        @foreach($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}" {{ $group->supervisor_id == $supervisor->id ? 'selected' : '' }}>
                                {{ $supervisor->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supervisor_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button class="btn btn-primary px-5 cc"><i class="fas fa-save"></i> Update</button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">Cancel</a>
            </form>

        </div>
    </div>
</div>
@endsection
