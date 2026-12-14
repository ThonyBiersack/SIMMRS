@extends('layouts.app')

@section('title', 'Login — SIMMRS')

@section('content')
    <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-8">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Sign in to SIMMRS</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">Enter your credentials to continue.</p>
        </div>

        <form method="POST" action="/login" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="username" class="text-sm font-medium text-gray-700 dark:text-zinc-300">
                    Username
                </label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="e.g. dr.andi"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-sky-500 focus:outline-2 focus:outline-sky-500/30 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:placeholder:text-zinc-500 @error('username') border-rose-500 dark:border-rose-500 @enderror"
                >
                @error('username')
                    <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-sm font-medium text-gray-700 dark:text-zinc-300">
                    Password
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-sky-500 focus:outline-2 focus:outline-sky-500/30 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:placeholder:text-zinc-500 @error('password') border-rose-500 dark:border-rose-500 @enderror"
                >
                @error('password')
                    <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-zinc-400">
                <input
                    type="checkbox"
                    name="remember"
                    class="size-4 rounded border-gray-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-950"
                >
                Remember me
            </label>

            <button
                type="submit"
                class="mt-2 w-full cursor-pointer rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-800 focus:outline-2 focus:outline-offset-2 focus:outline-gray-900 dark:bg-white dark:text-gray-900 dark:hover:bg-zinc-200 dark:focus:outline-white"
            >
                Sign in
            </button>
            <a href="/regist" class="text-center text-sm font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400 dark:hover:text-sky-300">
                Belum punya akun? Daftar di sini
            </a>
        </form>
    </div>
@endsection
