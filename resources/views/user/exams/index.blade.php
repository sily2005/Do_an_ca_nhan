@extends('layouts.app')

@section('title', 'Thi thử JLPT N5 — Nihongo N5 AI')

@section('content')
<div class="space-y-8">
    <!-- Banner đầu trang -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200">
                    <span>📝</span>
                    <span>Phòng thi trực tuyến chuẩn JLPT N5</span>
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Thi thử JLPT N5 &amp; Lịch sử Kết quả
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Chọn một bộ đề thi thử N5 bên dưới để làm bài với đồng hồ đếm ngược và nhận chấm điểm chi tiết ngay khi nộp bài.
                </p>
            </div>
        </div>
    </div>

    <!-- Khu vực 1: Danh sách các bộ đề thi thử N5 -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">Danh sách Đề thi thử N5</h2>
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                {{ $exams->count() }} bộ đề
            </span>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($exams as $exam)
                <div class="flex flex-col justify-between rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 transition hover:shadow-md">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                                JLPT N5
                            </span>
                            <span class="text-xs font-semibold text-slate-400">
                                Đề #{{ $exam->id }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900">
                            {{ $exam->title }}
                        </h3>

                        <div class="mt-4 grid grid-cols-3 gap-2 rounded-2xl bg-slate-50 p-3 text-center text-xs">
                            <div>
                                <p class="text-slate-400">Số câu hỏi</p>
                                <p class="mt-0.5 font-bold text-slate-900">{{ $exam->questions_count }} câu</p>
                            </div>
                            <div>
                                <p class="text-slate-400">Thời gian</p>
                                <p class="mt-0.5 font-bold text-slate-900">{{ $exam->duration_minutes }} phút</p>
                            </div>
                            <div>
                                <p class="text-slate-400">Điểm đạt</p>
                                <p class="mt-0.5 font-bold text-emerald-700">{{ $exam->pass_score }}%</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-slate-100 pt-4">
                        @if ($exam->questions_count > 0)
                            <a
                                href="{{ route('exams.take', $exam) }}"
                                class="flex w-full items-center justify-center gap-2 rounded-2xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                            >
                                <span>🚀</span>
                                <span>Bắt đầu thi</span>
                            </a>
                        @else
                            <span class="flex w-full cursor-not-allowed items-center justify-center rounded-2xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-400">
                                Đang cập nhật câu hỏi
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-3xl bg-white p-10 text-center text-sm text-slate-500 shadow-sm ring-1 ring-slate-200/80">
                    Hiện chưa có đề thi thử N5 nào được xuất bản.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Khu vực 2: Lịch sử thi thử của tôi -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">Lịch sử thi thử của tôi</h2>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                {{ $results->count() }} lượt đã thi
            </span>
        </div>

        <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
            @if ($results->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-sm font-semibold text-slate-700">Bạn chưa làm bài thi thử N5 nào.</p>
                    <p class="mt-1 text-xs text-slate-500">Hãy chọn một đề thi ở trên và bấm "Bắt đầu thi" để kiểm tra trình độ hiện tại.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Tên đề thi</th>
                                <th class="px-6 py-4">Điểm số</th>
                                <th class="px-6 py-4">Số câu đúng</th>
                                <th class="px-6 py-4">Trạng thái</th>
                                <th class="px-6 py-4">Ngày làm bài</th>
                                <th class="px-6 py-4 text-right">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($results as $result)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        {{ $result->exam?->title ?? 'Đề thi không còn tồn tại' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-indigo-700">
                                        {{ $result->score }} / 100
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-700">
                                        {{ $result->resolvedCorrectCount() }} / {{ $result->total_questions }} câu
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($result->is_passed)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200">
                                                ✓ Đạt
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700 ring-1 ring-rose-200">
                                                ✕ Chưa đạt
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-500">
                                        {{ $result->created_at?->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a
                                            href="{{ route('exams.result', $result) }}"
                                            class="inline-flex items-center gap-1 rounded-xl border border-indigo-200 bg-indigo-50 px-3.5 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                        >
                                            Xem chi tiết bài làm
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
