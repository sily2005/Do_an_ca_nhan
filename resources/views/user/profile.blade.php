@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân & Tiến độ học tập — Nihongo N5 AI')

@section('content')
<div class="space-y-6">
    <!-- Banner Hồ sơ cá nhân -->
    <div class="rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-slate-900 p-6 text-white shadow-sm sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-2xl font-bold text-white ring-1 ring-white/25 backdrop-blur">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-indigo-100">
                            {{ $user->isAdmin() ? 'Quản trị viên' : 'Học viên JLPT N5' }}
                        </span>
                        <span class="text-xs text-indigo-200">
                            Tham gia từ {{ $user->created_at?->format('d/m/Y') }}
                        </span>
                    </div>
                    <h1 class="mt-1.5 text-2xl font-bold tracking-tight sm:text-3xl">
                        {{ $user->name }}
                    </h1>
                    <p class="mt-0.5 text-sm text-indigo-100/80">{{ $user->email }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a
                    href="{{ route('home') }}"
                    class="rounded-xl bg-white/15 px-4 py-2 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/25"
                >
                    📚 Tiếp tục học 25 bài
                </a>
                <a
                    href="{{ route('exams.index') }}"
                    class="rounded-xl bg-white px-4 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50"
                >
                    📝 Thi thử JLPT N5
                </a>
            </div>
        </div>
    </div>

    <!-- Thẻ thống kê thành tích cá nhân (5 KPI Cards) -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-4 lg:grid-cols-4">
        <!-- 1. Số từ vựng chưa nhớ (đã gắn sao) -->
        <a
            href="{{ route('vocabularies.starred') }}"
            class="group rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80 transition hover:ring-amber-300"
        >
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Chưa nhớ (★)</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-base text-amber-500">★</span>
            </div>
            <p class="mt-3 text-2xl font-bold text-slate-900 group-hover:text-amber-600">{{ number_format($starredCount) }}</p>
            <p class="mt-1 text-xs text-slate-500">Từ đã gắn sao ôn lại</p>
        </a>

        <!-- 2. Tổng số lượt thi thử JLPT N5 đã làm -->
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Lượt thi thử N5</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-base text-indigo-600">📝</span>
            </div>
            <p class="mt-3 text-2xl font-bold text-slate-900">{{ number_format($totalExamsTaken) }}</p>
            <p class="mt-1 text-xs text-slate-500">Tổng số lần nộp bài</p>
        </div>

        <!-- 3. Điểm thi cao nhất -->
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Điểm cao nhất</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-base text-sky-600">🏆</span>
            </div>
            <p class="mt-3 text-2xl font-bold text-indigo-700">
                {{ $highestScore }}<span class="text-sm font-medium text-slate-400">/100</span>
            </p>
            <p class="mt-1 text-xs text-slate-500">Thành tích tốt nhất</p>
        </div>

        <!-- 4. Tỷ lệ thi Đạt -->
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tỷ lệ thi Đạt</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-base text-emerald-600">🎯</span>
            </div>
            <p class="mt-3 text-2xl font-bold text-slate-900">{{ $passRate }}%</p>
            <p class="mt-1 text-xs text-slate-500">{{ $passedExamsCount }}/{{ $totalExamsTaken }} lần đạt chuẩn</p>
        </div>
    </div>

    <!-- Biểu đồ tiến bộ cá nhân (Line Chart) -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Biểu đồ tiến bộ cá nhân</h2>
                <p class="text-xs text-slate-500">
                    Theo dõi biến động điểm số (thang 100) qua các lần thi thử JLPT N5 gần nhất của bạn.
                </p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                Line Chart • {{ count($chartScores) }} lần gần nhất
            </span>
        </div>

        @if (empty($chartScores))
            <div class="flex h-64 flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 text-center">
                <p class="text-sm font-semibold text-slate-700">Bạn chưa có dữ liệu điểm thi thử JLPT N5</p>
                <p class="mt-1 text-xs text-slate-500">Hoàn thành bài thi thử đầu tiên để xem đường biểu đồ tiến bộ theo thời gian.</p>
                <a
                    href="{{ route('exams.index') }}"
                    class="mt-4 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700"
                >
                    Làm bài thi thử ngay
                </a>
            </div>
        @else
            <div class="relative h-72">
                <canvas id="personalProgressChart"></canvas>
            </div>
        @endif
    </div>

    <!-- Cập nhật thông tin & Đổi mật khẩu -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Form 1: Cập nhật tên hiển thị -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-bold text-slate-900">Cập nhật thông tin cá nhân</h2>
                <p class="mt-1 text-xs text-slate-500">Chỉnh sửa tên hiển thị của bạn trên hệ thống Nihongo N5 AI.</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Tên hiển thị *</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-50 @error('name') border-rose-400 @enderror"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Địa chỉ Email</label>
                    <input
                        id="email"
                        type="email"
                        value="{{ $user->email }}"
                        disabled
                        class="mt-1.5 block w-full cursor-not-allowed rounded-xl border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-500"
                    >
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        Lưu thông tin
                    </button>
                </div>
            </form>
        </div>

        <!-- Form 2: Đổi mật khẩu -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-bold text-slate-900">Đổi mật khẩu</h2>
                <p class="mt-1 text-xs text-slate-500">Sử dụng mật khẩu tối thiểu 8 ký tự để bảo vệ tài khoản học tập của bạn.</p>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-700">Mật khẩu hiện tại *</label>
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Nhập mật khẩu hiện tại"
                        class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-50 @error('current_password') border-rose-400 @enderror"
                    >
                    @error('current_password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Mật khẩu mới *</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Tối thiểu 8 ký tự"
                        class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-50 @error('password') border-rose-400 @enderror"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Xác nhận mật khẩu mới *</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Nhập lại mật khẩu mới"
                        class="mt-1.5 block w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-50"
                    >
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof Chart === 'undefined') {
            return;
        }

        const canvas = document.getElementById('personalProgressChart');
        if (!canvas) {
            return;
        }

        const examTitles = @json($chartExamTitles, JSON_UNESCAPED_UNICODE);

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: @json($chartLabels, JSON_UNESCAPED_UNICODE),
                datasets: [{
                    label: 'Điểm số (/100)',
                    data: @json($chartScores),
                    borderColor: 'rgb(79, 70, 229)',
                    backgroundColor: 'rgba(79, 70, 229, 0.12)',
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: 'rgb(79, 70, 229)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            afterLabel(context) {
                                const title = examTitles[context.dataIndex];
                                return title ? `Đề: ${title}` : '';
                            },
                        },
                    },
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 20 },
                        grid: { color: 'rgba(148, 163, 184, 0.15)' },
                    },
                    x: {
                        grid: { display: false },
                    },
                },
            },
        });
    });
</script>
@endpush
