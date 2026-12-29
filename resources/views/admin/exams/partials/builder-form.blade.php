@php
    $initialQuestions = old('questions');
    if (! is_array($initialQuestions)) {
        $initialQuestions = isset($exam)
            ? $exam->questions->map(fn ($q): array => [
                'mondai_type' => $q->mondai_type ?? '',
                'question_text' => $q->question_text,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
                'correct_answer' => strtoupper($q->correct_answer),
                'explanation' => $q->explanation ?? '',
            ])->values()->all()
            : [];
    }
@endphp

<div x-data="examBuilder({
    initialTitle: @js(old('title', $exam->title ?? '')),
    initialDuration: {{ (int) old('duration_minutes', $exam->duration_minutes ?? 30) }},
    initialPassScore: {{ (int) old('pass_score', $exam->pass_score ?? 60) }},
    initialQuestions: @js($initialQuestions),
    generateUrl: @js(route('admin.exams.generate-ai')),
})" class="space-y-6">
    <form method="POST" action="{{ $formAction }}" class="space-y-6">
        @csrf
        @if ($isEdit ?? false)
            @method('PUT')
        @endif

        <!-- BƯỚC 1: CẤU HÌNH ĐỀ THI & SINH CÂU HỎI BẰNG GEMINI AI -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
            <div class="flex flex-col gap-2 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                        Bước 1 • Cấu hình đề thi
                    </span>
                    <h2 class="mt-2 text-xl font-bold text-slate-900">
                        {{ ($isEdit ?? false) ? 'Chỉnh sửa Đề thi thử JLPT N5' : 'Tạo Đề thi thử JLPT N5 mới' }}
                    </h2>
                </div>
                <a href="{{ route('admin.exams.index') }}" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">
                    ← Quay lại danh sách
                </a>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-12">
                <div class="sm:col-span-6">
                    <label for="title" class="block text-xs font-semibold text-slate-700">Tên đề thi *</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        x-model="title"
                        required
                        placeholder="Ví dụ: Đề thi thử JLPT N5 - Đề số 02"
                        class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div class="sm:col-span-3">
                    <label for="duration_minutes" class="block text-xs font-semibold text-slate-700">Thời gian làm bài (phút) *</label>
                    <input
                        id="duration_minutes"
                        type="number"
                        name="duration_minutes"
                        x-model.number="duration_minutes"
                        min="1"
                        max="180"
                        required
                        class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div class="sm:col-span-3">
                    <label for="pass_score" class="block text-xs font-semibold text-slate-700">Điểm đạt (%) *</label>
                    <input
                        id="pass_score"
                        type="number"
                        name="pass_score"
                        x-model.number="pass_score"
                        min="1"
                        max="100"
                        required
                        class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>
            </div>

            <!-- Hộp điều khiển sinh đề bằng Gemini AI -->
            <div class="mt-6 rounded-2xl border border-indigo-200/80 bg-indigo-50/50 p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-bold text-indigo-950">✨ Trợ lý AI biên soạn đề thi N5 (Google Gemini)</p>
                        <p class="mt-0.5 text-xs text-indigo-800/80">
                            Chọn số lượng câu hỏi cần sinh tự động, sau đó kiểm duyệt hoặc chỉnh sửa trực tiếp ở Bước 2 bên dưới.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="inline-flex items-center gap-1 rounded-xl border border-indigo-200 bg-white p-1">
                            <span class="px-2 text-xs font-semibold text-slate-500">Số câu AI:</span>
                            <template x-for="cnt in [10, 15, 20]" :key="cnt">
                                <button
                                    type="button"
                                    @click="aiCount = cnt"
                                    :disabled="aiLoading"
                                    :class="aiCount === cnt ? 'bg-indigo-600 text-white font-bold shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                                    class="rounded-lg px-3 py-1.5 text-xs transition"
                                    x-text="`${cnt} câu`"
                                ></button>
                            </template>
                        </div>

                        <button
                            type="button"
                            @click="generateAiQuestions()"
                            :disabled="aiLoading"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60 sm:text-sm"
                        >
                            <svg x-show="aiLoading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                            </svg>
                            <span x-show="!aiLoading">✨</span>
                            <span x-text="aiLoading ? 'Đang gọi Gemini AI...' : 'Sinh bộ câu hỏi bằng Gemini AI'"></span>
                        </button>
                    </div>
                </div>

                <div
                    x-show="aiError"
                    x-cloak
                    class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-medium text-rose-700"
                    role="alert"
                    x-text="aiError"
                ></div>

                <div
                    x-show="aiSuccess"
                    x-cloak
                    class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-700"
                    x-text="aiSuccess"
                ></div>
            </div>
        </div>

        <!-- BƯỚC 2: HUMAN-IN-THE-LOOP (KIỂM DUYỆT / CHỈNH SỬA / NHẬP THỦ CÔNG) -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
            <div class="flex flex-col gap-4 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                        Bước 2 • Kiểm duyệt &amp; Chỉnh sửa câu hỏi (Human-in-the-loop)
                    </span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900">
                        Danh sách câu hỏi trong đề (<span class="text-indigo-600" x-text="questions.length"></span> câu)
                    </h3>
                </div>

                <button
                    type="button"
                    @click="addManualQuestion()"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 sm:text-sm"
                >
                    <span>+</span>
                    <span>Thêm câu hỏi thủ công</span>
                </button>
            </div>

            <!-- Trạng thái chưa có câu hỏi -->
            <template x-if="questions.length === 0">
                <div class="my-6 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                    <p class="text-sm font-semibold text-slate-700">Chưa có câu hỏi nào trong bộ đề này.</p>
                    <p class="mt-1 text-xs text-slate-500">
                        Hãy bấm <strong>"Sinh bộ câu hỏi bằng Gemini AI"</strong> ở Bước 1 hoặc bấm <strong>"+ Thêm câu hỏi thủ công"</strong> để tự nhập câu hỏi.
                    </p>
                </div>
            </template>

            <!-- Danh sách Form từng câu hỏi -->
            <div class="mt-5 space-y-5">
                <template x-for="(question, idx) in questions" :key="idx">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/60 p-5">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center rounded-xl bg-indigo-600 px-3 py-1 text-xs font-bold text-white" x-text="`Câu ${idx + 1}`"></span>
                                <span
                                    x-show="question.mondai_type"
                                    class="rounded-xl bg-white px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200"
                                    x-text="question.mondai_type"
                                ></span>
                            </div>

                            <button
                                type="button"
                                @click="removeQuestion(idx)"
                                class="rounded-xl border border-rose-200 bg-white px-3 py-1 text-xs font-semibold text-rose-600 transition hover:bg-rose-50"
                            >
                                Xóa câu này
                            </button>
                        </div>

                        <div class="space-y-4">
                            <input type="hidden" :name="`questions[${idx}][mondai_type]`" x-model="question.mondai_type">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Nội dung câu hỏi *</label>
                                <textarea
                                    :name="`questions[${idx}][question_text]`"
                                    x-model="question.question_text"
                                    rows="2"
                                    required
                                    placeholder="Nhập nội dung câu hỏi tiếng Nhật..."
                                    class="font-jp mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Đáp án A *</label>
                                    <input
                                        type="text"
                                        :name="`questions[${idx}][option_a]`"
                                        x-model="question.option_a"
                                        required
                                        class="font-jp mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Đáp án B *</label>
                                    <input
                                        type="text"
                                        :name="`questions[${idx}][option_b]`"
                                        x-model="question.option_b"
                                        required
                                        class="font-jp mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Đáp án C *</label>
                                    <input
                                        type="text"
                                        :name="`questions[${idx}][option_c]`"
                                        x-model="question.option_c"
                                        required
                                        class="font-jp mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Đáp án D *</label>
                                    <input
                                        type="text"
                                        :name="`questions[${idx}][option_d]`"
                                        x-model="question.option_d"
                                        required
                                        class="font-jp mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700">Đáp án đúng *</label>
                                    <select
                                        :name="`questions[${idx}][correct_answer]`"
                                        x-model="question.correct_answer"
                                        class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm font-bold text-emerald-700"
                                    >
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-semibold text-slate-700">Giải thích đáp án (tiếng Việt)</label>
                                    <input
                                        type="text"
                                        :name="`questions[${idx}][explanation]`"
                                        x-model="question.explanation"
                                        placeholder="Giải thích ngắn gọn lý do chọn đáp án đúng..."
                                        class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-sm"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Thanh lưu xuất bản cuối form -->
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                <button
                    type="button"
                    @click="addManualQuestion()"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    + Thêm câu hỏi thủ công
                </button>

                <button
                    type="submit"
                    :disabled="questions.length === 0"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <span>💾</span>
                    <span>{{ ($isEdit ?? false) ? 'Lưu cập nhật Đề thi' : 'Lưu & Xuất bản Đề thi chính thức' }}</span>
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function examBuilder(config) {
        return {
            title: config.initialTitle || '',
            duration_minutes: config.initialDuration || 30,
            pass_score: config.initialPassScore || 60,
            questions: config.initialQuestions || [],
            generateUrl: config.generateUrl,

            aiCount: 10,
            aiLoading: false,
            aiError: null,
            aiSuccess: null,

            addManualQuestion() {
                this.questions.push({
                    mondai_type: 'Thủ công',
                    question_text: '',
                    option_a: '',
                    option_b: '',
                    option_c: '',
                    option_d: '',
                    correct_answer: 'A',
                    explanation: '',
                });
            },

            removeQuestion(index) {
                this.questions.splice(index, 1);
            },

            async generateAiQuestions() {
                if (this.aiLoading) {
                    return;
                }

                this.aiLoading = true;
                this.aiError = null;
                this.aiSuccess = null;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(this.generateUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            count: this.aiCount,
                            title: this.title,
                        }),
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        this.aiError = data.message || 'Không thể sinh câu hỏi từ Gemini AI. Bạn vẫn có thể thêm câu hỏi thủ công bên dưới.';
                        return;
                    }

                    const generated = (data.questions || []).map((q) => ({
                        mondai_type: q.mondai_type || '',
                        question_text: q.question_text || '',
                        option_a: q.option_a || '',
                        option_b: q.option_b || '',
                        option_c: q.option_c || '',
                        option_d: q.option_d || '',
                        correct_answer: (q.correct_answer || 'A').toUpperCase(),
                        explanation: q.explanation || '',
                    }));

                    this.questions = [...this.questions, ...generated];
                    this.aiSuccess = `Đã sinh ${generated.length} câu hỏi từ Gemini AI. Vui lòng kiểm tra và chỉnh sửa bên dưới trước khi xuất bản.`;
                } catch (error) {
                    this.aiError = 'Lỗi kết nối mạng khi gọi Gemini AI. Bạn có thể thử lại hoặc tự thêm câu hỏi thủ công.';
                } finally {
                    this.aiLoading = false;
                }
            },
        };
    }
</script>
@endpush
