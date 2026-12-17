@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="flex min-h-[65vh] items-center justify-center">

    <div class="w-full max-w-md">

        <!-- Welcome Message -->
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-7 w-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM3 20.25a7.5 7.5 0 0 1 15 0" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-slate-900">
                Create Your Account
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Join the Training Institute Management Portal.
            </p>
        </div>

        <!-- Registration Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                    <p class="mb-2 text-sm font-semibold text-red-800">
                        Please correct the following errors:
                    </p>

                    <ul class="list-inside list-disc space-y-1 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="space-y-5">

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            autocomplete="email"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Minimum 8 characters"
                            autocomplete="new-password"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                </div>

                <!-- Register Button -->
                <button
                    type="submit"
                    class="mt-7 w-full rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Create Account
                </button>

            </form>

            <!-- Login Link -->
            <div class="mt-6 border-t border-slate-100 pt-6 text-center">
                <p class="text-sm text-slate-500">
                    Already have an account?

                    <a href="{{ route('login') }}"
                       class="font-semibold text-blue-600 hover:text-blue-700">
                        Sign in here
                    </a>
                </p>
            </div>

        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            Training Institute Management Portal
        </p>

    </div>

</div>

@endsection
