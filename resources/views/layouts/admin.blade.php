<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị viên — Nihongo N5 AI')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=be-vietnam-pro:400,500,600,700|noto-sans-jp:400,500,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased" style="font-family: 'Be Vietnam Pro', sans-serif;">
    <!-- Mobile Sidebar Backdrop -->
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"
    ></div>

    <!-- Fixed Left Sidebar -->
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 text-slate-100 transition-transform duration-200 lg:translate-x-0"
    >
        <!-- Brand -->
        <div class="flex h-16 items-center justify-between border-b border-slate-800 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-base text-white shadow-sm">
                    🛡️
                </span>
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-white">Nihongo N5 AI</span>
                    <span class="block text-[11px] font-medium text-indigo-300">Hệ thống Quản trị</span>
                </div>
            </a>
            <button
                type="button"
                @click="sidebarOpen = false"
                class="rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
                aria-label="Đóng menu"
            >
                ✕
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 space-y-1.5 overflow-y-auto px-3 py-5" aria-label="Menu quản trị">
            <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                Tổng quan &amp; Quản lý
            </p>

            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <span>📊</span>
                <span>Dashboard Thống kê</span>
            </a>

            <a
                href="{{ route('admin.users.index') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <span>👨‍🎓</span>
                <span>Quản lý Học viên</span>
            </a>

            <a
                href="{{ route('admin.lessons.index') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.lessons.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <span>📚</span>
                <span>Quản lý 25 Bài học</span>
            </a>

            <a
                href="{{ route('admin.exams.index') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.exams.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <span>📝</span>
                <span>Đề thi thử JLPT N5</span>
            </a>
        </nav>

        <!-- Quick Switch & Logout -->
        <div class="space-y-2 border-t border-slate-800 p-4">
            <div class="rounded-xl bg-slate-800/80 px-3 py-2.5">
                <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-[11px] text-slate-400">{{ auth()->user()->email }}</p>
            </div>

            <a
                href="{{ route('home') }}"
                class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-700 hover:text-white"
            >
                <span>🌸</span>
                <span>Trang học viên</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600/90 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-600"
                >
                    <span>Đăng xuất</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex min-h-screen flex-col lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                    aria-label="Mở menu quản trị"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <h1 class="text-base font-bold text-slate-900 sm:text-lg">
                    @yield('page-title', 'Trang Quản trị viên')
                </h1>
            </div>

            <div class="flex items-center gap-2">
                <span class="hidden rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200 sm:inline-flex">
                    Quản trị viên
                </span>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <x-flash-messages />

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                    <p class="font-bold">Vui lòng kiểm tra lại dữ liệu nhập:</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
