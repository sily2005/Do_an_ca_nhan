@extends('layouts.admin')

@section('title', 'Quản lý 25 Bài học — Nihongo N5 AI')
@section('page-title', 'Quản lý Bài học & Học liệu')

@section('content')
<div x-data="lessonManager()" class="space-y-6">
    <!-- Header & Nút thêm bài học -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Danh sách Bài học Minna no Nihongo N5</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Thêm, chỉnh sửa tiêu đề, mô tả, link video YouTube và truy cập chi tiết từng bài để quản lý từ vựng / ngữ pháp.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <input
                    type="text"
                    x-model="search"
                    placeholder="Lọc nhanh bài học..."
                    class="rounded-xl border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                >
                <button
                    type="button"
                    @click="openCreateModal()"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                >
                    <span>+</span>
                    <span>Thêm bài học mới</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Bảng danh sách bài học -->
    <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Bài</th>
                        <th class="px-6 py-4">Tiêu đề &amp; Mô tả</th>
                        <th class="px-6 py-4">Học liệu</th>
                        <th class="px-6 py-4">Video YouTube</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($lessons as $lesson)
                        @php
                            $matchText = mb_strtolower("Bài {$lesson->lesson_number} {$lesson->title} {$lesson->description}");
                            $lessonPayload = [
                                'id' => $lesson->id,
                                'lesson_number' => $lesson->lesson_number,
                                'title' => $lesson->title,
                                'description' => $lesson->description ?? '',
                                'vocab_youtube_url' => $lesson->vocab_youtube_url ?? '',
                                'grammar_youtube_url' => $lesson->grammar_youtube_url ?? '',
                                'update_url' => route('admin.lessons.update', $lesson),
                            ];
                        @endphp
                        <tr x-show="matches(@js($matchText))" class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-xs font-bold text-indigo-700 ring-1 ring-indigo-200">
                                    {{ $lesson->lesson_number }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $lesson->title }}</p>
                                @if ($lesson->description)
                                    <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $lesson->description }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                                        {{ $lesson->vocabularies_count }} từ vựng
                                    </span>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                        {{ $lesson->grammars_count }} ngữ pháp
                                    </span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs">
                                <div class="flex flex-col gap-1">
                                    <span class="{{ $lesson->vocab_youtube_url ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">
                                        {{ $lesson->vocab_youtube_url ? '✓ Có video Từ vựng' : '— Chưa có video Từ vựng' }}
                                    </span>
                                    <span class="{{ $lesson->grammar_youtube_url ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">
                                        {{ $lesson->grammar_youtube_url ? '✓ Có video Ngữ pháp' : '— Chưa có video Ngữ pháp' }}
                                    </span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('admin.lessons.show', $lesson) }}"
                                        class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200 transition hover:bg-indigo-100"
                                    >
                                        📖 Học liệu
                                    </a>
                                    <button
                                        type="button"
                                        @click="openEditModal(@js($lessonPayload))"
                                        class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                                    >
                                        ✏️ Sửa
                                    </button>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.lessons.destroy', $lesson) }}"
                                        onsubmit="return confirm('Xóa bài học sẽ xóa toàn bộ từ vựng và ngữ pháp của bài này. Bạn có chắc chắn?')"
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
                                Chưa có bài học nào trong hệ thống.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Thêm / Sửa Bài học -->
    <div
        x-show="modalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        @keydown.escape.window="modalOpen = false"
    >
        <div
            @click.outside="modalOpen = false"
            class="w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200"
        >
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h3 class="text-lg font-bold text-slate-900" x-text="isEditing ? 'Chỉnh sửa Bài học' : 'Thêm Bài học mới'"></h3>
                <button type="button" @click="modalOpen = false" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100">✕</button>
            </div>

            <form method="POST" :action="formAction" class="space-y-4 p-6">
                @csrf
                <template x-if="isEditing">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Số bài *</label>
                        <input
                            type="number"
                            name="lesson_number"
                            x-model="form.lesson_number"
                            min="1"
                            required
                            class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700">Tiêu đề bài học *</label>
                        <input
                            type="text"
                            name="title"
                            x-model="form.title"
                            required
                            placeholder="Tiêu đề bài học..."
                            class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Mô tả ngắn</label>
                    <textarea
                        name="description"
                        x-model="form.description"
                        rows="2"
                        placeholder="Tóm tắt trọng tâm bài học..."
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    ></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Link Video YouTube — Từ vựng</label>
                    <input
                        type="url"
                        name="vocab_youtube_url"
                        x-model="form.vocab_youtube_url"
                        placeholder="https://www.youtube.com/watch?v=..."
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Link Video YouTube — Ngữ pháp</label>
                    <input
                        type="url"
                        name="grammar_youtube_url"
                        x-model="form.grammar_youtube_url"
                        placeholder="https://www.youtube.com/watch?v=..."
                        class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button
                        type="button"
                        @click="modalOpen = false"
                        class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                    >
                        Hủy
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
                        x-text="isEditing ? 'Lưu thay đổi' : 'Thêm bài học'"
                    ></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lessonManager() {
        return {
            search: '',
            modalOpen: false,
            isEditing: false,
            formAction: @js(route('admin.lessons.store')),
            form: {
                lesson_number: {{ ($lessons->max('lesson_number') ?? 0) + 1 }},
                title: '',
                description: '',
                vocab_youtube_url: '',
                grammar_youtube_url: '',
            },

            matches(text) {
                if (!this.search.trim()) {
                    return true;
                }
                return text.includes(this.search.trim().toLowerCase());
            },

            openCreateModal() {
                this.isEditing = false;
                this.formAction = @js(route('admin.lessons.store'));
                this.form = {
                    lesson_number: {{ ($lessons->max('lesson_number') ?? 0) + 1 }},
                    title: '',
                    description: '',
                    vocab_youtube_url: '',
                    grammar_youtube_url: '',
                };
                this.modalOpen = true;
            },

            openEditModal(lesson) {
                this.isEditing = true;
                this.formAction = lesson.update_url;
                this.form = {
                    lesson_number: lesson.lesson_number,
                    title: lesson.title,
                    description: lesson.description || '',
                    vocab_youtube_url: lesson.vocab_youtube_url || '',
                    grammar_youtube_url: lesson.grammar_youtube_url || '',
                };
                this.modalOpen = true;
            },
        };
    }
</script>
@endpush
