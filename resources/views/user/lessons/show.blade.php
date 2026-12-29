@extends('layouts.app')

@section('title', "Bài {$lesson->lesson_number}: {$lesson->title} — Nihongo N5 AI")

@section('content')
<div
    x-data="lessonWorkspace({
        vocabs: @js($vocabItems),
        grammarCount: {{ $lesson->grammars->count() }}
    })"
    @keydown.window="handleKeydown($event)"
    class="grid grid-cols-1 gap-6 lg:grid-cols-12"
>
    <!-- CỘT TRÁI: Sidebar cố định 25 bài học -->
    <aside class="lg:col-span-4 xl:col-span-3">
        <div class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200/80 lg:sticky lg:top-20 lg:flex lg:max-h-[calc(100vh-6.5rem)] lg:flex-col">
            <div class="mb-3 flex items-center justify-between px-1">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-900">Lộ trình 25 bài</h2>
                    <p class="text-xs text-slate-500">Minna no Nihongo N5</p>
                </div>
                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
                    {{ $lessons->count() }} bài
                </span>
            </div>

            <!-- Ô tìm kiếm lọc nhanh -->
            <div class="relative mb-3">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.6 10.6Z" />
                    </svg>
                </span>
                <input
                    type="text"
                    x-model="lessonQuery"
                    placeholder="Tìm bài học..."
                    class="w-full rounded-xl border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                >
            </div>

            <!-- Danh sách 25 bài -->
            <nav class="max-h-72 space-y-1.5 overflow-y-auto pr-1 lg:max-h-none lg:flex-1" aria-label="Danh sách 25 bài học">
                @foreach ($lessons as $item)
                    @php
                        $isCurrent = $item->id === $lesson->id;
                        $searchText = mb_strtolower("Bài {$item->lesson_number} {$item->title}");
                    @endphp
                    <a
                        href="{{ route('lessons.show', $item) }}"
                        x-show="matchesLesson(@js($searchText))"
                        class="group flex items-start gap-3 rounded-2xl border px-3 py-2.5 transition {{ $isCurrent
                            ? 'border-indigo-300 bg-indigo-50/90 text-indigo-900 shadow-sm'
                            : 'border-transparent text-slate-700 hover:border-slate-200 hover:bg-slate-50' }}"
                    >
                        <span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-xl text-xs font-bold {{ $isCurrent
                            ? 'bg-indigo-600 text-white'
                            : 'bg-slate-100 text-slate-600 group-hover:bg-indigo-100 group-hover:text-indigo-700' }}">
                            {{ $item->lesson_number }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold {{ $isCurrent ? 'text-indigo-900' : 'text-slate-800' }}">
                                Bài {{ $item->lesson_number }}: {{ $item->title }}
                            </p>
                            <p class="mt-0.5 text-[11px] {{ $isCurrent ? 'text-indigo-600' : 'text-slate-400' }}">
                                {{ $item->vocabularies_count }} từ vựng • {{ $item->grammars_count }} ngữ pháp
                            </p>
                        </div>
                    </a>
                @endforeach
            </nav>
        </div>
    </aside>

    <!-- CỘT PHẢI: Khu vực học tập chính -->
    <section class="space-y-6 lg:col-span-8 xl:col-span-9">
        <!-- Header bài học hiện tại -->
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-indigo-600 px-3 py-1 text-xs font-bold text-white">
                            Bài {{ $lesson->lesson_number }} / 25
                        </span>
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            {{ $lesson->vocabularies->count() }} từ vựng
                        </span>
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            {{ $lesson->grammars->count() }} mẫu ngữ pháp
                        </span>
                    </div>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        {{ $lesson->title }}
                    </h1>

                    @if ($lesson->description)
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            {{ $lesson->description }}
                        </p>
                    @endif
                </div>

                <!-- Chuyển nhanh Bài trước / Bài sau -->
                <div class="flex shrink-0 items-center gap-2">
                    @if ($previousLesson)
                        <a
                            href="{{ route('lessons.show', $previousLesson) }}"
                            class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                        >
                            ← Bài {{ $previousLesson->lesson_number }}
                        </a>
                    @endif
                    @if ($nextLesson)
                        <a
                            href="{{ route('lessons.show', $nextLesson) }}"
                            class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                        >
                            Bài {{ $nextLesson->lesson_number }} →
                        </a>
                    @endif
                </div>
            </div>

            <!-- 3 Tab chính của bài học -->
            <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                <button
                    type="button"
                    @click="activeTab = 'vocab'"
                    :class="activeTab === 'vocab'
                        ? 'bg-indigo-600 text-white shadow-sm'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70 hover:text-slate-900'"
                    class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-semibold transition"
                >
                    <span>📖</span>
                    <span>Từ vựng</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 'grammar'"
                    :class="activeTab === 'grammar'
                        ? 'bg-indigo-600 text-white shadow-sm'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70 hover:text-slate-900'"
                    class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-semibold transition"
                >
                    <span>🧩</span>
                    <span>Ngữ pháp</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 'ai'"
                    :class="activeTab === 'ai'
                        ? 'bg-indigo-600 text-white shadow-sm'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70 hover:text-slate-900'"
                    class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-semibold transition"
                >
                    <span>✨</span>
                    <span>Bài tập luyện tập AI</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: TỪ VỰNG -->
        <div x-show="activeTab === 'vocab'" class="space-y-6">
            <!-- Thanh công cụ 3 chế độ học trong Tab Từ vựng -->
            <div class="flex flex-col gap-3 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200/80 sm:flex-row sm:items-center sm:justify-between">
                <div class="inline-flex flex-wrap gap-1.5 rounded-2xl bg-slate-100 p-1.5">
                    <button
                        type="button"
                        @click="vocabMode = 'list'"
                        :class="vocabMode === 'list' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-xs font-semibold transition sm:text-sm"
                    >
                        📋 Danh sách từ vựng
                    </button>
                    <button
                        type="button"
                        @click="vocabMode = 'flashcard'"
                        :class="vocabMode === 'flashcard' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-xs font-semibold transition sm:text-sm"
                    >
                        🃏 Thẻ Flashcard 3D
                    </button>
                    <button
                        type="button"
                        @click="switchToMatching()"
                        :class="vocabMode === 'matching' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-xs font-semibold transition sm:text-sm"
                    >
                        🎯 Game Nối từ
                    </button>
                </div>

                <!-- Lọc từ vựng khi ở chế độ Danh sách -->
                <div x-show="vocabMode === 'list'" class="relative sm:w-64">
                    <input
                        type="text"
                        x-model="vocabSearch"
                        placeholder="Lọc nhanh từ vựng..."
                        class="w-full rounded-xl border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                    >
                </div>
            </div>

            <!-- Chế độ 1: Danh sách từ vựng -->
            <div x-show="vocabMode === 'list'" class="space-y-5">
                @if ($vocabEmbedUrl)
                    <div class="overflow-hidden rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
                        <div class="mb-3 flex items-center gap-2">
                            <span class="rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-600">▶ Video bài giảng</span>
                            <h3 class="text-sm font-bold text-slate-900">Hướng dẫn Từ vựng Bài {{ $lesson->lesson_number }}</h3>
                        </div>
                        <div class="aspect-video overflow-hidden rounded-2xl bg-slate-900">
                            <iframe
                                src="{{ $vocabEmbedUrl }}"
                                title="Video bài giảng Từ vựng Bài {{ $lesson->lesson_number }}"
                                class="h-full w-full"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                @endif

                <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
                    <template x-if="filteredVocabs.length === 0">
                        <div class="p-10 text-center text-sm text-slate-500">
                            Không tìm thấy từ vựng phù hợp.
                        </div>
                    </template>

                    <div class="divide-y divide-slate-100">
                        <template x-for="vocab in filteredVocabs" :key="vocab.id">
                            <div class="flex flex-col gap-3 p-4 transition hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-4">
                                <div class="min-w-0 flex-1 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2.5">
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
                                        <span class="hidden sm:inline">Nghe</span>
                                    </button>

                                    <button
                                        type="button"
                                        @click="toggleStar(vocab)"
                                        :disabled="starringId === vocab.id"
                                        :title="vocab.starred ? 'Bỏ khỏi từ vựng chưa nhớ' : 'Lưu vào từ vựng chưa nhớ'"
                                        :class="vocab.starred
                                            ? 'border-amber-300 bg-amber-50 text-amber-600'
                                            : 'border-slate-200 bg-white text-slate-400 hover:border-amber-300 hover:text-amber-500'"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border text-lg shadow-sm transition"
                                    >
                                        <span x-text="vocab.starred ? '★' : '☆'"></span>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Chế độ 2: Thẻ Flashcard 3D -->
            <div x-show="vocabMode === 'flashcard'" x-cloak class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                @include('user.partials.flashcard-deck')
            </div>

            <!-- Chế độ 3: Game Nối từ -->
            <div x-show="vocabMode === 'matching'" x-cloak class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Game Nối từ (Matching Game)</h3>
                        <p class="text-xs text-slate-500">Chọn 1 thẻ tiếng Nhật bên trái và ghép với nghĩa tiếng Việt tương ứng bên phải.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                            ⏱️ <span x-text="formatSeconds(elapsedSeconds)"></span>
                        </div>
                        <div class="rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                            ✓ <span x-text="`${matchedIds.length} / ${gamePairs.length}`"></span> cặp
                        </div>
                        <button
                            type="button"
                            @click="initMatchingGame()"
                            class="rounded-xl bg-indigo-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                        >
                            🔄 Ván mới
                        </button>
                    </div>
                </div>

                <!-- Banner hoàn thành Game -->
                <div
                    x-show="isGameCompleted"
                    x-cloak
                    class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-center"
                >
                    <p class="text-lg font-bold text-emerald-800">🎉 Tuyệt vời! Bạn đã ghép đúng tất cả các cặp từ!</p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Thời gian hoàn thành: <span class="font-bold" x-text="formatSeconds(elapsedSeconds)"></span> •
                        Số lần chọn nhầm: <span class="font-bold" x-text="wrongAttempts"></span>
                    </p>
                    <button
                        type="button"
                        @click="initMatchingGame()"
                        class="mt-3 inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700"
                    >
                        Chơi lại bộ từ khác
                    </button>
                </div>

                <!-- Lưới 2 cột ghép cặp -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6">
                    <!-- Cột trái: Tiếng Nhật -->
                    <div class="space-y-2.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tiếng Nhật</p>
                        <template x-for="item in leftCards" :key="'left-' + item.id">
                            <button
                                type="button"
                                @click="selectLeft(item.id)"
                                :disabled="matchedIds.includes(item.id)"
                                :class="{
                                    'border-emerald-400 bg-emerald-50 text-emerald-800 cursor-default': matchedIds.includes(item.id),
                                    'border-rose-400 bg-rose-50 text-rose-800 ring-2 ring-rose-300': mismatchLeft === item.id,
                                    'border-indigo-500 bg-indigo-50 text-indigo-900 ring-2 ring-indigo-500/30': selectedLeftId === item.id && mismatchLeft !== item.id && !matchedIds.includes(item.id),
                                    'border-slate-200 bg-white text-slate-800 hover:border-indigo-300 hover:bg-slate-50': selectedLeftId !== item.id && !matchedIds.includes(item.id) && mismatchLeft !== item.id
                                }"
                                class="flex w-full items-center justify-between rounded-2xl border px-4 py-3 text-left shadow-sm transition"
                            >
                                <div>
                                    <span class="font-jp text-base font-bold" x-text="item.word"></span>
                                    <span
                                        x-show="item.reading && item.reading !== item.word"
                                        class="font-jp ml-2 text-xs text-slate-500"
                                        x-text="`(${item.reading})`"
                                    ></span>
                                </div>
                                <span x-show="matchedIds.includes(item.id)" class="text-sm font-bold text-emerald-600">✓</span>
                            </button>
                        </template>
                    </div>

                    <!-- Cột phải: Nghĩa tiếng Việt -->
                    <div class="space-y-2.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nghĩa tiếng Việt</p>
                        <template x-for="item in rightCards" :key="'right-' + item.id">
                            <button
                                type="button"
                                @click="selectRight(item.id)"
                                :disabled="matchedIds.includes(item.id)"
                                :class="{
                                    'border-emerald-400 bg-emerald-50 text-emerald-800 cursor-default': matchedIds.includes(item.id),
                                    'border-rose-400 bg-rose-50 text-rose-800 ring-2 ring-rose-300': mismatchRight === item.id,
                                    'border-indigo-500 bg-indigo-50 text-indigo-900 ring-2 ring-indigo-500/30': selectedRightId === item.id && mismatchRight !== item.id && !matchedIds.includes(item.id),
                                    'border-slate-200 bg-white text-slate-800 hover:border-indigo-300 hover:bg-slate-50': selectedRightId !== item.id && !matchedIds.includes(item.id) && mismatchRight !== item.id
                                }"
                                class="flex w-full items-center justify-between rounded-2xl border px-4 py-3 text-left text-sm font-medium shadow-sm transition"
                            >
                                <span x-text="item.meaning"></span>
                                <span x-show="matchedIds.includes(item.id)" class="text-sm font-bold text-emerald-600">✓</span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: NGỮ PHÁP (Accordion) -->
        <div x-show="activeTab === 'grammar'" x-cloak class="space-y-5">
            @if ($grammarEmbedUrl)
                <div class="overflow-hidden rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
                    <div class="mb-3 flex items-center gap-2">
                        <span class="rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-600">▶ Video bài giảng</span>
                        <h3 class="text-sm font-bold text-slate-900">Giảng giải Ngữ pháp Bài {{ $lesson->lesson_number }}</h3>
                    </div>
                    <div class="aspect-video overflow-hidden rounded-2xl bg-slate-900">
                        <iframe
                            src="{{ $grammarEmbedUrl }}"
                            title="Video bài giảng Ngữ pháp Bài {{ $lesson->lesson_number }}"
                            class="h-full w-full"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            @endif

            @if ($lesson->grammars->isEmpty())
                <div class="rounded-3xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200/80">
                    <p class="text-base font-semibold text-slate-700">Bài học này tập trung luyện tập tổng hợp.</p>
                    <p class="mt-1 text-sm text-slate-500">Chưa có mẫu ngữ pháp riêng được gán cho bài này.</p>
                </div>
            @else
                <div class="flex items-center justify-between rounded-2xl bg-white px-5 py-3 shadow-sm ring-1 ring-slate-200/80">
                    <p class="text-sm font-semibold text-slate-700">
                        Tổng cộng <span class="text-indigo-600">{{ $lesson->grammars->count() }}</span> mẫu ngữ pháp trọng tâm
                    </p>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="openGrammars = {{ json_encode($lesson->grammars->pluck('id')->all()) }}"
                            class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Mở tất cả
                        </button>
                        <button
                            type="button"
                            @click="openGrammars = []"
                            class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Thu gọn
                        </button>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach ($lesson->grammars as $index => $grammar)
                        <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
                            <button
                                type="button"
                                @click="toggleGrammar({{ $grammar->id }})"
                                class="flex w-full items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-slate-50/80"
                            >
                                <div class="flex items-center gap-3.5">
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-xs font-bold text-indigo-700">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <h3 class="font-jp text-base font-bold text-slate-900 sm:text-lg">
                                            {{ $grammar->pattern }}
                                        </h3>
                                        <p class="mt-0.5 text-xs font-medium text-slate-500 sm:text-sm">
                                            {{ $grammar->meaning }}
                                        </p>
                                    </div>
                                </div>

                                <svg
                                    :class="isGrammarOpen({{ $grammar->id }}) ? 'rotate-180 text-indigo-600' : 'text-slate-400'"
                                    class="h-5 w-5 shrink-0 transition-transform duration-200"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div
                                x-show="isGrammarOpen({{ $grammar->id }})"
                                x-cloak
                                class="space-y-4 border-t border-slate-100 bg-slate-50/50 px-6 py-5 text-sm"
                            >
                                @if ($grammar->connection)
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Cách kết nối</p>
                                        <p class="font-jp mt-1 rounded-xl border border-indigo-100 bg-white px-4 py-2.5 font-medium text-slate-800">
                                            {{ $grammar->connection }}
                                        </p>
                                    </div>
                                @endif

                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Ý nghĩa</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $grammar->meaning }}</p>
                                </div>

                                @if ($grammar->usage_notes)
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Giải thích &amp; Lưu ý sử dụng</p>
                                        <p class="mt-1 leading-relaxed text-slate-700">{{ $grammar->usage_notes }}</p>
                                    </div>
                                @endif

                                @if ($grammar->examples)
                                    <div>
                                        <p class="mb-2 text-xs font-bold uppercase tracking-wider text-emerald-700">Câu ví dụ minh họa</p>
                                        <div class="space-y-2">
                                            @foreach (array_filter(explode("\n", $grammar->examples)) as $exampleLine)
                                                <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white px-4 py-2.5">
                                                    <span class="font-jp text-slate-800">{{ $exampleLine }}</span>
                                                    <button
                                                        type="button"
                                                        @click="speakJapanese(@js($exampleLine))"
                                                        title="Nghe phát âm ví dụ"
                                                        class="shrink-0 rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                                                    >
                                                        🔊 Nghe
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB 3: BÀI TẬP LUYỆN TẬP AI -->
        <div x-show="activeTab === 'ai'" x-cloak class="space-y-6">
            <!-- Bảng điều khiển sinh đề AI -->
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200">
                            <span>✨</span>
                            <span>Google Gemini AI • Chuẩn JLPT N5</span>
                        </div>
                        <h3 class="mt-3 text-xl font-bold text-slate-900 sm:text-2xl">
                            Bài tập Luyện tập AI — Bài {{ $lesson->lesson_number }}
                        </h3>
                        <p class="mt-1.5 text-sm text-slate-600">
                            Hệ thống tự động tạo câu hỏi trắc nghiệm bám sát từ vựng và ngữ pháp của Bài {{ $lesson->lesson_number }}, không trùng lặp trong phiên.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="inline-flex items-center gap-1 rounded-2xl border border-slate-200 bg-slate-50 p-1.5">
                            <span class="px-2.5 text-xs font-semibold text-slate-500">Số câu:</span>
                            <button
                                type="button"
                                @click="aiQuestionCount = 5"
                                :disabled="aiLoading"
                                :class="aiQuestionCount === 5 ? 'bg-white text-indigo-700 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-xl px-3.5 py-1.5 text-xs transition sm:text-sm"
                            >
                                5 câu
                            </button>
                            <button
                                type="button"
                                @click="aiQuestionCount = 10"
                                :disabled="aiLoading"
                                :class="aiQuestionCount === 10 ? 'bg-white text-indigo-700 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-xl px-3.5 py-1.5 text-xs transition sm:text-sm"
                            >
                                10 câu
                            </button>
                        </div>

                        <button
                            type="button"
                            @click="generateAiQuiz()"
                            :disabled="aiLoading"
                            class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <svg x-show="aiLoading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                            </svg>
                            <span x-show="!aiLoading">✨</span>
                            <span x-text="aiLoading ? 'Đang tạo bộ câu hỏi...' : 'Tạo bài tập bằng AI'"></span>
                        </button>
                    </div>
                </div>

                <!-- Thông báo lỗi API nếu có -->
                <div
                    x-show="aiError"
                    x-cloak
                    class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"
                    role="alert"
                >
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 font-bold">⚠</span>
                        <span x-text="aiError"></span>
                    </div>
                </div>
            </div>

            <!-- Trạng thái Loading -->
            <div
                x-show="aiLoading"
                x-cloak
                class="rounded-3xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200/80"
            >
                <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="h-7 w-7 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                    </svg>
                </div>
                <h4 class="mt-4 text-base font-bold text-slate-900">Gemini AI đang biên soạn đề luyện tập...</h4>
                <p class="mt-1 text-sm text-slate-500">
                    Đang phân bổ <span x-text="aiQuestionCount"></span> câu hỏi theo cấu trúc Mondai JLPT N5 cho Bài {{ $lesson->lesson_number }}.
                </p>
            </div>

            <!-- Khu vực làm bài trắc nghiệm AI -->
            <div x-show="!aiLoading && aiQuestions.length > 0" x-cloak class="space-y-5">
                <!-- Thanh tiến độ & gợi ý phím tắt -->
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white px-5 py-3.5 shadow-sm ring-1 ring-slate-200/80">
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-indigo-700" x-text="`Đã làm: ${aiAnsweredCount} / ${aiQuestions.length} câu`"></span>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700" x-text="`Đúng: ${aiScore}`"></span>
                    </div>
                    <p class="text-xs text-slate-500">
                        Phím tắt: nhấn <kbd class="rounded border border-slate-300 bg-slate-50 px-1.5 py-0.5 font-mono text-[11px] font-semibold text-slate-700">1</kbd>
                        <kbd class="rounded border border-slate-300 bg-slate-50 px-1.5 py-0.5 font-mono text-[11px] font-semibold text-slate-700">2</kbd>
                        <kbd class="rounded border border-slate-300 bg-slate-50 px-1.5 py-0.5 font-mono text-[11px] font-semibold text-slate-700">3</kbd>
                        <kbd class="rounded border border-slate-300 bg-slate-50 px-1.5 py-0.5 font-mono text-[11px] font-semibold text-slate-700">4</kbd>
                        để chọn nhanh đáp án A, B, C, D
                    </p>
                </div>

                <!-- Danh sách từng câu hỏi -->
                <template x-for="(question, qIdx) in aiQuestions" :key="qIdx">
                    <div
                        :class="activeQuizIndex === qIdx && question.selected === null
                            ? 'ring-2 ring-indigo-500/70'
                            : 'ring-1 ring-slate-200/80'"
                        class="rounded-3xl bg-white p-6 shadow-sm transition"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-xl bg-indigo-600 px-3 py-1 text-xs font-bold text-white" x-text="`Câu ${qIdx + 1}`"></span>
                                <span class="inline-flex items-center rounded-xl bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200/70" x-text="question.mondai_type"></span>
                            </div>

                            <button
                                type="button"
                                @click="speakJapanese(question.question_text)"
                                title="Nghe đọc câu hỏi"
                                class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                            >
                                <span>🔊</span>
                                <span>Nghe</span>
                            </button>
                        </div>

                        <p class="font-jp mt-4 text-base font-bold leading-relaxed text-slate-900 sm:text-lg" x-text="question.question_text"></p>

                        <!-- 4 lựa chọn A / B / C / D -->
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <template x-for="(opt, optIdx) in [
                                { key: 'A', num: '1', text: question.option_a },
                                { key: 'B', num: '2', text: question.option_b },
                                { key: 'C', num: '3', text: question.option_c },
                                { key: 'D', num: '4', text: question.option_d }
                            ]" :key="opt.key">
                                <button
                                    type="button"
                                    @click="selectQuizOption(qIdx, opt.key)"
                                    :disabled="question.selected !== null"
                                    :class="{
                                        'border-emerald-500 bg-emerald-50 text-emerald-900 ring-2 ring-emerald-200': question.selected !== null && opt.key === question.correct_answer,
                                        'border-rose-500 bg-rose-50 text-rose-900 ring-2 ring-rose-200': question.selected === opt.key && opt.key !== question.correct_answer,
                                        'border-slate-200 bg-slate-50/70 text-slate-400 opacity-70': question.selected !== null && opt.key !== question.correct_answer && opt.key !== question.selected,
                                        'border-slate-200 bg-white text-slate-800 hover:border-indigo-300 hover:bg-indigo-50/40': question.selected === null
                                    }"
                                    class="flex items-center justify-between gap-3 rounded-2xl border px-4 py-3 text-left text-sm font-medium transition"
                                >
                                    <div class="flex items-center gap-3">
                                        <span
                                            :class="{
                                                'bg-emerald-600 text-white': question.selected !== null && opt.key === question.correct_answer,
                                                'bg-rose-600 text-white': question.selected === opt.key && opt.key !== question.correct_answer,
                                                'bg-slate-100 text-slate-700': question.selected === null || (opt.key !== question.correct_answer && opt.key !== question.selected)
                                            }"
                                            class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-bold"
                                            x-text="opt.key"
                                        ></span>
                                        <span class="font-jp" x-text="opt.text"></span>
                                    </div>

                                    <span x-show="question.selected === null" class="text-[11px] font-semibold text-slate-400" x-text="`[${opt.num}]`"></span>
                                    <span x-show="question.selected !== null && opt.key === question.correct_answer" class="font-bold text-emerald-600">✓</span>
                                    <span x-show="question.selected === opt.key && opt.key !== question.correct_answer" class="font-bold text-rose-600">✕</span>
                                </button>
                            </template>
                        </div>

                        <!-- Khung giải thích chi tiết sau khi chọn -->
                        <div
                            x-show="question.selected !== null"
                            x-cloak
                            :class="question.selected === question.correct_answer
                                ? 'border-emerald-200 bg-emerald-50/70 text-emerald-950'
                                : 'border-rose-200 bg-rose-50/70 text-rose-950'"
                            class="mt-4 rounded-2xl border p-4 text-sm leading-relaxed"
                        >
                            <p class="font-bold">
                                <span x-show="question.selected === question.correct_answer">✅ Chính xác!</span>
                                <span x-show="question.selected !== question.correct_answer" x-text="`❌ Chưa đúng! Đáp án đúng là ${question.correct_answer}.`"></span>
                            </p>
                            <p class="mt-1.5 text-slate-700">
                                <span class="font-semibold text-slate-900">Giải thích chi tiết:</span>
                                <span x-text="question.explanation"></span>
                            </p>
                        </div>
                    </div>
                </template>

                <!-- Bảng tổng kết điểm số khi hoàn thành tất cả câu -->
                <div
                    x-show="isAiQuizCompleted"
                    x-cloak
                    class="rounded-3xl border border-indigo-200 bg-gradient-to-br from-indigo-50 via-white to-slate-50 p-6 text-center shadow-sm sm:p-8"
                >
                    <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Kết quả luyện tập AI</p>
                    <h4 class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">
                        Bạn đạt <span class="text-indigo-600" x-text="`${aiScore} / ${aiQuestions.length}`"></span> câu đúng
                        (<span x-text="`${Math.round((aiScore / aiQuestions.length) * 100)}%`"></span>)
                    </h4>
                    <p class="mt-1.5 text-sm text-slate-600">
                        <span x-show="aiWrongQuestions.length === 0">Xuất sắc! Bạn đã nắm vững toàn bộ kiến thức trong bộ câu hỏi này.</span>
                        <span x-show="aiWrongQuestions.length > 0" x-text="`Bạn có ${aiWrongQuestions.length} câu làm sai. Hãy ôn lại ngay để ghi nhớ sâu hơn nhé!`"></span>
                    </p>

                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <button
                            type="button"
                            x-show="aiWrongQuestions.length > 0"
                            @click="retryWrongAiQuestions()"
                            class="inline-flex items-center gap-2 rounded-2xl border border-amber-300 bg-amber-50 px-5 py-2.5 text-sm font-semibold text-amber-800 shadow-sm transition hover:bg-amber-100"
                        >
                            <span>🔁</span>
                            <span x-text="`Làm lại các câu làm sai (${aiWrongQuestions.length})`"></span>
                        </button>

                        <button
                            type="button"
                            @click="generateAiQuiz()"
                            :disabled="aiLoading"
                            class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 disabled:opacity-60"
                        >
                            <span>✨</span>
                            <span>Sinh bộ câu hỏi mới (Không trùng lặp)</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function lessonWorkspace(config) {
        const defaultFirstGrammar = @json($lesson->grammars->first()?->id);

        return {
            lessonQuery: '',
            activeTab: 'vocab',
            vocabMode: 'list',
            vocabSearch: '',
            starringId: null,

            originalCards: [...(config.vocabs || [])],
            cards: [...(config.vocabs || [])],
            cardIndex: 0,
            isFlipped: false,
            isShuffled: false,

            openGrammars: defaultFirstGrammar ? [defaultFirstGrammar] : [],

            // AI Quiz state
            aiQuizUrl: @js(route('lessons.ai-quiz', $lesson)),
            aiQuestionCount: 5,
            aiLoading: false,
            aiError: null,
            aiQuestions: [],
            activeQuizIndex: 0,
            aiHistoryCount: @js(count(session("ai_quiz_history_{$lesson->id}", []))),

            // Matching game state
            gamePairs: [],
            leftCards: [],
            rightCards: [],
            selectedLeftId: null,
            selectedRightId: null,
            matchedIds: [],
            mismatchLeft: null,
            mismatchRight: null,
            wrongAttempts: 0,
            elapsedSeconds: 0,
            timerHandle: null,

            matchesLesson(text) {
                if (!this.lessonQuery.trim()) {
                    return true;
                }
                return text.includes(this.lessonQuery.trim().toLowerCase());
            },

            get filteredVocabs() {
                const q = this.vocabSearch.trim().toLowerCase();
                if (!q) {
                    return this.originalCards;
                }
                return this.originalCards.filter((v) =>
                    (v.word || '').toLowerCase().includes(q)
                    || (v.reading || '').toLowerCase().includes(q)
                    || (v.sino_vietnamese || '').toLowerCase().includes(q)
                    || (v.meaning || '').toLowerCase().includes(q)
                );
            },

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
                    vocab.starred = data.starred;
                } catch (error) {
                    console.error(error);
                } finally {
                    this.starringId = null;
                }
            },

            get aiAnsweredCount() {
                return this.aiQuestions.filter((q) => q.selected !== null).length;
            },

            get aiScore() {
                return this.aiQuestions.filter((q) => q.selected === q.correct_answer).length;
            },

            get aiWrongQuestions() {
                return this.aiQuestions.filter((q) => q.selected !== null && q.selected !== q.correct_answer);
            },

            get isAiQuizCompleted() {
                return this.aiQuestions.length > 0 && this.aiAnsweredCount === this.aiQuestions.length;
            },

            async generateAiQuiz() {
                if (this.aiLoading) {
                    return;
                }

                this.aiLoading = true;
                this.aiError = null;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(this.aiQuizUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            count: this.aiQuestionCount,
                        }),
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        this.aiError = data.message || 'Không thể sinh bài tập từ Gemini AI. Vui lòng thử lại.';
                        return;
                    }

                    this.aiQuestions = (data.questions || []).map((q) => ({
                        ...q,
                        selected: null,
                    }));
                    this.activeQuizIndex = 0;
                    if (typeof data.history_count === 'number') {
                        this.aiHistoryCount = data.history_count;
                    }
                } catch (error) {
                    this.aiError = 'Lỗi kết nối mạng khi gọi API sinh bài tập. Vui lòng kiểm tra lại kết nối.';
                } finally {
                    this.aiLoading = false;
                }
            },

            selectQuizOption(qIdx, letter) {
                const question = this.aiQuestions[qIdx];
                if (!question || question.selected !== null) {
                    return;
                }

                question.selected = letter;

                const nextUnanswered = this.aiQuestions.findIndex((q, idx) => idx > qIdx && q.selected === null);
                if (nextUnanswered !== -1) {
                    this.activeQuizIndex = nextUnanswered;
                } else {
                    const anyUnanswered = this.aiQuestions.findIndex((q) => q.selected === null);
                    if (anyUnanswered !== -1) {
                        this.activeQuizIndex = anyUnanswered;
                    }
                }
            },

            retryWrongAiQuestions() {
                const wrong = this.aiWrongQuestions;
                if (wrong.length === 0) {
                    return;
                }

                this.aiQuestions = wrong.map((q) => ({
                    ...q,
                    selected: null,
                }));
                this.activeQuizIndex = 0;
            },

            handleKeydown(event) {
                if (this.activeTab === 'vocab' && this.vocabMode === 'flashcard') {
                    window.handleFlashcardKeydown(event, this);
                    return;
                }

                if (this.activeTab === 'ai' && !this.aiLoading && this.aiQuestions.length > 0) {
                    const tag = event.target?.tagName;
                    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tag)) {
                        return;
                    }

                    const keyMap = { '1': 'A', '2': 'B', '3': 'C', '4': 'D' };
                    const letter = keyMap[event.key];
                    if (letter) {
                        event.preventDefault();
                        this.selectQuizOption(this.activeQuizIndex, letter);
                    }
                }
            },

            switchToMatching() {
                this.vocabMode = 'matching';
                if (this.gamePairs.length === 0) {
                    this.initMatchingGame();
                }
            },

            initMatchingGame() {
                clearInterval(this.timerHandle);
                const pool = [...this.cards];
                for (let i = pool.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [pool[i], pool[j]] = [pool[j], pool[i]];
                }

                const count = Math.min(8, pool.length);
                this.gamePairs = pool.slice(0, count);
                this.leftCards = [...this.gamePairs];
                this.rightCards = [...this.gamePairs];

                for (let i = this.rightCards.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [this.rightCards[i], this.rightCards[j]] = [this.rightCards[j], this.rightCards[i]];
                }

                this.selectedLeftId = null;
                this.selectedRightId = null;
                this.matchedIds = [];
                this.mismatchLeft = null;
                this.mismatchRight = null;
                this.wrongAttempts = 0;
                this.elapsedSeconds = 0;

                if (count > 0) {
                    this.timerHandle = setInterval(() => {
                        this.elapsedSeconds++;
                    }, 1000);
                }
            },

            selectLeft(id) {
                if (this.matchedIds.includes(id) || this.mismatchLeft !== null) {
                    return;
                }
                this.selectedLeftId = this.selectedLeftId === id ? null : id;
                this.checkMatch();
            },

            selectRight(id) {
                if (this.matchedIds.includes(id) || this.mismatchRight !== null) {
                    return;
                }
                this.selectedRightId = this.selectedRightId === id ? null : id;
                this.checkMatch();
            },

            checkMatch() {
                if (this.selectedLeftId === null || this.selectedRightId === null) {
                    return;
                }

                if (this.selectedLeftId === this.selectedRightId) {
                    this.matchedIds.push(this.selectedLeftId);
                    const matched = this.gamePairs.find((p) => p.id === this.selectedLeftId);
                    if (matched) {
                        window.speakJapanese(matched.word || matched.reading);
                    }
                    this.selectedLeftId = null;
                    this.selectedRightId = null;

                    if (this.isGameCompleted) {
                        clearInterval(this.timerHandle);
                    }
                } else {
                    this.wrongAttempts++;
                    this.mismatchLeft = this.selectedLeftId;
                    this.mismatchRight = this.selectedRightId;
                    setTimeout(() => {
                        this.mismatchLeft = null;
                        this.mismatchRight = null;
                        this.selectedLeftId = null;
                        this.selectedRightId = null;
                    }, 500);
                }
            },

            get isGameCompleted() {
                return this.gamePairs.length > 0 && this.matchedIds.length === this.gamePairs.length;
            },

            formatSeconds(sec) {
                const m = String(Math.floor(sec / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                return `${m}:${s}`;
            },

            toggleGrammar(id) {
                if (this.openGrammars.includes(id)) {
                    this.openGrammars = this.openGrammars.filter((item) => item !== id);
                } else {
                    this.openGrammars.push(id);
                }
            },

            isGrammarOpen(id) {
                return this.openGrammars.includes(id);
            },
        };
    }
</script>
@endpush
