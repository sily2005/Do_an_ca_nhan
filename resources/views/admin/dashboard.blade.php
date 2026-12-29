@extends('layouts.admin')

@section('title', 'Dashboard Thống kê — Nihongo N5 AI')
@section('page-title', 'Trang Quản trị viên • Dashboard Thống kê')

@section('content')
<div class="space-y-6">
    <!-- Banner chào mừng -->
    <div class="rounded-3xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-slate-900 p-6 text-white shadow-sm sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-indigo-100">
                    Báo cáo tổng hợp theo thời gian thực
                </span>
                <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">
                    Xin chào, {{ auth()->user()->name }}!
                </h2>
                <p class="mt-1 text-sm text-indigo-100/90">
                    Theo dõi tình hình học viên, kho học liệu 25 bài Minna no Nihongo và kết quả thi thử JLPT N5.
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <a
                    href="{{ route('admin.lessons.index') }}"
                    class="rounded-xl bg-white/15 px-4 py-2 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/25"
                >
                    📚 Quản lý 25 bài
                </a>
                <a
                    href="{{ route('admin.exams.create') }}"
                    class="rounded-xl bg-white px-4 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50"
                >
                    ✨ Tạo đề thi N5 mới
                </a>
            </div>
        </div>
    </div>

    <!-- 3 Thẻ chỉ số tổng quan (KPI Cards) -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <!-- KPI 1: Tổng số học viên -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tổng số học viên</span>
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-50 text-lg text-indigo-600">
                    👨‍🎓
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalUsers) }}</p>
            <p class="mt-1.5 text-xs text-slate-500">
                Tài khoản người học (<code class="rounded bg-slate-100 px-1 py-0.5 text-slate-700">role = user</code>)
            </p>
        </div>

        <!-- KPI 2: Tổng số học liệu -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tổng số học liệu</span>
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-50 text-lg text-emerald-600">
                    📖
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalMaterials) }}</p>
            <p class="mt-1.5 text-xs text-slate-500">
                <span class="font-semibold text-slate-700">{{ number_format($vocabCount) }}</span> từ vựng &amp;
                <span class="font-semibold text-slate-700">{{ number_format($grammarCount) }}</span> mẫu ngữ pháp
            </p>
        </div>

        <!-- KPI 3: Tổng số đề thi thử N5 -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tổng số đề thi thử N5</span>
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-50 text-lg text-amber-600">
                    📝
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalExams) }}</p>
            <p class="mt-1.5 text-xs text-slate-500">
                Tổng lượt đã thi: <span class="font-semibold text-slate-700">{{ number_format($totalAttempts) }}</span> lượt
            </p>
        </div>
    </div>

    <!-- 2 Biểu đồ Chart.js -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Biểu đồ cột: Lượt làm bài theo từng đề thi thử N5 -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 lg:col-span-7">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Số lượt làm bài theo từng đề thi thử N5</h3>
                    <p class="text-xs text-slate-500">Thống kê lượt nộp bài thực tế trên từng bộ đề trong MySQL</p>
                </div>
                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">Bar Chart</span>
            </div>

            @if (empty($examLabels))
                <div class="flex h-72 items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 text-sm text-slate-500">
                    Chưa có đề thi thử N5 nào trong hệ thống.
                </div>
            @else
                <div class="relative h-72">
                    <canvas id="examAttemptsChart"></canvas>
                </div>
            @endif
        </div>

        <!-- Biểu đồ tròn: Tỷ lệ Đạt % vs Chưa đạt % (Linh động theo đề thi) -->
        <div
            x-data="doughnutStats({
                dashboardUrl: @js(route('admin.dashboard')),
                selectedExamId: @js($selectedExamId ? (string) $selectedExamId : ''),
                initialStats: {
                    exam_title: @js($selectedExamTitle),
                    total_attempts: {{ $filteredAttempts }},
                    passed_count: {{ $passedCount }},
                    failed_count: {{ $failedCount }},
                    pass_rate: {{ $passRate }},
                    fail_rate: {{ $failRate }},
                    average_score: {{ $averageScore }},
                }
            })"
            class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 lg:col-span-5"
        >
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tỷ lệ kết quả thi thử N5</h3>
                    <p class="text-xs text-slate-500" x-text="`Phân bổ Đạt / Chưa đạt • ${stats.exam_title}`"></p>
                </div>

                <div class="shrink-0 sm:max-w-[210px]">
                    <label for="dashboard_exam_filter" class="sr-only">Lọc theo đề thi thử N5</label>
                    <select
                        id="dashboard_exam_filter"
                        name="exam_id"
                        x-model="selectedExamId"
                        @change="fetchExamStats()"
                        :disabled="loading"
                        class="w-full rounded-xl border-slate-200 bg-slate-50 py-1.5 pl-3 pr-8 text-xs font-semibold text-slate-700 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 disabled:opacity-60"
                    >
                        <option value="">Tất cả đề thi N5</option>
                        @foreach ($exams as $examItem)
                            <option value="{{ $examItem->id }}" @selected($selectedExamId === $examItem->id)>
                                {{ $examItem->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div x-show="stats.total_attempts === 0" x-cloak class="flex h-56 flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 text-center">
                <p class="text-sm font-semibold text-slate-600">Chưa có lượt thi nào được ghi nhận</p>
                <p class="mt-1 text-xs text-slate-400">Biểu đồ tỷ lệ Đạt / Chưa đạt sẽ tự động hiển thị khi học viên nộp bài thi.</p>
            </div>

            <div x-show="stats.total_attempts > 0" class="relative mx-auto h-56 max-w-[260px]">
                <canvas id="passRateChart"></canvas>
            </div>

            <!-- Tổng lượt thi & Điểm trung bình -->
            <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                <div class="rounded-2xl bg-indigo-50/70 px-3 py-2.5">
                    <p class="text-xs font-semibold text-indigo-700">Tổng số lượt thi</p>
                    <p class="mt-0.5 text-lg font-bold text-indigo-900">
                        <span x-text="stats.total_attempts"></span>
                        <span class="text-xs font-medium">lượt</span>
                    </p>
                </div>
                <div class="rounded-2xl bg-slate-100 px-3 py-2.5">
                    <p class="text-xs font-semibold text-slate-600">Điểm trung bình</p>
                    <p class="mt-0.5 text-lg font-bold text-slate-900">
                        <span x-text="stats.average_score"></span><span class="text-xs font-medium text-slate-500">/100</span>
                    </p>
                </div>
            </div>

            <!-- Tỷ lệ Đạt vs Chưa đạt -->
            <div class="mt-3 grid grid-cols-2 gap-3 text-center">
                <div class="rounded-2xl bg-emerald-50 px-3 py-2.5">
                    <p class="text-xs font-semibold text-emerald-700">Tỷ lệ Đạt</p>
                    <p class="mt-0.5 text-lg font-bold text-emerald-800">
                        <span x-text="`${stats.pass_rate}%`"></span>
                        <span class="text-xs font-medium" x-text="`(${stats.passed_count})`"></span>
                    </p>
                </div>
                <div class="rounded-2xl bg-rose-50 px-3 py-2.5">
                    <p class="text-xs font-semibold text-rose-700">Chưa đạt</p>
                    <p class="mt-0.5 text-lg font-bold text-rose-800">
                        <span x-text="`${stats.fail_rate}%`"></span>
                        <span class="text-xs font-medium" x-text="`(${stats.failed_count})`"></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    window.passRateChartInstance = null;

    function doughnutStats(config) {
        return {
            dashboardUrl: config.dashboardUrl,
            selectedExamId: config.selectedExamId || '',
            stats: config.initialStats,
            loading: false,

            init() {
                this.$nextTick(() => {
                    this.renderOrUpdateChart();
                });
            },

            renderOrUpdateChart() {
                if (typeof Chart === 'undefined') {
                    return;
                }

                const canvas = document.getElementById('passRateChart');
                if (!canvas) {
                    return;
                }

                if (window.passRateChartInstance) {
                    window.passRateChartInstance.data.datasets[0].data = [
                        this.stats.pass_rate,
                        this.stats.fail_rate,
                    ];
                    window.passRateChartInstance.update();
                    return;
                }

                window.passRateChartInstance = new Chart(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['Đạt (%)', 'Chưa đạt (%)'],
                        datasets: [{
                            data: [this.stats.pass_rate, this.stats.fail_rate],
                            backgroundColor: ['rgb(16, 185, 129)', 'rgb(244, 63, 94)'],
                            borderWidth: 0,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { usePointStyle: true, padding: 16 },
                            },
                        },
                    },
                });
            },

            async fetchExamStats() {
                this.loading = true;
                const targetUrl = this.selectedExamId
                    ? `${this.dashboardUrl}?exam_id=${encodeURIComponent(this.selectedExamId)}`
                    : this.dashboardUrl;

                window.history.replaceState({}, '', targetUrl);

                try {
                    const response = await fetch(targetUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    this.stats = data;
                    this.$nextTick(() => {
                        this.renderOrUpdateChart();
                    });
                } catch (error) {
                    console.error(error);
                } finally {
                    this.loading = false;
                }
            },
        };
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof Chart === 'undefined') {
            return;
        }

        const attemptsCanvas = document.getElementById('examAttemptsChart');
        if (attemptsCanvas) {
            new Chart(attemptsCanvas, {
                type: 'bar',
                data: {
                    labels: @json($examLabels, JSON_UNESCAPED_UNICODE),
                    datasets: [{
                        label: 'Số lượt làm bài',
                        data: @json($examAttemptCounts),
                        backgroundColor: 'rgba(79, 70, 229, 0.85)',
                        borderColor: 'rgb(67, 56, 202)',
                        borderWidth: 1,
                        borderRadius: 10,
                        maxBarThickness: 48,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: 'rgba(148, 163, 184, 0.15)' },
                        },
                        x: {
                            grid: { display: false },
                        },
                    },
                },
            });
        }
    });
</script>
@endpush
