<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute Management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

@auth
<div class="min-h-screen md:flex">

    <aside class="w-full bg-slate-900 text-white md:min-h-screen md:w-64 md:shrink-0">
        <div class="border-b border-slate-700 px-6 py-6">
            <a href="{{ route('courses.index') }}" class="text-xl font-bold">
                Training Institute
            </a>
            <p class="mt-1 text-xs text-slate-400">Management Portal</p>
        </div>

        <nav class="space-y-2 p-4">
            <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Main Menu
            </p>

            <a href="{{ route('courses.index') }}"
               class="block rounded-lg px-3 py-3 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                Courses
            </a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('students.index') }}"
                   class="block rounded-lg px-3 py-3 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    Students
                </a>
            @endif
        </nav>

        <div class="border-t border-slate-700 p-4">
            <p class="px-3 text-sm font-semibold">{{ auth()->user()->name }}</p>
            <p class="px-3 text-xs capitalize text-slate-400">{{ auth()->user()->role }}</p>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit"
                        class="w-full rounded-lg px-3 py-2 text-left text-sm text-slate-300 hover:bg-red-600 hover:text-white">
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="border-b border-slate-200 bg-white px-6 py-5 md:px-10">
            <div class="mx-auto max-w-7xl">
                <p class="text-sm text-slate-500">Training Institute / @yield('title')</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">
                    @yield('title', 'Dashboard')
                </h1>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-8 md:px-10">
            @if(session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@else
<div class="min-h-screen">
    <header class="border-b border-slate-200 bg-white px-6 py-5">
        <div class="mx-auto flex max-w-7xl items-center justify-between">
            <a href="{{ route('login') }}" class="text-xl font-bold text-slate-900">
                Training Institute
            </a>

            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('login') }}" class="text-slate-600 hover:text-blue-600">Login</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Register
                </a>
            </div>
        </div>
    </header>

    <main class="px-6 py-12">
        @yield('content')
    </main>
</div>
@endauth

</body>
</html>
