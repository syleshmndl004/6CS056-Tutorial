<x-layouts.app title="Register">
    <x-page-header title="Create an account" description="Register to manage your own tasks" />

    <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form.input label="Name" name="name" />
            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />
            <x-form.input label="Confirm Password" name="password_confirmation" type="password" />

            <x-button type="submit">Register</x-button>
            <a href="{{ route('login') }}" class="ml-2 inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">I already have an account</a>
        </form>
    </div>
</x-layouts.app>
