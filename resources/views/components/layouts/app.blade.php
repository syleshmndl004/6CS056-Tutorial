<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Task Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="flex min-h-screen flex-col bg-slate-50 text-slate-800 md:flex-row">

        <x-navigation />

        <div class="min-w-0 flex-1">

            <header class="border-b border-slate-200 bg-white px-5 py-4 font-semibold sm:px-8">
                Task Management System
            </header>

            <main class="mx-auto w-full max-w-7xl p-5 sm:p-8">

                {{ $slot }}

            </main>

        </div>

    </div>

    @stack('scripts')

</body>

</html>
