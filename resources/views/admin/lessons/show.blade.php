@extends('layouts.admin')

@section('title', "Quản lý Bài {$lesson->lesson_number} — Nihongo N5 AI")
@section('page-title', "Chi tiết Bài {$lesson->lesson_number}: {$lesson->title}")

@section('content')
<div x-data="lessonDetailManager()" class="space-y-6">
    <!-- Thông tin bài học & Link YouTube -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <a href="{{ route('admin.lessons.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    ← Quay lại danh sách 25 bài học
                </a>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">
                    Bài {{ $lesson->lesson_number }}: {{ $lesson->title }}
                </h2>
                @if ($lesson->description)
                    <p class="mt-1 text-sm text-slate-600">{{ $lesson->description }}</p>
                @endif
            </div>

            <div class="flex flex-wrap gap-2">
                <span class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">
                    {{ $lesson->vocabularies->count() }} từ vựng
                </span>
                <span class="rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                    {{ $lesson->grammars->count() }} mẫu ngữ pháp
                </span>
            </div>
        </div>

        <!-- Tabs Từ vựng / Ngữ pháp -->
        <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
            <button
                type="button"
                @click="activeTab = 'vocab'"
                :class="activeTab === 'vocab' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                class="rounded-2xl px-4 py-2 text-sm font-semibold transition"
            >
                📖 Từ vựng ({{ $lesson->vocabularies->count() }})
            </button>
            <button
                type="button"
                @click="activeTab = 'grammar'"
                :class="activeTab === 'grammar' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                class="rounded-2xl px-4 py-2 text-sm font-semibold transition"
            >
                🧩 Ngữ pháp ({{ $lesson->grammars->count() }})
            </button>
        </div>
    </div>

    <!-- TAB 1: TỪ VỰNG -->
    <div x-show="activeTab === 'vocab'" class="space-y-4">
        <div class="flex flex-col gap-3 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80 sm:flex-row sm:items-center sm:justify-between">
            <input
                type="text"
                x-model="vocabQuery"
                placeholder="Tìm từ vựng trong bài..."
                class="w-full rounded-xl border-slate-200 bg-slate-50 px-3.5 py-2 text-sm sm:w-72"
            >
            <button
                type="button"
                @click="openCreateVocab()"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
            >
                <span>+</span>
                <span>Thêm từ vựng</span>
            </button>
        </div>

        <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Từ tiếng Nhật</th>
                            <th class="px-6 py-3.5">Cách đọc</th>
                            <th class="px-6 py-3.5">Hán Việt</th>
                            <th class="px-6 py-3.5">Nghĩa tiếng Việt</th>
                            <th class="px-6 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($lesson->vocabularies as $vocab)
                            @php
                                $vocabMatch = mb_strtolower("{$vocab->word} {$vocab->reading} {$vocab->sino_vietnamese} {$vocab->meaning}");
                                $vocabPayload = [
                                    'id' => $vocab->id,
                                    'word' => $vocab->word,
                                    'reading' => $vocab->reading,
                                    'sino_vietnamese' => $vocab->sino_vietnamese ?? '',
                                    'meaning' => $vocab->meaning,
                                    'example' => $vocab->example ?? '',
                                    'update_url' => route('admin.vocabularies.update', $vocab),
                                ];
                            @endphp
                            <tr x-show="matchesVocab(@js($vocabMatch))" class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5 font-jp font-bold text-slate-900">{{ $vocab->word }}</td>
                                <td class="px-6 py-3.5 font-jp text-indigo-700">{{ $vocab->reading }}</td>
                                <td class="px-6 py-3.5 text-xs font-semibold uppercase text-amber-700">{{ $vocab->sino_vietnamese ?: '—' }}</td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-800">{{ $vocab->meaning }}</p>
                                    @if ($vocab->example)
                                        <p class="font-jp mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $vocab->example }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <div class="inline-flex gap-2">
                                        <button
                                            type="button"
                                            @click="openEditVocab(@js($vocabPayload))"
                                            class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                        >
                                            Sửa
                                        </button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.vocabularies.destroy', $vocab) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa từ vựng này?')"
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
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Bài học này chưa có từ vựng nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: NGỮ PHÁP -->
    <div x-show="activeTab === 'grammar'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
            <p class="text-sm font-semibold text-slate-700">
                Danh sách mẫu ngữ pháp của Bài {{ $lesson->lesson_number }}
            </p>
            <button
                type="button"
                @click="openCreateGrammar()"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
            >
                <span>+</span>
                <span>Thêm mẫu ngữ pháp</span>
            </button>
        </div>

        <div class="space-y-3">
            @forelse ($lesson->grammars as $grammar)
                @php
                    $grammarPayload = [
                        'id' => $grammar->id,
                        'pattern' => $grammar->pattern,
                        'connection' => $grammar->connection ?? '',
                        'meaning' => $grammar->meaning,
                        'usage_notes' => $grammar->usage_notes ?? '',
                        'examples' => $grammar->examples ?? '',
                        'update_url' => route('admin.grammars.update', $grammar),
                    ];
                @endphp
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="space-y-2">
                            <h3 class="font-jp text-lg font-bold text-slate-900">{{ $grammar->pattern }}</h3>
                            @if ($grammar->connection)
                                <p class="font-jp inline-block rounded-lg bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                    {{ $grammar->connection }}
                                </p>
                            @endif
                            <p class="text-sm font-medium text-slate-800">{{ $grammar->meaning }}</p>
                            @if ($grammar->usage_notes)
                                <p class="text-xs leading-relaxed text-slate-600">
                                    <span class="font-semibold text-amber-700">Lưu ý:</span> {{ $grammar->usage_notes }}
                                </p>
                            @endif
                            @if ($grammar->examples)
                                <pre class="font-jp whitespace-pre-wrap rounded-2xl bg-slate-50 p-3 text-xs text-slate-700">{{ $grammar->examples }}</pre>
                            @endif
                        </div>

                        <div class="flex shrink-0 gap-2">
                            <button
                                type="button"
                                @click="openEditGrammar(@js($grammarPayload))"
                                class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                            >
                                Sửa
                            </button>
                            <form
                                method="POST"
                                action="{{ route('admin.grammars.destroy', $grammar) }}"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa mẫu ngữ pháp này?')"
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
                <div class="rounded-3xl bg-white p-10 text-center text-sm text-slate-500 shadow-sm ring-1 ring-slate-200/80">
                    Bài học này chưa có mẫu ngữ pháp nào.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Thêm / Sửa Từ vựng -->
    <div
        x-show="vocabModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        @keydown.escape.window="vocabModalOpen = false"
    >
        <div @click.outside="vocabModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h3 class="text-lg font-bold text-slate-900" x-text="vocabEditing ? 'Chỉnh sửa Từ vựng' : 'Thêm Từ vựng mới'"></h3>
                <button type="button" @click="vocabModalOpen = false" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100">✕</button>
            </div>

            <form method="POST" :action="vocabAction" class="space-y-4 p-6">
                @csrf
                <template x-if="vocabEditing">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Từ tiếng Nhật (Kanji/Kana) *</label>
                        <input type="text" name="word" x-model="vocabForm.word" required class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Cách đọc (Hiragana/Katakana) *</label>
                        <input type="text" name="reading" x-model="vocabForm.reading" required class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Âm Hán Việt</label>
                        <input type="text" name="sino_vietnamese" x-model="vocabForm.sino_vietnamese" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Nghĩa tiếng Việt *</label>
                        <input type="text" name="meaning" x-model="vocabForm.meaning" required class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Câu ví dụ minh họa</label>
                    <textarea name="example" x-model="vocabForm.example" rows="2" class="mt-1 block w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" @click="vocabModalOpen = false" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Hủy</button>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700" x-text="vocabEditing ? 'Lưu từ vựng' : 'Thêm từ vựng'"></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Thêm / Sửa Ngữ pháp -->
    <div
        x-show="grammarModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        @keydown.escape.window="grammarModalOpen = false"
    >
        <div @click.outside="grammarModalOpen = false" class="w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h3 class="text-lg font-bold text-slate-900" x-text="grammarEditing ? 'Chỉnh sửa Mẫu ngữ pháp' : 'Thêm Mẫu ngữ pháp mới'"></h3>
                <button type="button" @click="grammarModalOpen = false" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100">✕</button>
            </div>

            <form method="POST" :action="grammarAction" class="space-y-4 p-6">
                @csrf
                <template x-if="grammarEditing">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Cấu trúc mẫu (Pattern) *</label>
                    <input type="text" name="pattern" x-model="grammarForm.pattern" required class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Cách kết nối (Connection)</label>
                    <input type="text" name="connection" x-model="grammarForm.connection" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Ý nghĩa *</label>
                    <textarea name="meaning" x-model="grammarForm.meaning" rows="2" required class="mt-1 block w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Giải thích &amp; Lưu ý sử dụng</label>
                    <textarea name="usage_notes" x-model="grammarForm.usage_notes" rows="2" class="mt-1 block w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Các câu ví dụ (mỗi ví dụ 1 dòng)</label>
                    <textarea name="examples" x-model="grammarForm.examples" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" @click="grammarModalOpen = false" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Hủy</button>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700" x-text="grammarEditing ? 'Lưu ngữ pháp' : 'Thêm ngữ pháp'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lessonDetailManager() {
        return {
            activeTab: 'vocab',
            vocabQuery: '',

            vocabModalOpen: false,
            vocabEditing: false,
            vocabAction: @js(route('admin.lessons.vocabularies.store', $lesson)),
            vocabForm: { word: '', reading: '', sino_vietnamese: '', meaning: '', example: '' },

            grammarModalOpen: false,
            grammarEditing: false,
            grammarAction: @js(route('admin.lessons.grammars.store', $lesson)),
            grammarForm: { pattern: '', connection: '', meaning: '', usage_notes: '', examples: '' },

            matchesVocab(text) {
                if (!this.vocabQuery.trim()) {
                    return true;
                }
                return text.includes(this.vocabQuery.trim().toLowerCase());
            },

            openCreateVocab() {
                this.vocabEditing = false;
                this.vocabAction = @js(route('admin.lessons.vocabularies.store', $lesson));
                this.vocabForm = { word: '', reading: '', sino_vietnamese: '', meaning: '', example: '' };
                this.vocabModalOpen = true;
            },

            openEditVocab(vocab) {
                this.vocabEditing = true;
                this.vocabAction = vocab.update_url;
                this.vocabForm = {
                    word: vocab.word,
                    reading: vocab.reading,
                    sino_vietnamese: vocab.sino_vietnamese || '',
                    meaning: vocab.meaning,
                    example: vocab.example || '',
                };
                this.vocabModalOpen = true;
            },

            openCreateGrammar() {
                this.grammarEditing = false;
                this.grammarAction = @js(route('admin.lessons.grammars.store', $lesson));
                this.grammarForm = { pattern: '', connection: '', meaning: '', usage_notes: '', examples: '' };
                this.grammarModalOpen = true;
            },

            openEditGrammar(grammar) {
                this.grammarEditing = true;
                this.grammarAction = grammar.update_url;
                this.grammarForm = {
                    pattern: grammar.pattern,
                    connection: grammar.connection || '',
                    meaning: grammar.meaning,
                    usage_notes: grammar.usage_notes || '',
                    examples: grammar.examples || '',
                };
                this.grammarModalOpen = true;
            },
        };
    }
</script>
@endpush
