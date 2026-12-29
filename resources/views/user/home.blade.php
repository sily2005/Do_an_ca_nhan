<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Trang chủ Học viên — Nihongo N5 AI</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=be-vietnam-pro:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased" style="font-family: 'Be Vietnam Pro', sans-serif;">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg text-white shadow-sm">🌸</span>
                <div>
                    <p class="text-base font-bold text-slate-900">Nihongo N5 AI</p>
                    <p class="text-xs text-slate-500">Không gian học tiếng Nhật sơ cấp</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if (auth()->user()->isAdmin())
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="rounded-xl border border-indigo-200 bg-indigo-50 px-3.5 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                    >
                        Trang Quản trị viên
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2"
                    >
                        Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <x-flash-messages />

        <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Tài khoản đang hoạt động
                    </span>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl">
                        Xin chào, {{ auth()->user()->name }}! 👋
                    </h1>
                    <p class="mt-2 text-sm text-slate-600">
                        Chào mừng bạn đã đăng nhập vào hệ thống học tiếng Nhật sơ cấp <span class="font-semibold text-indigo-600">Nihongo N5 AI</span>.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Thông tin phiên đăng nhập</p>
                    <p class="mt-1.5 font-medium text-slate-700">Email: <span class="font-semibold text-slate-900">{{ auth()->user()->email }}</span></p>
                    <p class="mt-1 font-medium text-slate-700">
                        Vai trò:
                        <span class="inline-flex items-center rounded-lg bg-indigo-100 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                            {{ auth()->user()->role === 'admin' ? 'Quản trị viên (admin)' : 'Học viên (user)' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
