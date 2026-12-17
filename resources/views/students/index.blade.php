@extends('layouts.app')

@section('title', 'Student Management')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Student Management</h2>
        <p class="mt-1 text-sm text-slate-500">
            Manage student accounts and information.
        </p>
    </div>

    <a href="{{ route('students.create') }}"
       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
        + Add New Student
    </a>
</div>

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 px-6 py-5">
        <h3 class="font-semibold text-slate-900">All Students</h3>
        <p class="mt-1 text-sm text-slate-500">
            View and manage registered student accounts.
        </p>
    </div>

    @if($students->count())

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Student</th>
                        <th class="px-6 py-4">Email Address</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($students as $student)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-900">
                                            {{ $student->name }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            Student
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $student->email }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">

                                    <a href="{{ route('students.show', $student->id) }}"
                                       class="rounded-md bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                        View
                                    </a>

                                    <a href="{{ route('students.edit', $student->id) }}"
                                       class="rounded-md bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 transition hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('students.destroy', $student->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-md bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">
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
            {{ $students->links() }}
        </div>

    @else

        <div class="px-6 py-16 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-2xl">
                🎓
            </div>

            <h3 class="font-semibold text-slate-900">No students found</h3>

            <p class="mt-2 text-sm text-slate-500">
                No student accounts have been registered yet.
            </p>

            <a href="{{ route('students.create') }}"
               class="mt-5 inline-block rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                Add First Student
            </a>
        </div>

    @endif

</div>

@endsection
