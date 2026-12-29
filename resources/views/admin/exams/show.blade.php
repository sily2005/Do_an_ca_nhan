@extends('layouts.admin')

@section('title', "Chi tiết Đề thi: {$exam->title} — Nihongo N5 AI")
@section('page-title', 'Chi tiết Đề thi thử N5')

@section('content')
<div class="space-y-6">
    <!-- Header thông tin đề thi -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <a href="{{ route('admin.exams.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    ← Quay lại danh sách đề thi
                </a>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $exam->title }}</h2>
                <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-indigo-700">
                        {{ $exam->questions->count() }} câu hỏi
                    </span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">
                        Thời gian: {{ $exam->duration_minutes }} phút
                    </span>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700">
                        Điểm đạt: {{ $exam->pass_score }}%
                    </span>
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-700">
                        {{ $exam->results_count }} lượt đã làm
                    </span>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <a
                    href="{{ route('admin.exams.edit', $exam) }}"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700"
                >
                    ✏️ Sửa đề thi
                </a>
                <form
                    method="POST"
                    action="{{ route('admin.exams.destroy', $exam) }}"
                    onsubmit="return confirm('Bạn chắc chắn muốn xóa đề thi này?')"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100"
                    >
                        Xóa đề
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Danh sách câu hỏi -->
    <div class="space-y-4">
        @foreach ($exam->questions as $idx => $question)
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center rounded-xl bg-indigo-600 px-3 py-1 text-xs font-bold text-white">
                        Câu {{ $idx + 1 }}
                    </span>
                    <span class="rounded-xl bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                        Đáp án đúng: {{ $question->correct_answer }}
                    </span>
                </div>

                <p class="font-jp mt-3 text-base font-bold text-slate-900">
                    {{ $question->question_text }}
                </p>

                <div class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    @foreach (['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d] as $letter => $text)
                        @php
                            $isCorrect = strtoupper($question->correct_answer) === $letter;
                        @endphp
                        <div class="flex items-center gap-2.5 rounded-2xl border px-4 py-2.5 text-sm {{ $isCorrect ? 'border-emerald-400 bg-emerald-50 font-semibold text-emerald-900' : 'border-slate-200 bg-slate-50/70 text-slate-700' }}">
                            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-xs font-bold {{ $isCorrect ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200' }}">
                                {{ $letter }}
                            </span>
                            <span class="font-jp">{{ $text }}</span>
                        </div>
                    @endforeach
                </div>

                @if ($question->explanation)
                    <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-700 sm:text-sm">
                        <span class="font-bold text-slate-900">Giải thích:</span>
                        {{ $question->explanation }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
