<x-layouts.app title="Log in">
    <x-page-header title="Log in" description="Sign in to see your tasks" />

    <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />

            <div class="mb-5">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-brand-500 focus:ring-brand-500" @checked(old('remember'))>
                    <span>Remember me</span>
                </label>
            </div>

            <x-button type="submit">Log in</x-button>
            <a href="{{ route('register') }}" class="ml-2 inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">Create an account</a>
        </form>
    </div>
</x-layouts.app>
