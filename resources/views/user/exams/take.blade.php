@extends('layouts.app')

@section('title', "Phòng thi: {$exam->title} — Nihongo N5 AI")

@section('content')
@php
    $questionIds = $exam->questions->pluck('id')->values()->all();
@endphp

<div
    x-data="examRoom({
        durationSeconds: {{ $exam->duration_minutes * 60 }},
        questionIds: @js($questionIds)
    })"
    class="space-y-6"
>
    <!-- Header phòng thi -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-indigo-600 px-3 py-1 text-xs font-bold text-white">
                        PHÒNG THI TRỰC TUYẾN JLPT N5
                    </span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $exam->questions->count() }} câu • {{ $exam->duration_minutes }} phút • Đạt ≥ {{ $exam->pass_score }}%
                    </span>
                </div>
                <h1 class="mt-2.5 text-xl font-bold text-slate-900 sm:text-2xl">
                    {{ $exam->title }}
                </h1>
            </div>

            <a
                href="{{ route('exams.index') }}"
                class="text-xs font-semibold text-slate-500 hover:text-indigo-600"
            >
                ← Thoát phòng thi
            </a>
        </div>
    </div>

    <form
        x-ref="examForm"
        method="POST"
        action="{{ route('exams.submit', $exam) }}"
        class="grid grid-cols-1 gap-6 lg:grid-cols-12"
    >
        @csrf

        <!-- BÊN TRÁI: Khu vực câu hỏi -->
        <div class="space-y-5 lg:col-span-8">
            @foreach ($exam->questions as $idx => $question)
                <div
                    id="question-{{ $question->id }}"
                    class="scroll-mt-24 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-xl bg-indigo-600 px-3 py-1 text-xs font-bold text-white">
                                Câu {{ $idx + 1 }}
                            </span>
                            @if ($question->mondai_type)
                                <span class="inline-flex items-center rounded-xl bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200/70">
                                    {{ $question->mondai_type }}
                                </span>
                            @endif
                        </div>

                        <span
                            x-show="selectedAnswers[{{ $question->id }}]"
                            x-cloak
                            class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700"
                            x-text="`Đã chọn: ${selectedAnswers[{{ $question->id }}]}`"
                        ></span>
                    </div>

                    <div class="font-jp mt-4 whitespace-pre-line text-base font-bold leading-relaxed text-slate-900 sm:text-lg">{{ $question->question_text }}</div>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach (['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d] as $letter => $optionText)
                            <label
                                :class="selectedAnswers[{{ $question->id }}] === '{{ $letter }}'
                                    ? 'border-indigo-600 bg-indigo-50/80 text-indigo-950 ring-2 ring-indigo-500/30'
                                    : 'border-slate-200 bg-white text-slate-800 hover:border-indigo-300 hover:bg-slate-50'"
                                class="flex cursor-pointer items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-medium transition"
                            >
                                <input
                                    type="radio"
                                    name="answers[{{ $question->id }}]"
                                    value="{{ $letter }}"
                                    x-model="selectedAnswers[{{ $question->id }}]"
                                    class="sr-only"
                                >
                                <span
                                    :class="selectedAnswers[{{ $question->id }}] === '{{ $letter }}'
                                        ? 'bg-indigo-600 text-white'
                                        : 'bg-slate-100 text-slate-700'"
                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-bold transition"
                                >
                                    {{ $letter }}
                                </span>
                                <span class="font-jp">{{ $optionText }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- BÊN PHẢI: Đồng hồ đếm ngược & Bảng điều hướng câu hỏi -->
        <aside class="lg:col-span-4">
            <div class="space-y-5 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 lg:sticky lg:top-20">
                <!-- Đồng hồ đếm ngược -->
                <div
                    :class="isCriticalTime
                        ? 'animate-pulse border-rose-400 bg-rose-50 text-rose-700'
                        : 'border-indigo-100 bg-indigo-50/70 text-indigo-900'"
                    class="rounded-2xl border p-5 text-center transition"
                >
                    <p class="text-xs font-bold uppercase tracking-wider opacity-80">
                        Thời gian còn lại
                    </p>
                    <p class="mt-1 font-mono text-4xl font-bold tracking-tight" x-text="formattedTime"></p>
                    <p x-show="isCriticalTime" x-cloak class="mt-1.5 text-xs font-bold text-rose-600">
                        ⚠ Sắp hết giờ! Hệ thống sẽ tự động nộp bài khi về 00:00.
                    </p>
                </div>

                <!-- Tiến độ trả lời -->
                <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 text-xs font-semibold text-slate-700">
                    <span>Đã hoàn thành</span>
                    <span class="text-sm font-bold text-indigo-700" x-text="`${answeredCount} / ${questionIds.length} câu`"></span>
                </div>

                <!-- Lưới ô số thứ tự câu hỏi -->
                <div>
                    <p class="mb-2.5 text-xs font-bold uppercase tracking-wider text-slate-400">
                        Bảng điều hướng câu hỏi
                    </p>
                    <div class="grid grid-cols-5 gap-2">
                        @foreach ($exam->questions as $idx => $question)
                            <button
                                type="button"
                                @click="scrollToQuestion({{ $question->id }})"
                                :class="selectedAnswers[{{ $question->id }}]
                                    ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm'
                                    : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-indigo-300 hover:bg-indigo-50'"
                                class="flex h-10 items-center justify-center rounded-xl border text-xs font-bold transition"
                            >
                                {{ $idx + 1 }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-3 flex items-center gap-4 text-[11px] text-slate-500">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-3 w-3 rounded bg-indigo-600"></span> Đã chọn
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-3 w-3 rounded border border-slate-300 bg-slate-50"></span> Chưa chọn
                        </span>
                    </div>
                </div>

                <!-- Nút Nộp bài thi -->
                <button
                    type="button"
                    @click="confirmModalOpen = true"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700"
                >
                    <span>📤</span>
                    <span>Nộp bài thi</span>
                </button>
            </div>
        </aside>
    </form>

    <!-- Hộp thoại xác nhận trước khi nộp bài -->
    <div
        x-show="confirmModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        @keydown.escape.window="confirmModalOpen = false"
    >
        <div
            @click.outside="confirmModalOpen = false"
            class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200"
        >
            <h3 class="text-lg font-bold text-slate-900">Xác nhận nộp bài thi</h3>
            <p class="mt-2 text-sm text-slate-600">
                Bạn đã trả lời <span class="font-bold text-indigo-600" x-text="answeredCount"></span> / <span class="font-bold" x-text="questionIds.length"></span> câu hỏi.
            </p>
            <p x-show="answeredCount < questionIds.length" x-cloak class="mt-1.5 rounded-xl bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800">
                Vẫn còn <span class="font-bold" x-text="questionIds.length - answeredCount"></span> câu chưa chọn đáp án. Bạn có chắc chắn muốn nộp bài ngay?
            </p>

            <div class="mt-6 flex justify-end gap-2.5">
                <button
                    type="button"
                    @click="confirmModalOpen = false"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Tiếp tục làm bài
                </button>
                <button
                    type="button"
                    @click="submitExam()"
                    class="rounded-xl bg-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700"
                >
                    Xác nhận nộp bài
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function examRoom(config) {
        return {
            remainingSeconds: config.durationSeconds,
            questionIds: config.questionIds || [],
            selectedAnswers: {},
            confirmModalOpen: false,
            isSubmitting: false,
            timerInterval: null,

            init() {
                this.timerInterval = setInterval(() => {
                    if (this.remainingSeconds <= 1) {
                        this.remainingSeconds = 0;
                        clearInterval(this.timerInterval);
                        this.submitExam();
                        return;
                    }
                    this.remainingSeconds--;
                }, 1000);
            },

            get formattedTime() {
                const minutes = Math.floor(this.remainingSeconds / 60);
                const seconds = this.remainingSeconds % 60;
                return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            },

            get isCriticalTime() {
                return this.remainingSeconds > 0 && this.remainingSeconds < 60;
            },

            get answeredCount() {
                return Object.values(this.selectedAnswers).filter(Boolean).length;
            },

            scrollToQuestion(id) {
                const el = document.getElementById(`question-${id}`);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            },

            submitExam() {
                if (this.isSubmitting) {
                    return;
                }
                this.isSubmitting = true;
                clearInterval(this.timerInterval);
                this.$refs.examForm.submit();
            },
        };
    }
</script>
@endpush
