@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <p class="text-sm text-slate-500">
            Update your course information and settings.
        </p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">

                <!-- Course Name -->
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                        Course Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $course->name) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        placeholder="Enter course name"
                    >

                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        placeholder="Describe the course..."
                    >{{ old('description', $course->description) }}</textarea>

                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Duration and Fee -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <label for="duration" class="mb-2 block text-sm font-semibold text-slate-700">
                            Duration (weeks)
                        </label>

                        <input
                            type="number"
                            id="duration"
                            name="duration"
                            value="{{ old('duration', $course->duration) }}"
                            min="1"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >

                        @error('duration')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="fee" class="mb-2 block text-sm font-semibold text-slate-700">
                            Course Fee
                        </label>

                        <input
                            type="number"
                            id="fee"
                            name="fee"
                            value="{{ old('fee', $course->fee) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >

                        @error('fee')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Difficulty -->
                <div>
                    <label for="difficulty" class="mb-2 block text-sm font-semibold text-slate-700">
                        Difficulty Level
                    </label>

                    <select
                        id="difficulty"
                        name="difficulty"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="Easy" @selected(old('difficulty', $course->difficulty) == 'Easy')>
                            Easy
                        </option>

                        <option value="Medium" @selected(old('difficulty', $course->difficulty) == 'Medium')>
                            Medium
                        </option>

                        <option value="Hard" @selected(old('difficulty', $course->difficulty) == 'Hard')>
                            Hard
                        </option>
                    </select>

                    @error('difficulty')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Active Status -->
                <div class="rounded-lg bg-slate-50 p-4">
                    <input type="hidden" name="is_active" value="0">

                    <label class="flex cursor-pointer items-center gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $course->is_active))
                            class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                        >

                        <span>
                            <span class="block text-sm font-semibold text-slate-700">
                                Active Course
                            </span>
                            <span class="text-xs text-slate-500">
                                Make this course available to students.
                            </span>
                        </span>
                    </label>
                </div>

            </div>

            <!-- Buttons -->
            <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 pt-6">

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Update Course
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
