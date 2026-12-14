@extends('layouts.app')
@section('title', 'SIMMRS - Sign Up')

@section('content')
    <main class="w-full max-w-md">
        <div class="mb-8 flex items-center justify-center gap-3">
            <div class="flex size-12 items-center justify-center rounded-xl bg-teal-700 text-white shadow-lg shadow-teal-900/15">
                <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="none">
                    <path d="M12 3v18M3 12h18" stroke="currentColor" stroke-linecap="round" stroke-width="3" />
                </svg>
            </div>
            <div>
                <p class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">SIMMRS</p>
                <p class="text-sm text-slate-500 dark:text-slate-400">Manajemen Rumah Sakit</p>
            </div>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5 dark:border-neutral-800 dark:bg-neutral-900 sm:p-10">
            <header class="space-y-2">
                <p class="text-sm font-semibold text-teal-700 dark:text-teal-400">Portal staf</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Buat akun baru</h1>
                <p class="text-sm leading-6 text-slate-600 dark:text-slate-400">Daftar untuk mengakses sistem informasi rumah sakit.</p>
            </header>

            <form action="/regist" method="POST" class="mt-8 space-y-5">
                @csrf
                <!-- Form fields for registration will go here -->
                 <label for="username" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Username</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        autocomplete="username"
                        placeholder="Masukkan username"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 dark:border-neutral-700 dark:bg-neutral-950 dark:text-white dark:placeholder:text-neutral-500 dark:focus:border-teal-500"
                    >

                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="Masukkan email"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 dark:border-neutral-700 dark:bg-neutral-950 dark:text-white dark:placeholder:text-neutral-500 dark:focus:border-teal-500"
                    >

                    <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 dark:border-neutral-700 dark:bg-neutral-950 dark:text-white dark:placeholder:text-neutral-500 dark:focus:border-teal-500"
                    >

                    <button type="submit" class="w-full rounded-lg bg-teal-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-600/25">
                        Daftar
                    </button>

                    <a href="/" class="block text-center text-sm font-medium text-teal-700 hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300">
                        Sudah punya akun? Masuk di sini
                    </a>
                </form>
        </section>
    </main>
@endsection