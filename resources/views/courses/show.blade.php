@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto max-w-4xl">

    <!-- Page Introduction -->
    <div class="mb-6">
        <p class="text-sm text-slate-500">
            View detailed information about this course.
        </p>
    </div>

    <!-- Course Details Card -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <!-- Card Header -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 px-6 py-5 md:px-8">
            <div>
                <p class="text-sm font-medium text-slate-500">Course Information</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">
                    {{ $course->name }}
                </h2>
            </div>

            @if($course->is_active)
                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                    Active
                </span>
            @else
                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                    Inactive
                </span>
            @endif
        </div>

        <!-- Card Body -->
        <div class="p-6 md:p-8">

            <!-- Description -->
            <div class="mb-8">
                <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">
                    Description
                </h3>

                <p class="text-sm leading-7 text-slate-700">
                    {{ $course->description ?? 'No description provided' }}
                </p>
            </div>

            <!-- Course Information Grid -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <!-- Duration -->
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25A2.25 2.25 0 0 1 18.75 21H5.25A2.25 2.25 0 0 1 3 18.75Z" />
                        </svg>
                    </div>

                    <p class="text-sm text-slate-500">Duration</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">
                        {{ $course->duration }}
                        <span class="text-sm font-medium text-slate-500">weeks</span>
                    </p>
                </div>

                <!-- Fee -->
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-3.5c.5.65 1.55 1.1 3 1.1 1.66 0 3-.8 3-1.8s-1.34-1.8-3-1.8-3-.8-3-1.8 1.34-1.8 3-1.8c1.45 0 2.5.45 3 1.1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>

                    <p class="text-sm text-slate-500">Course Fee</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">
                        {{ number_format((float) $course->fee, 2) }}
                    </p>
                </div>

                <!-- Difficulty -->
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7.5 15l3-3 3 2 5-6" />
                        </svg>
                    </div>

                    <p class="text-sm text-slate-500">Difficulty Level</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

            </div>

            <!-- Additional Information -->
            <div class="mt-8 rounded-lg border border-slate-200 p-5">
                <h3 class="mb-4 text-sm font-semibold text-slate-800">
                    Additional Information
                </h3>

                <div class="flex items-center justify-between border-b border-slate-100 py-3">
                    <span class="text-sm text-slate-500">Course Status</span>

                    @if($course->is_active)
                        <span class="text-sm font-semibold text-green-600">Active</span>
                    @else
                        <span class="text-sm font-semibold text-red-600">Inactive</span>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-6">

                <a href="{{ route('courses.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Back to Courses
                </a>

                <a href="{{ route('courses.edit', $course) }}"
                   class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Edit Course
                </a>

            </div>

        </div>
    </div>

</div>

@endsection
