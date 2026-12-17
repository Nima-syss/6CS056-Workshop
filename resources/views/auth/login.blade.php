@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="flex min-h-[65vh] items-center justify-center">

    <div class="w-full max-w-md">

        <!-- Welcome Message -->
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-7 w-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-slate-900">
                Welcome Back
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Sign in to your Training Institute account.
            </p>
        </div>

        <!-- Login Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                    <p class="mb-2 text-sm font-semibold text-red-800">
                        Unable to log in
                    </p>

                    @foreach($errors->all() as $error)
                        <p class="text-sm text-red-700">
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="space-y-5">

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
                            required
                            autocomplete="email"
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
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="mt-7 w-full rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Sign In
                </button>

            </form>

            <!-- Register Link -->
            <div class="mt-6 border-t border-slate-100 pt-6 text-center">
                <p class="text-sm text-slate-500">
                    Don't have an account?

                    <a href="{{ route('register') }}"
                       class="font-semibold text-blue-600 hover:text-blue-700">
                        Create an account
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
