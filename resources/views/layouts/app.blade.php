<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nihongo N5 AI — Học tiếng Nhật sơ cấp')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=be-vietnam-pro:400,500,600,700|noto-sans-jp:400,500,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased" style="font-family: 'Be Vietnam Pro', sans-serif;">
    @php
        $starredNavCount = auth()->check() ? auth()->user()->starredVocabularies()->count() : 0;
    @endphp

    <header
        x-data="{ mobileOpen: false, starredCount: {{ $starredNavCount }} }"
        @starred-count-updated.window="starredCount = $event.detail.count"
        class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur"
    >
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <!-- Logo -->
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-base text-white shadow-sm">
                        🌸
                    </span>
                    <div class="leading-tight">
                        <span class="block text-base font-bold tracking-tight text-slate-900">Nihongo N5 AI</span>
                        <span class="hidden text-[11px] font-medium text-slate-400 sm:block">Minna no Nihongo I</span>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden items-center gap-1 md:flex" aria-label="Điều hướng chính">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('home', 'lessons.show') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <span>📚</span>
                        <span>Lộ trình 25 bài</span>
                    </a>

                    <a
                        href="{{ route('alphabet') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('alphabet') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <span>あ</span>
                        <span>Bảng chữ cái</span>
                    </a>

                    <a
                        href="{{ route('vocabularies.starred') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('vocabularies.starred') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <span class="text-amber-500">★</span>
                        <span>Từ vựng chưa nhớ</span>
                        <span
                            x-show="starredCount > 0"
                            x-text="starredCount"
                            class="ml-0.5 inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-amber-100 px-1.5 py-0.5 text-[11px] font-bold text-amber-800"
                        ></span>
                    </a>

                    <a
                        href="{{ route('exams.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs('exams.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <span>📝</span>
                        <span>Thi thử JLPT N5</span>
                    </a>
                </nav>
            </div>

            <!-- User & Logout -->
            <div class="hidden items-center gap-3 md:flex">
                @if (auth()->user()->isAdmin())
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="rounded-xl border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                    >
                        Quản trị viên
                    </a>
                @endif

                <a
                    href="{{ route('profile.show') }}"
                    title="Hồ sơ cá nhân &amp; Tiến độ học tập"
                    class="flex items-center gap-2 rounded-xl border px-3 py-1.5 transition {{ request()->routeIs('profile.*') ? 'border-indigo-300 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-indigo-300 hover:bg-indigo-50/70' }}"
                >
                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-600 text-xs font-bold text-white">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="max-w-[140px] truncate text-xs font-semibold">
                        {{ auth()->user()->name }}
                    </span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
                    >
                        Đăng xuất
                    </button>
                </form>
            </div>

            <!-- Mobile menu button -->
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 md:hidden"
                aria-label="Mở menu"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-cloak class="border-t border-slate-200 bg-white px-4 py-3 md:hidden">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('home', 'lessons.show') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                    📚 Lộ trình 25 bài
                </a>
                <a href="{{ route('alphabet') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('alphabet') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                    あ Bảng chữ cái (Hiragana &amp; Katakana)
                </a>
                <a href="{{ route('vocabularies.starred') }}" class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('vocabularies.starred') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                    <span>★ Từ vựng chưa nhớ</span>
                    <span x-show="starredCount > 0" x-text="starredCount" class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800"></span>
                </a>
                <a href="{{ route('exams.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('exams.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                    📝 Thi thử JLPT N5
                </a>
            </div>

            <div class="mt-3 flex items-center justify-between border-t border-slate-200 pt-3">
                <a href="{{ route('profile.show') }}" class="text-xs font-semibold text-indigo-700 hover:underline">
                    👤 {{ auth()->user()->name }}
                </a>
                <div class="flex items-center gap-2">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-indigo-50 px-2.5 py-1.5 text-xs font-semibold text-indigo-700">
                            Quản trị
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <x-flash-messages />
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
