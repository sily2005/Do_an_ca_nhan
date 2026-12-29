<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng ký tài khoản — Nihongo N5 AI</title>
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
                        <span>BẮT ĐẦU HÀNH TRÌNH N5</span>
                    </div>
                    <h1 class="mt-6 text-3xl font-bold leading-tight tracking-tight">
                        Tham gia Nihongo N5 AI
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-indigo-100/90">
                        Đăng ký tài khoản học viên miễn phí để mở khóa toàn bộ kho từ vựng, ngữ pháp 25 bài Minna no Nihongo và đề thi thử JLPT N5.
                    </p>
                </div>

                <div class="relative space-y-3 text-xs text-indigo-100/90">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">✓</span>
                        <span>Lưu trữ từ vựng yêu thích theo từng bài</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">✓</span>
                        <span>Sinh bộ câu hỏi AI mới không trùng lặp</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">✓</span>
                        <span>Theo dõi lịch sử điểm thi thử JLPT N5</span>
                    </div>
                </div>
            </div>

            <!-- Cột form đăng ký bên phải -->
            <div class="p-8 sm:p-10 lg:col-span-7 lg:p-12">
                <div class="mb-7">
                    <div class="mb-3 flex items-center gap-2 lg:hidden">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-lg text-white">🌸</span>
                        <span class="text-lg font-bold text-indigo-700">Nihongo N5 AI</span>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">Đăng ký tài khoản Học viên</h2>
                    <p class="mt-1.5 text-sm text-slate-500">
                        Điền thông tin bên dưới để tạo tài khoản học tập mới.
                    </p>
                </div>

                <x-flash-messages />

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">
                            Họ và tên
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Nguyễn Văn A"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-rose-400 focus:border-rose-500 focus:ring-rose-500 @enderror"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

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
                            autocomplete="username"
                            placeholder="hocvien@example.com"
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
                            autocomplete="new-password"
                            placeholder="Tối thiểu 8 ký tự"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-500 @enderror"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
                            Xác nhận mật khẩu
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Nhập lại mật khẩu"
                            class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <button
                        type="submit"
                        class="mt-2 flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Đăng ký tài khoản
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Đã có tài khoản?
                    <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                        Đăng nhập ngay
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
