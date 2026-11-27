@extends('layouts.app')

@section('content')
    <main class="flex min-h-screen items-center justify-center bg-gray-50 px-4 py-12">
        <section class="w-full max-w-md rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-200">
            <header class="mb-8 text-center">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                    Confirm your password
                </h1>

                <p class="mt-2 text-sm leading-6 text-gray-600">
                    This is a protected area. Please confirm your current password before continuing.
                </p>
            </header>

            <form method="POST" action="{{ url('/user/confirm-password') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-gray-700">
                        Current password
                    </label>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        autofocus
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                        placeholder="Enter your current password"
                    >

                    @error('password')
                        <p id="password-error" class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="flex w-full justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    Confirm password
                </button>
            </form>
        </section>
    </main>
@endsection
