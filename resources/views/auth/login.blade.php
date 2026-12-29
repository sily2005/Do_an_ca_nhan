<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập — Nihongo N5 AI</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=be-vietnam-pro:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-rose-50/40 to-indigo-50 font-sans text-slate-800 antialiased" style="font-family: 'Be Vietnam Pro', sans-serif;">
    <div class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200/80 lg:grid-cols-12">
            <!-- Cột giới thiệu bên trái -->
            <div class="relative hidden flex-col justify-between bg-gradient-to-br from-indigo-700 via-indigo-800 to-slate-900 p-10 text-white lg:col-span-5 lg:flex">
                <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full bg-rose-500/20 blur-2xl"></div>
                <div class="absolute -bottom-16 -left-10 h-56 w-56 rounded-full bg-indigo-400/20 blur-2xl"></div>

                <div class="relative">
                    <div class="inline-flex items-center gap-2.5 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-rose-200 backdrop-blur">
                        <span>🌸</span>
                        <span>NHẬT NGỮ SƠ CẤP JLPT N5</span>
                    </div>
                    <h1 class="mt-6 text-3xl font-bold leading-tight tracking-tight">
                        Nihongo N5 AI
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-indigo-100/90">
                        Nền tảng học tiếng Nhật sơ cấp bám sát 25 bài Minna no Nihongo, tích hợp AI sinh đề luyện tập động và giải thích chi tiết từng đáp án.
                    </p>
                </div>

                <div class="relative space-y-4">
                    <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm">
                        <p class="text-sm font-semibold text-white">25 Bài học Minna no Nihongo</p>
                        <p class="mt-1 text-xs text-indigo-100/80">Hơn 980 từ vựng kèm Hán Việt, 81 mẫu ngữ pháp và thẻ Flashcard tương tác.</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm">
                        <p class="text-sm font-semibold text-white">Luyện tập &amp; Thi thử cùng AI</p>
                        <p class="mt-1 text-xs text-indigo-100/80">Câu hỏi trắc nghiệm đa dạng 7 dạng Mondai JLPT N5 với phân tích chuyên sâu.</p>
                    </div>
                </div>
            </div>

            <!-- Cột form đăng nhập bên phải -->
            <div class="p-8 sm:p-10 lg:col-span-7 lg:p-12">
                <div class="mb-7">
                    <div class="mb-3 flex items-center gap-2 lg:hidden">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-lg text-white">🌸</span>
                        <span class="text-lg font-bold text-indigo-700">Nihongo N5 AI</span>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">Đăng nhập hệ thống</h2>
                    <p class="mt-1.5 text-sm text-slate-500">
                        Chào mừng bạn quay trở lại! Vui lòng đăng nhập để tiếp tục học tập.
                    </p>
                </div>

                <x-flash-messages />

                <form method="POST" action="{{ route('login') }}" class="space-y-5" id="login-form">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">
                            Địa chỉ Email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nhapemail@example.com"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-500 @enderror"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Mật khẩu
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-500 @enderror"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember" class="inline-flex items-center gap-2 text-sm text-slate-600">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                            >
                            <span>Ghi nhớ đăng nhập</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Đăng nhập
                    </button>
                </form>

                <!-- 2 nút điền nhanh tài khoản kiểm thử -->
                <div class="mt-7 rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Hỗ trợ kiểm thử nhanh
                    </p>
                    <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <button
                            type="button"
                            onclick="fillCredentials('admin@gmail.com', '12345678')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-indigo-200 bg-white px-3.5 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50"
                        >
                            <span>🛡️</span>
                            <span>Điền tài khoản Admin</span>
                        </button>
                        <button
                            type="button"
                            onclick="fillCredentials('user@gmail.com', '12345678')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-3.5 py-2 text-xs font-semibold text-emerald-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50"
                        >
                            <span>🎓</span>
                            <span>Điền tài khoản Học viên</span>
                        </button>
                    </div>
                </div>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Chưa có tài khoản học viên?
                    <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                        Đăng ký ngay
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
