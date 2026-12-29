@extends('layouts.app')

@section('title', 'Bảng chữ cái Hiragana & Katakana — Nihongo N5 AI')

@section('content')
<div x-data="alphabetApp()" class="space-y-6">
    <!-- Header Banner -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200">
                    <span>🔊</span>
                    <span>Phát âm bản địa tiếng Nhật (Web Speech API • ja-JP)</span>
                </div>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Bảng chữ cái Hiragana &amp; Katakana
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Nhấp vào từng ô chữ cái để nghe phát âm chuẩn tiếng Nhật (46 chữ cái cơ bản, biến âm và ảo âm).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Chọn tốc độ đọc -->
                <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1">
                    <span class="px-2 text-xs font-medium text-slate-500">Tốc độ:</span>
                    <button
                        type="button"
                        @click="rate = 0.7"
                        :class="rate === 0.7 ? 'bg-white text-indigo-700 shadow-sm font-semibold' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-lg px-2.5 py-1 text-xs transition"
                    >
                        Chậm
                    </button>
                    <button
                        type="button"
                        @click="rate = 0.95"
                        :class="rate === 0.95 ? 'bg-white text-indigo-700 shadow-sm font-semibold' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-lg px-2.5 py-1 text-xs transition"
                    >
                        Chuẩn
                    </button>
                </div>

                <!-- Tab Hiragana / Katakana -->
                <div class="inline-flex rounded-2xl bg-slate-100 p-1.5 ring-1 ring-slate-200/80">
                    <button
                        type="button"
                        @click="activeScript = 'hiragana'"
                        :class="activeScript === 'hiragana' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-sm font-semibold transition"
                    >
                        Hiragana (ひらがな)
                    </button>
                    <button
                        type="button"
                        @click="activeScript = 'katakana'"
                        :class="activeScript === 'katakana' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-sm font-semibold transition"
                    >
                        Katakana (カタカナ)
                    </button>
                </div>
            </div>
        </div>

        <!-- Thanh trạng thái chữ đang phát âm -->
        <div
            x-show="lastPlayed"
            x-cloak
            class="mt-5 flex items-center justify-between rounded-2xl border border-indigo-100 bg-indigo-50/70 px-4 py-2.5 text-sm"
        >
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 font-jp text-lg font-bold text-white" x-text="lastPlayed?.kana"></span>
                <div>
                    <p class="font-semibold text-indigo-950">
                        Đang phát âm: <span class="font-jp" x-text="lastPlayed?.kana"></span>
                        <span class="ml-1.5 rounded-md bg-white px-2 py-0.5 text-xs font-bold uppercase text-indigo-700 ring-1 ring-indigo-200" x-text="lastPlayed?.romaji"></span>
                    </p>
                </div>
            </div>
            <button
                type="button"
                @click="play(lastPlayed)"
                class="rounded-xl bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-sm ring-1 ring-indigo-200 transition hover:bg-indigo-100"
            >
                🔊 Nghe lại
            </button>
        </div>
    </div>

    <!-- 1. 46 Chữ cái cơ bản (Thanh âm - Gojūon) -->
    <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">1. Bảng chữ cái cơ bản (46 âm — Thanh âm)</h2>
                <p class="text-xs text-slate-500">Sắp xếp theo 5 nguyên âm chuẩn: A – I – U – E – O</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                46 ký tự
            </span>
        </div>

        <div class="mb-2 hidden grid-cols-5 gap-2.5 text-center text-xs font-bold uppercase tracking-wider text-slate-400 sm:grid">
            <div>Cột A</div>
            <div>Cột I</div>
            <div>Cột U</div>
            <div>Cột E</div>
            <div>Cột O</div>
        </div>

        <div class="space-y-2.5">
            <template x-for="(row, rowIdx) in currentData.basic" :key="'basic-' + rowIdx">
                <div class="grid grid-cols-5 gap-2.5">
                    <template x-for="(cell, colIdx) in row" :key="'basic-' + rowIdx + '-' + colIdx">
                        <div>
                            <template x-if="cell">
                                <button
                                    type="button"
                                    @click="play(cell)"
                                    :class="activeKana === cell.kana
                                        ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-500/30 scale-[1.02]'
                                        : 'border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50/40'"
                                    class="group flex w-full flex-col items-center justify-center rounded-2xl border py-3.5 shadow-sm transition duration-150 sm:py-4"
                                >
                                    <span
                                        class="font-jp text-2xl font-bold text-slate-900 group-hover:text-indigo-700 sm:text-3xl"
                                        x-text="cell.kana"
                                    ></span>
                                    <span
                                        class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-500 group-hover:text-indigo-600"
                                        x-text="cell.romaji"
                                    ></span>
                                </button>
                            </template>
                            <template x-if="!cell">
                                <div class="h-full min-h-[76px] rounded-2xl border border-dashed border-slate-100 bg-slate-50/50 sm:min-h-[88px]"></div>
                            </template>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </section>

    <!-- 2. Biến âm (Dakuten & Handakuten) -->
    <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">2. Bảng biến âm (Dakuten ゛ &amp; Handakuten ゜)</h2>
                <p class="text-xs text-slate-500">Các âm đục (G, Z, D, B) và âm bán đục (P)</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                25 ký tự
            </span>
        </div>

        <div class="space-y-2.5">
            <template x-for="(row, rowIdx) in currentData.dakuten" :key="'dakuten-' + rowIdx">
                <div class="grid grid-cols-5 gap-2.5">
                    <template x-for="(cell, colIdx) in row" :key="'dakuten-' + rowIdx + '-' + colIdx">
                        <button
                            type="button"
                            @click="play(cell)"
                            :class="activeKana === cell.kana
                                ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-500/30 scale-[1.02]'
                                : 'border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50/40'"
                            class="group flex w-full flex-col items-center justify-center rounded-2xl border py-3.5 shadow-sm transition duration-150 sm:py-4"
                        >
                            <span
                                class="font-jp text-2xl font-bold text-slate-900 group-hover:text-indigo-700 sm:text-3xl"
                                x-text="cell.kana"
                            ></span>
                            <span
                                class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-500 group-hover:text-indigo-600"
                                x-text="cell.romaji"
                            ></span>
                        </button>
                    </template>
                </div>
            </template>
        </div>
    </section>

    <!-- 3. Ảo âm (Yōon) -->
    <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80 sm:p-8">
        <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">3. Bảng ảo âm (Yōon — Âm ghép)</h2>
                <p class="text-xs text-slate-500">Ghép hàng cột I với chữ ゃ, ゅ, ょ (hoặc ャ, ュ, ョ) viết nhỏ</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                33 âm ghép
            </span>
        </div>

        <div class="grid grid-cols-3 gap-2.5 sm:grid-cols-6">
            <template x-for="(cell, idx) in currentData.yoon" :key="'yoon-' + idx">
                <button
                    type="button"
                    @click="play(cell)"
                    :class="activeKana === cell.kana
                        ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-500/30 scale-[1.02]'
                        : 'border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50/40'"
                    class="group flex flex-col items-center justify-center rounded-2xl border py-3.5 shadow-sm transition duration-150"
                >
                    <span
                        class="font-jp text-xl font-bold text-slate-900 group-hover:text-indigo-700 sm:text-2xl"
                        x-text="cell.kana"
                    ></span>
                    <span
                        class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-500 group-hover:text-indigo-600"
                        x-text="cell.romaji"
                    ></span>
                </button>
            </template>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function alphabetApp() {
        const makeRow = (pairs) => pairs.map(([kana, romaji]) => kana ? { kana, romaji } : null);

        return {
            activeScript: 'hiragana',
            rate: 0.95,
            activeKana: null,
            lastPlayed: null,
            resetTimer: null,

            data: {
                hiragana: {
                    basic: [
                        makeRow([['あ', 'a'], ['い', 'i'], ['う', 'u'], ['え', 'e'], ['お', 'o']]),
                        makeRow([['か', 'ka'], ['き', 'ki'], ['く', 'ku'], ['け', 'ke'], ['こ', 'ko']]),
                        makeRow([['さ', 'sa'], ['し', 'shi'], ['す', 'su'], ['せ', 'se'], ['そ', 'so']]),
                        makeRow([['た', 'ta'], ['ち', 'chi'], ['つ', 'tsu'], ['て', 'te'], ['と', 'to']]),
                        makeRow([['な', 'na'], ['に', 'ni'], ['ぬ', 'nu'], ['ね', 'ne'], ['の', 'no']]),
                        makeRow([['は', 'ha'], ['ひ', 'hi'], ['ふ', 'fu'], ['へ', 'he'], ['ほ', 'ho']]),
                        makeRow([['ま', 'ma'], ['み', 'mi'], ['む', 'mu'], ['め', 'me'], ['も', 'mo']]),
                        makeRow([['や', 'ya'], [null, null], ['ゆ', 'yu'], [null, null], ['よ', 'yo']]),
                        makeRow([['ら', 'ra'], ['り', 'ri'], ['る', 'ru'], ['れ', 're'], ['ろ', 'ro']]),
                        makeRow([['わ', 'wa'], [null, null], [null, null], [null, null], ['を', 'wo']]),
                        makeRow([['ん', 'n'], [null, null], [null, null], [null, null], [null, null]]),
                    ],
                    dakuten: [
                        makeRow([['が', 'ga'], ['ぎ', 'gi'], ['ぐ', 'gu'], ['げ', 'ge'], ['ご', 'go']]),
                        makeRow([['ざ', 'za'], ['じ', 'ji'], ['ず', 'zu'], ['ぜ', 'ze'], ['ぞ', 'zo']]),
                        makeRow([['だ', 'da'], ['ぢ', 'ji (dji)'], ['づ', 'zu (dzu)'], ['で', 'de'], ['ど', 'do']]),
                        makeRow([['ば', 'ba'], ['び', 'bi'], ['ぶ', 'bu'], ['べ', 'be'], ['ぼ', 'bo']]),
                        makeRow([['ぱ', 'pa'], ['ぴ', 'pi'], ['ぷ', 'pu'], ['ぺ', 'pe'], ['ぽ', 'po']]),
                    ],
                    yoon: makeRow([
                        ['きゃ', 'kya'], ['きゅ', 'kyu'], ['きょ', 'kyo'],
                        ['しゃ', 'sha'], ['しゅ', 'shu'], ['しょ', 'sho'],
                        ['ちゃ', 'cha'], ['ちゅ', 'chu'], ['ちょ', 'cho'],
                        ['にゃ', 'nya'], ['にゅ', 'nyu'], ['にょ', 'nyo'],
                        ['ひゃ', 'hya'], ['ひゅ', 'hyu'], ['ひょ', 'hyo'],
                        ['みゃ', 'mya'], ['みゅ', 'myu'], ['みょ', 'myo'],
                        ['りゃ', 'rya'], ['りゅ', 'ryu'], ['りょ', 'ryo'],
                        ['ぎゃ', 'gya'], ['ぎゅ', 'gyu'], ['ぎょ', 'gyo'],
                        ['じゃ', 'ja'], ['じゅ', 'ju'], ['じょ', 'jo'],
                        ['びゃ', 'bya'], ['びゅ', 'byu'], ['びょ', 'byo'],
                        ['ぴゃ', 'pya'], ['ぴゅ', 'pyu'], ['ぴょ', 'pyo'],
                    ]),
                },
                katakana: {
                    basic: [
                        makeRow([['ア', 'a'], ['イ', 'i'], ['ウ', 'u'], ['エ', 'e'], ['オ', 'o']]),
                        makeRow([['カ', 'ka'], ['キ', 'ki'], ['ク', 'ku'], ['ケ', 'ke'], ['コ', 'ko']]),
                        makeRow([['サ', 'sa'], ['シ', 'shi'], ['ス', 'su'], ['セ', 'se'], ['ソ', 'so']]),
                        makeRow([['タ', 'ta'], ['チ', 'chi'], ['ツ', 'tsu'], ['テ', 'te'], ['ト', 'to']]),
                        makeRow([['ナ', 'na'], ['ニ', 'ni'], ['ヌ', 'nu'], ['ネ', 'ne'], ['ノ', 'no']]),
                        makeRow([['ハ', 'ha'], ['ヒ', 'hi'], ['フ', 'fu'], ['ヘ', 'he'], ['ホ', 'ho']]),
                        makeRow([['マ', 'ma'], ['ミ', 'mi'], ['ム', 'mu'], ['メ', 'me'], ['モ', 'mo']]),
                        makeRow([['ヤ', 'ya'], [null, null], ['ユ', 'yu'], [null, null], ['ヨ', 'yo']]),
                        makeRow([['ラ', 'ra'], ['リ', 'ri'], ['ル', 'ru'], ['レ', 're'], ['ロ', 'ro']]),
                        makeRow([['ワ', 'wa'], [null, null], [null, null], [null, null], ['ヲ', 'wo']]),
                        makeRow([['ン', 'n'], [null, null], [null, null], [null, null], [null, null]]),
                    ],
                    dakuten: [
                        makeRow([['ガ', 'ga'], ['ギ', 'gi'], ['グ', 'gu'], ['ゲ', 'ge'], ['ゴ', 'go']]),
                        makeRow([['ザ', 'za'], ['ジ', 'ji'], ['ズ', 'zu'], ['ゼ', 'ze'], ['ゾ', 'zo']]),
                        makeRow([['ダ', 'da'], ['ヂ', 'ji (dji)'], ['ヅ', 'zu (dzu)'], ['デ', 'de'], ['ド', 'do']]),
                        makeRow([['バ', 'ba'], ['ビ', 'bi'], ['ブ', 'bu'], ['ベ', 'be'], ['ボ', 'bo']]),
                        makeRow([['パ', 'pa'], ['ピ', 'pi'], ['プ', 'pu'], ['ペ', 'pe'], ['ポ', 'po']]),
                    ],
                    yoon: makeRow([
                        ['キャ', 'kya'], ['キュ', 'kyu'], ['キョ', 'kyo'],
                        ['シャ', 'sha'], ['シュ', 'shu'], ['ショ', 'sho'],
                        ['チャ', 'cha'], ['チュ', 'chu'], ['チョ', 'cho'],
                        ['ニャ', 'nya'], ['ニュ', 'nyu'], ['ニョ', 'nyo'],
                        ['ヒャ', 'hya'], ['ヒュ', 'hyu'], ['ヒョ', 'hyo'],
                        ['ミャ', 'mya'], ['ミュ', 'myu'], ['ミョ', 'myo'],
                        ['リャ', 'rya'], ['リュ', 'ryu'], ['リョ', 'ryo'],
                        ['ギャ', 'gya'], ['ギュ', 'gyu'], ['ギョ', 'gyo'],
                        ['ジャ', 'ja'], ['ジュ', 'ju'], ['ジョ', 'jo'],
                        ['ビャ', 'bya'], ['ビュ', 'byu'], ['ビョ', 'byo'],
                        ['ピャ', 'pya'], ['ピュ', 'pyu'], ['ピョ', 'pyo'],
                    ]),
                },
            },

            get currentData() {
                return this.data[this.activeScript];
            },

            play(cell) {
                if (!cell) {
                    return;
                }

                this.activeKana = cell.kana;
                this.lastPlayed = cell;
                window.speakJapanese(cell.kana, this.rate);

                clearTimeout(this.resetTimer);
                this.resetTimer = setTimeout(() => {
                    this.activeKana = null;
                }, 800);
            },
        };
    }
</script>
@endpush
