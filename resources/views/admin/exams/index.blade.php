@extends('layouts.admin')

@section('title', 'Quản lý Đề thi thử N5 — Nihongo N5 AI')
@section('page-title', 'Quản lý Đề thi thử JLPT N5')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Danh sách Đề thi thử JLPT N5</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Quản lý các bộ đề thi chính thức và biên soạn đề thi mới bằng Gemini AI hoặc nhập thủ công.
                </p>
            </div>
            <a
                href="{{ route('admin.exams.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
            >
                <span>✨</span>
                <span>Tạo đề thi mới</span>
            </a>
        </div>
    </div>

    <!-- Danh sách đề thi -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($exams as $exam)
            <div class="flex flex-col justify-between rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                            JLPT N5
                        </span>
                        <span class="text-xs font-medium text-slate-400">
                            #{{ $exam->id }}
                        </span>
                    </div>

                    <h3 class="mt-3 text-lg font-bold text-slate-900">
                        {{ $exam->title }}
                    </h3>

                    <div class="mt-4 grid grid-cols-3 gap-2 rounded-2xl bg-slate-50 p-3 text-center text-xs">
                        <div>
                            <p class="text-slate-400">Số câu</p>
                            <p class="mt-0.5 font-bold text-slate-900">{{ $exam->questions_count }}</p>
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

                    <p class="mt-3 text-xs text-slate-500">
                        Số lượt học viên đã thi: <span class="font-semibold text-slate-800">{{ $exam->results_count }}</span> lượt
                    </p>
                </div>

                <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-100 pt-4">
                    <a
                        href="{{ route('admin.exams.show', $exam) }}"
                        class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                    >
                        Xem chi tiết
                    </a>
                    <div class="flex items-center gap-2">
                        <a
                            href="{{ route('admin.exams.edit', $exam) }}"
                            class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Sửa
                        </a>
                        <form
                            method="POST"
                            action="{{ route('admin.exams.destroy', $exam) }}"
                            onsubmit="return confirm('Bạn chắc chắn muốn xóa đề thi này? Toàn bộ câu hỏi và lịch sử thi liên quan sẽ bị xóa.')"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100"
                            >
                                Xóa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-3xl bg-white p-12 text-center shadow-sm ring-1 ring-slate-200/80">
                <p class="text-base font-semibold text-slate-700">Chưa có đề thi thử N5 nào</p>
                <p class="mt-1 text-sm text-slate-500">Hãy bấm nút "Tạo đề thi mới" để biên soạn đề thi đầu tiên.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
