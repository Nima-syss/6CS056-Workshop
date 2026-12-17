@extends('layouts.app')

@section('title', 'All Courses')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Course Management</h2>
        <p class="mt-1 text-sm text-slate-500">
            Manage and monitor your training courses.
        </p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
        + Add New Course
    </a>
</div>

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 px-6 py-5">
        <h3 class="font-semibold text-slate-900">All Courses</h3>
        <p class="mt-1 text-sm text-slate-500">
            A list of courses available in the system.
        </p>
    </div>

    @if($courses->count())

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Course Name</th>
                        <th class="px-6 py-4">Duration</th>
                        <th class="px-6 py-4">Fee</th>
                        <th class="px-6 py-4">Difficulty</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($courses as $course)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-4 font-medium text-slate-500">
                                #{{ $course->id }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ $course->name }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ number_format((float) $course->fee, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                    {{ $course->difficulty }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if($course->is_active)
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="rounded-md bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="rounded-md bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('courses.destroy', $course) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this course?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-md bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-6 py-4">
            {{ $courses->links() }}
        </div>

    @else

        <div class="px-6 py-16 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-2xl">
                📚
            </div>

            <h3 class="font-semibold text-slate-900">No courses found</h3>

            <p class="mt-2 text-sm text-slate-500">
                No courses have been added yet.
            </p>

            <a href="{{ route('courses.create') }}"
               class="mt-5 inline-block rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Add Your First Course
            </a>
        </div>

    @endif

</div>

@endsection
