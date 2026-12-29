@extends('layouts.app')

@section('title', "Kết quả bài thi: {$exam->title} — Nihongo N5 AI")

@section('content')
<div class="space-y-6">
    <!-- Bảng tổng kết kết quả -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <a href="{{ route('exams.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    ← Quay lại danh sách đề thi thử N5
                </a>

                <div class="mt-3 flex flex-wrap items-center gap-3">
                    @if ($result->is_passed)
                        <span class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-4 py-1.5 text-sm font-bold text-white shadow-sm">
                            <span>🎉</span>
                            <span>ĐẠT (合格)</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-2xl bg-rose-600 px-4 py-1.5 text-sm font-bold text-white shadow-sm">
                            <span>📌</span>
                            <span>CHƯA ĐẠT (不合格)</span>
                        </span>
                    @endif

                    <span class="text-xs font-medium text-slate-500">
                        Nộp lúc {{ $result->created_at?->format('d/m/Y H:i') }}
                    </span>
                </div>

                <h1 class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl">
                    {{ $exam->title }}
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    @if ($result->is_passed)
                        Chúc mừng bạn đã vượt qua mức điểm chuẩn {{ $exam->pass_score }}% của đề thi thử JLPT N5!
                    @else
                        Bạn cần đạt tối thiểu {{ $exam->pass_score }}% để đỗ bài thi này. Hãy xem kỹ giải thích từng câu bên dưới và thử lại nhé!
                    @endif
                </p>
            </div>

            <!-- 3 chỉ số kết quả -->
            <div class="grid grid-cols-3 gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center sm:min-w-[320px]">
                <div>
                    <p class="text-xs font-semibold text-slate-500">Điểm số</p>
                    <p class="mt-1 text-2xl font-bold {{ $result->is_passed ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $result->score }}<span class="text-sm font-medium text-slate-400">/100</span>
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Số câu đúng</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">
                        {{ $correctCount }}<span class="text-sm font-medium text-slate-400">/{{ $result->total_questions }}</span>
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Điểm chuẩn</p>
                    <p class="mt-1 text-2xl font-bold text-indigo-700">{{ $exam->pass_score }}%</p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
            <a
                href="{{ route('exams.take', $exam) }}"
                class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
            >
                <span>🔁</span>
                <span>Làm lại đề thi này</span>
            </a>
            <a
                href="{{ route('exams.index') }}"
                class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                Danh sách đề thi &amp; Lịch sử
            </a>
        </div>
    </div>

    <!-- Chi tiết từng câu hỏi & Giải thích -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Chi tiết đáp án &amp; Giải thích từng câu</h2>

        @foreach ($exam->questions as $idx => $question)
            @php
                $chosen = strtoupper((string) ($userAnswers[(string) $question->id] ?? $userAnswers[$question->id] ?? ''));
                $correct = strtoupper((string) $question->correct_answer);
                $isCorrect = $chosen !== '' && $chosen === $correct;
            @endphp

            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 {{ $isCorrect ? 'ring-emerald-200' : 'ring-rose-200' }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-xl px-3 py-1 text-xs font-bold text-white {{ $isCorrect ? 'bg-emerald-600' : 'bg-rose-600' }}">
                            Câu {{ $idx + 1 }} • {{ $isCorrect ? 'Đúng' : ($chosen === '' ? 'Bỏ trống' : 'Sai') }}
                        </span>
                        @if ($question->mondai_type)
                            <span class="inline-flex items-center rounded-xl bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                {{ $question->mondai_type }}
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 text-xs font-semibold">
                        <span class="text-slate-500">
                            Bạn chọn: <span class="font-bold {{ $isCorrect ? 'text-emerald-700' : 'text-rose-700' }}">{{ $chosen !== '' ? $chosen : 'Chưa chọn' }}</span>
                        </span>
                        <span class="text-slate-300">•</span>
                        <span class="text-emerald-700">
                            Đáp án đúng: <span class="font-bold">{{ $correct }}</span>
                        </span>
                    </div>
                </div>

                <div class="mt-3 flex items-start justify-between gap-3">
                    <div class="font-jp whitespace-pre-line text-base font-bold leading-relaxed text-slate-900">{{ $question->question_text }}</div>
                    <button
                        type="button"
                        onclick="window.speakJapanese(@js($question->question_text))"
                        title="Nghe đọc câu hỏi"
                        class="shrink-0 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-indigo-50 hover:text-indigo-700"
                    >
                        🔊
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    @foreach (['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d] as $letter => $optionText)
                        @php
                            $isOptionCorrect = $letter === $correct;
                            $isOptionWrongSelected = $letter === $chosen && ! $isOptionCorrect;
                        @endphp
                        <div class="flex items-center justify-between gap-3 rounded-2xl border px-4 py-2.5 text-sm {{ $isOptionCorrect
                            ? 'border-emerald-500 bg-emerald-50 font-semibold text-emerald-950'
                            : ($isOptionWrongSelected
                                ? 'border-rose-500 bg-rose-50 font-semibold text-rose-950'
                                : 'border-slate-200 bg-slate-50/70 text-slate-600') }}">
                            <div class="flex items-center gap-2.5">
                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-xs font-bold {{ $isOptionCorrect
                                    ? 'bg-emerald-600 text-white'
                                    : ($isOptionWrongSelected ? 'bg-rose-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200') }}">
                                    {{ $letter }}
                                </span>
                                <span class="font-jp">{{ $optionText }}</span>
                            </div>

                            @if ($isOptionCorrect)
                                <span class="text-xs font-bold text-emerald-700">✓ Đúng</span>
                            @elseif ($isOptionWrongSelected)
                                <span class="text-xs font-bold text-rose-700">✕ Bạn chọn</span>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($question->explanation)
                    <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-relaxed text-slate-700">
                        <span class="font-bold text-slate-900">Giải thích chi tiết:</span>
                        {{ $question->explanation }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
