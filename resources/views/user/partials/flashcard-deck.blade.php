<div x-show="cards.length > 0" class="space-y-5">
    <!-- Thanh tiến độ & Nút xáo trộn -->
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-3">
        <div class="flex items-center gap-3">
            <span class="text-sm font-bold text-indigo-700" x-text="`Thẻ ${cardIndex + 1} / ${cards.length}`"></span>
            <div class="h-2 w-28 overflow-hidden rounded-full bg-slate-200 sm:w-44">
                <div
                    class="h-full rounded-full bg-indigo-600 transition-all duration-300"
                    :style="`width: ${((cardIndex + 1) / cards.length) * 100}%`"
                ></div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="hidden text-xs text-slate-400 sm:inline">
                Phím tắt: <kbd class="rounded border border-slate-300 bg-white px-1.5 py-0.5 font-mono text-[11px] text-slate-600">Space</kbd> lật •
                <kbd class="rounded border border-slate-300 bg-white px-1.5 py-0.5 font-mono text-[11px] text-slate-600">←</kbd>
                <kbd class="rounded border border-slate-300 bg-white px-1.5 py-0.5 font-mono text-[11px] text-slate-600">→</kbd> chuyển thẻ
            </span>
            <button
                type="button"
                @click="toggleShuffle()"
                :aria-pressed="isShuffled.toString()"
                :class="isShuffled
                    ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm hover:bg-indigo-700'
                    : 'border-slate-200 bg-white text-slate-700 shadow-sm hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700'"
                class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-semibold transition"
            >
                <span>🔀</span>
                <span x-text="isShuffled ? 'Đang xáo trộn' : 'Xáo trộn'"></span>
            </button>
        </div>
    </div>

    <!-- Khung thẻ 3D -->
    <div class="perspective-1000 mx-auto max-w-2xl">
        <div
            @click="flipCard()"
            :class="isFlipped ? 'rotate-y-180' : ''"
            class="transform-style-3d relative min-h-[320px] w-full cursor-pointer select-none transition-transform duration-500 sm:min-h-[360px]"
        >
            <!-- Mặt trước: Kanji / Kana -->
            <div class="backface-hidden absolute inset-0 flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-8">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                        Mặt trước • Tiếng Nhật
                    </span>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click.stop="speakJapanese(currentCard?.word || currentCard?.reading)"
                            title="Nghe phát âm"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                        >
                            🔊
                        </button>
                        <button
                            type="button"
                            @click.stop="toggleStar(currentCard)"
                            :title="currentCard?.starred ? 'Bỏ đánh dấu sao' : 'Đánh dấu chưa nhớ'"
                            :class="currentCard?.starred ? 'border-amber-300 bg-amber-50 text-amber-500' : 'border-slate-200 bg-slate-50 text-slate-400 hover:text-amber-500'"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border text-lg transition"
                        >
                            <span x-text="currentCard?.starred ? '★' : '☆'"></span>
                        </button>
                    </div>
                </div>

                <div class="my-auto text-center">
                    <p
                        class="font-jp text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl"
                        x-text="currentCard?.word"
                    ></p>
                    <p
                        x-show="currentCard?.lesson_number"
                        class="mt-3 text-xs font-medium text-slate-400"
                        x-text="`Bài ${currentCard?.lesson_number}`"
                    ></p>
                </div>

                <p class="text-center text-xs font-medium text-slate-400">
                    Nhấp vào thẻ hoặc nhấn <span class="font-semibold text-slate-600">Space</span> để xem nghĩa
                </p>
            </div>

            <!-- Mặt sau: Reading + Hán Việt + Nghĩa + Ví dụ -->
            <div class="backface-hidden rotate-y-180 absolute inset-0 flex flex-col justify-between rounded-3xl border border-indigo-200 bg-gradient-to-br from-indigo-50/80 via-white to-slate-50 p-6 shadow-md sm:p-8">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-indigo-600 px-3 py-1 text-xs font-semibold text-white">
                        Mặt sau • Nghĩa &amp; Ví dụ
                    </span>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click.stop="speakJapanese(currentCard?.word || currentCard?.reading)"
                            title="Nghe phát âm"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-indigo-200 bg-white text-indigo-700 transition hover:bg-indigo-100"
                        >
                            🔊
                        </button>
                        <button
                            type="button"
                            @click.stop="toggleStar(currentCard)"
                            :title="currentCard?.starred ? 'Bỏ đánh dấu sao' : 'Đánh dấu chưa nhớ'"
                            :class="currentCard?.starred ? 'border-amber-300 bg-amber-50 text-amber-500' : 'border-slate-200 bg-white text-slate-400 hover:text-amber-500'"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border text-lg transition"
                        >
                            <span x-text="currentCard?.starred ? '★' : '☆'"></span>
                        </button>
                    </div>
                </div>

                <div class="my-auto space-y-3 text-center">
                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <span
                            class="font-jp text-xl font-semibold text-indigo-700 sm:text-2xl"
                            x-text="currentCard?.reading"
                        ></span>
                        <span
                            x-show="currentCard?.sino_vietnamese"
                            class="rounded-lg bg-amber-100 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide text-amber-800"
                            x-text="currentCard?.sino_vietnamese"
                        ></span>
                    </div>

                    <p
                        class="text-xl font-bold text-slate-900 sm:text-2xl"
                        x-text="currentCard?.meaning"
                    ></p>

                    <div
                        x-show="currentCard?.example"
                        class="mx-auto max-w-lg rounded-2xl border border-slate-200/80 bg-white/90 px-4 py-3 text-left text-xs leading-relaxed text-slate-600 sm:text-sm"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-jp" x-text="currentCard?.example"></p>
                            <button
                                type="button"
                                @click.stop="speakJapanese(currentCard?.example)"
                                class="shrink-0 rounded-lg bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                                title="Đọc câu ví dụ"
                            >
                                🔊
                            </button>
                        </div>
                    </div>
                </div>

                <p class="text-center text-xs font-medium text-slate-400">
                    Nhấp vào thẻ để quay lại mặt trước
                </p>
            </div>
        </div>
    </div>

    <!-- Điều hướng thẻ -->
    <div class="flex items-center justify-center gap-3">
        <button
            type="button"
            @click="prevCard()"
            class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
        >
            <span>←</span>
            <span>Thẻ trước</span>
        </button>
        <button
            type="button"
            @click="flipCard()"
            class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
            <span>🔄</span>
            <span>Lật thẻ</span>
        </button>
        <button
            type="button"
            @click="nextCard()"
            class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
        >
            <span>Thẻ tiếp</span>
            <span>→</span>
        </button>
    </div>
</div>
