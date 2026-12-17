@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Create a New Course</h2>
        <p class="mt-1 text-sm text-slate-500">
            Enter the course details below to add it to the system.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">
            <h3 class="font-semibold text-slate-900">Course Information</h3>
            <p class="mt-1 text-sm text-slate-500">
                Fields marked with * are required.
            </p>
        </div>

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-6 p-6">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                    Course Name *
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Web Development"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe what students will learn in this course..."
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <label for="duration" class="mb-2 block text-sm font-medium text-slate-700">
                        Duration (weeks) *
                    </label>

                    <input
                        type="number"
                        id="duration"
                        name="duration"
                        value="{{ old('duration') }}"
                        min="1"
                        placeholder="e.g. 12"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('duration')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fee" class="mb-2 block text-sm font-medium text-slate-700">
                        Course Fee *
                    </label>

                    <input
                        type="number"
                        id="fee"
                        name="fee"
                        value="{{ old('fee') }}"
                        min="0"
                        step="0.01"
                        placeholder="e.g. 15000"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('fee')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="difficulty" class="mb-2 block text-sm font-medium text-slate-700">
                    Difficulty Level *
                </label>

                <select
                    id="difficulty"
                    name="difficulty"
                    required
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Select difficulty</option>
                    <option value="Easy" @selected(old('difficulty') == 'Easy')>Easy</option>
                    <option value="Medium" @selected(old('difficulty') == 'Medium')>Medium</option>
                    <option value="Hard" @selected(old('difficulty') == 'Hard')>Hard</option>
                </select>

                @error('difficulty')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <label class="flex cursor-pointer items-start gap-3">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', true))
                        class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >

                    <span>
                        <span class="block text-sm font-semibold text-slate-800">
                            Active Course
                        </span>
                        <span class="mt-1 block text-xs text-slate-500">
                            Make this course available as an active course in the system.
                        </span>
                    </span>
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Save Course
                </button>

            </div>

        </form>
    </div>
</div>

@endsection
