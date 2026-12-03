
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<h2 class="mb-4">Course Details</h2>

<div class="card">
    <div class="card-body">
        <h4>{{ $course->name }}</h4>

        <hr>

        <p><strong>Description:</strong></p>
        <p>{{ $course->description ?? 'No description provided' }}</p>

        <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>

        <p><strong>Fee:</strong>
            {{ number_format((float) $course->fee, 2) }}
        </p>

        <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>

        <p><strong>Status:</strong>
            {{ $course->is_active ? 'Active' : 'Inactive' }}
        </p>

        <a href="{{ route('courses.edit', $course) }}"
           class="btn btn-warning">Edit</a>

        <a href="{{ route('courses.index') }}"
           class="btn btn-secondary">Back</a>
    </div>
</div>

@endsection
