@extends('layouts.app')

@section('title', 'Từ vựng chưa nhớ — Nihongo N5 AI')

@section('content')
<div
    x-data="starredVocabApp(@js($vocabItems))"
    @keydown.window="handleKeydown($event)"
    class="space-y-6"
>
    <!-- Header & Bộ lọc theo bài học -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200">
                    <span>★</span>
                    <span>Sổ tay ôn tập trọng tâm cá nhân</span>
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Từ vựng chưa nhớ
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Đang hiển thị <span class="font-bold text-indigo-600" x-text="cards.length"></span> từ vựng được bạn đánh dấu sao để ôn tập lại.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <!-- Dropdown lọc theo từng bài học -->
                <form method="GET" action="{{ route('vocabularies.starred') }}" class="flex items-center gap-2">
                    <label for="lesson_id" class="sr-only">Lọc theo bài học</label>
                    <select
                        id="lesson_id"
                        name="lesson_id"
                        onchange="this.form.submit()"
                        class="rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-3.5 pr-9 text-sm font-medium text-slate-700 shadow-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                    >
                        <option value="">Tất cả 25 bài học</option>
                        @foreach ($lessons as $lessonItem)
                            <option value="{{ $lessonItem->id }}" @selected($selectedLessonId === $lessonItem->id)>
                                Bài {{ $lessonItem->lesson_number }}: {{ $lessonItem->title }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <!-- Chuyển chế độ Danh sách / Flashcard -->
                <div x-show="cards.length > 0" class="inline-flex rounded-2xl bg-slate-100 p-1.5 ring-1 ring-slate-200/80">
                    <button
                        type="button"
                        @click="mode = 'list'"
                        :class="mode === 'list' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-xs font-semibold transition sm:text-sm"
                    >
                        📋 Danh sách
                    </button>
                    <button
                        type="button"
                        @click="mode = 'flashcard'"
                        :class="mode === 'flashcard' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-xs font-semibold transition sm:text-sm"
                    >
                        🃏 Ôn tập Flashcard
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trạng thái trống -->
    <template x-if="cards.length === 0">
        <div class="rounded-3xl bg-white p-12 text-center shadow-sm ring-1 ring-slate-200/80">
            <div class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-50 text-3xl text-amber-500">
                ☆
            </div>
            <h2 class="mt-4 text-lg font-bold text-slate-900">
                Chưa có từ vựng nào được đánh dấu sao
            </h2>
            <p class="mx-auto mt-1.5 max-w-md text-sm text-slate-500">
                @if ($selectedLessonId)
                    Bạn chưa đánh dấu từ vựng nào trong bài học đã chọn, hoặc đã thuộc hết các từ đó!
                @else
                    Khi học 25 bài Minna no Nihongo, hãy bấm biểu tượng ngôi sao (★) ở các từ khó để lưu vào đây ôn tập lại.
                @endif
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                @if ($selectedLessonId)
                    <a
                        href="{{ route('vocabularies.starred') }}"
                        class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                    >
                        Xem tất cả các bài
                    </a>
                @endif
                <a
                    href="{{ route('home') }}"
                    class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
                >
                    Quay lại Lộ trình 25 bài
                </a>
            </div>
        </div>
    </template>

    <!-- Chế độ 1: Danh sách từ vựng đã gắn sao -->
    <div x-show="cards.length > 0 && mode === 'list'" class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
        <div class="divide-y divide-slate-100">
            <template x-for="vocab in cards" :key="vocab.id">
                <div class="flex flex-col gap-3 p-4 transition hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-4">
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span
                                x-show="vocab.lesson_number"
                                class="rounded-lg bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600"
                                x-text="`Bài ${vocab.lesson_number}`"
                            ></span>
                            <span class="font-jp text-lg font-bold text-slate-900 sm:text-xl" x-text="vocab.word"></span>
                            <span
                                x-show="vocab.reading && vocab.reading !== vocab.word"
                                class="font-jp rounded-lg bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700"
                                x-text="vocab.reading"
                            ></span>
                            <span
                                x-show="vocab.sino_vietnamese"
                                class="rounded-lg bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-amber-800 ring-1 ring-amber-200/70"
                                x-text="vocab.sino_vietnamese"
                            ></span>
                        </div>

                        <p class="text-sm font-semibold text-slate-700" x-text="vocab.meaning"></p>

                        <div x-show="vocab.example" class="flex items-start gap-2 text-xs text-slate-500">
                            <span class="mt-0.5 shrink-0 font-semibold text-slate-400">VD:</span>
                            <p class="font-jp leading-relaxed" x-text="vocab.example"></p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 self-end sm:self-center">
                        <button
                            type="button"
                            @click="speakJapanese(vocab.word || vocab.reading)"
                            title="Nghe phát âm tiếng Nhật"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                        >
                            <span>🔊</span>
                            <span>Nghe</span>
                        </button>

                        <button
                            type="button"
                            @click="toggleStar(vocab)"
                            :disabled="starringId === vocab.id"
                            title="Bỏ khỏi từ vựng chưa nhớ"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 shadow-sm transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700"
                        >
                            <span>★</span>
                            <span>Bỏ sao</span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Chế độ 2: Ôn tập Flashcard 3D ngay trên danh sách đã lọc -->
    <div x-show="cards.length > 0 && mode === 'flashcard'" x-cloak class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        @include('user.partials.flashcard-deck')
    </div>
</div>
@endsection

@push('scripts')
<script>
    function starredVocabApp(initialVocabs) {
        const initialList = initialVocabs || [];

        return {
            mode: 'list',
            originalCards: [...initialList],
            cards: [...initialList],
            cardIndex: 0,
            isFlipped: false,
            isShuffled: false,
            starringId: null,

            get currentCard() {
                return this.cards[this.cardIndex] || null;
            },

            flipCard() {
                window.flipFlashcard(this);
            },

            prevCard() {
                if (this.cards.length === 0) {
                    return;
                }
                this.isFlipped = false;
                this.cardIndex = (this.cardIndex - 1 + this.cards.length) % this.cards.length;
            },

            nextCard() {
                if (this.cards.length === 0) {
                    return;
                }
                this.isFlipped = false;
                this.cardIndex = (this.cardIndex + 1) % this.cards.length;
            },

            toggleShuffle() {
                window.toggleFlashcardShuffle(this);
            },

            async toggleStar(vocab) {
                if (!vocab || this.starringId === vocab.id) {
                    return;
                }
                this.starringId = vocab.id;
                try {
                    const data = await window.toggleVocabularyStar(vocab.id);
                    if (!data.starred) {
                        this.originalCards = this.originalCards.filter((item) => item.id !== vocab.id);
                        this.cards = this.cards.filter((item) => item.id !== vocab.id);
                        this.isFlipped = false;
                        if (this.cardIndex >= this.cards.length) {
                            this.cardIndex = Math.max(0, this.cards.length - 1);
                        }
                    }
                } catch (error) {
                    console.error(error);
                } finally {
                    this.starringId = null;
                }
            },

            handleKeydown(event) {
                if (this.mode !== 'flashcard') {
                    return;
                }
                window.handleFlashcardKeydown(event, this);
            },
        };
    }
</script>
@endpush
