<aside class="w-full shrink-0 bg-slate-900 px-5 py-6 text-slate-100 md:min-h-screen md:w-64 md:px-6">
    <div class="mb-8 text-xl font-bold tracking-wide text-white">
        Task Manager
    </div>
    <nav class="flex flex-col gap-2">
        @auth
            <a href="{{ route('tasks.index') }}"
                class="block rounded-lg px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('tasks.index') ? 'bg-slate-800 text-white' : '' }}">
                Tasks
            </a>

            <a href="{{ route('tasks.create') }}"
                class="block rounded-lg px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('tasks.create') ? 'bg-slate-800 text-white' : '' }}">
                Create Task
            </a>

            <div class="mt-6 border-t border-slate-700 pt-5">
                <div class="text-sm text-slate-400">Logged in as</div>
                <div class="mt-3 text-lg font-semibold text-white">{{ auth()->user()->name }}</div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <x-button type="submit" variant="outline" class="w-full justify-start border-slate-700 bg-slate-800 text-slate-100 hover:bg-slate-700">Log out</x-button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="block rounded-lg px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('login') ? 'bg-slate-800 text-white' : '' }}">Log in</a>
            <a href="{{ route('register') }}" class="block rounded-lg px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('register') ? 'bg-slate-800 text-white' : '' }}">Register</a>
        @endguest
    </nav>
</aside>
