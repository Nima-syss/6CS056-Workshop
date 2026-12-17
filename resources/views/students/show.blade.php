
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Page Heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">
                Student Profile
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                View and manage student information.
            </p>
        </div>

        <a href="{{ route('students.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
            &larr; Back to Students
        </a>
    </div>


    {{-- Student Profile Card --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Profile Header --}}
        <div class="bg-slate-900 px-6 py-8 sm:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-blue-100 text-3xl font-bold text-blue-700 ring-4 ring-white/10">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-300">
                        Student Profile
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-white">
                        {{ $student->name }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-300 break-all">
                        {{ $student->email }}
                    </p>
                </div>

            </div>
        </div>


        {{-- Student Information --}}
        <div class="px-6 py-8 sm:px-8">

            <div class="mb-6">
                <h4 class="text-lg font-semibold text-slate-900">
                    Personal Information
                </h4>
                <p class="mt-1 text-sm text-slate-500">
                    Student's registered details.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                {{-- Full Name --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Full Name
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-900">
                        {{ $student->name }}
                    </p>
                </div>

                {{-- Email --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Email Address
                    </p>
                    <p class="mt-2 break-all text-base font-semibold text-slate-900">
                        {{ $student->email }}
                    </p>
                </div>

                {{-- Phone --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Phone Number
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-900">
                        {{ $student->phone ?: 'Not provided' }}
                    </p>
                </div>

                {{-- Date of Birth --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Date of Birth
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-900">
                        {{ $student->date_of_birth ?: 'Not provided' }}
                    </p>
                </div>

                {{-- Address --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 sm:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Residential Address
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-900">
                        {{ $student->address ?: 'Not provided' }}
                    </p>
                </div>

            </div>
        </div>


        {{-- Footer Actions --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-5 sm:flex-row sm:justify-end sm:px-8">

            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                Back to Students
            </a>

            <a href="{{ route('students.edit', $student->id) }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                Edit Student &rarr;
            </a>

        </div>

    </div>
</div>

@endsection

