
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<h2 class="mb-4">Add New Course</h2>

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Course Name</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name') }}" required>
        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"
                  rows="4" required>{{ old('description') }}</textarea>
        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Duration (weeks)</label>
        <input type="number" name="duration"
               class="form-control"
               value="{{ old('duration') }}" min="1" required>
        @error('duration')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Course Fee</label>
        <input type="number" name="fee"
               class="form-control"
               value="{{ old('fee') }}" min="0" step="0.01" required>
        @error('fee')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Difficulty</label>
        <select name="difficulty" class="form-select" required>
            <option value="">Select difficulty</option>
            <option value="Easy" @selected(old('difficulty') == 'Easy')>Easy</option>
            <option value="Medium" @selected(old('difficulty') == 'Medium')>Medium</option>
            <option value="Hard" @selected(old('difficulty') == 'Hard')>Hard</option>
        </select>
        @error('difficulty')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" value="1"
               class="form-check-input"
               @checked(old('is_active', true))>
        <label class="form-check-label">Active Course</label>
    </div>

    <button type="submit" class="btn btn-primary">Save Course</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
</form>

@endsection
