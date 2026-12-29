@extends('layouts.admin')

@section('title', 'Quản lý Học viên — Nihongo N5 AI')
@section('page-title', 'Quản lý Học viên')

@section('content')
<div x-data="userManagement()" class="space-y-6">
    <!-- Thanh tìm kiếm -->
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Danh sách tài khoản Học viên</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Tìm kiếm học viên theo tên hoặc email, theo dõi lịch sử thi thử N5 và khóa/mở khóa quyền truy cập.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Tìm tên hoặc email..."
                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 sm:w-64"
                >
                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                >
                    Tìm kiếm
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                    >
                        Xóa lọc
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Bảng danh sách học viên -->
    <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Học viên</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Lượt thi N5</th>
                        <th class="px-6 py-4">Trạng thái</th>
                        <th class="px-6 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $student)
                        @php
                            $historyPayload = $student->examResults->map(fn ($r): array => [
                                'exam_title' => $r->exam?->title ?? 'Đề thi đã xóa',
                                'score' => $r->score,
                                'correct_count' => $r->resolvedCorrectCount(),
                                'total_questions' => $r->total_questions,
                                'is_passed' => (bool) $r->is_passed,
                                'date' => $r->created_at?->format('d/m/Y H:i') ?? '—',
                            ])->values()->all();
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">
                                        {{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $student->name }}</p>
                                        <p class="text-xs text-slate-400">ID #{{ $student->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $student->email }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                    {{ $student->exam_results_count }} lượt
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($student->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Đang hoạt động
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                        Đã khóa
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        @click="openHistory(@js($student->name), @js($student->email), @js($historyPayload))"
                                        class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                                    >
                                        📊 Xem lịch sử thi
                                    </button>

                                    <form method="POST" action="{{ route('admin.users.toggle-status', $student) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="rounded-xl px-3 py-1.5 text-xs font-semibold shadow-sm transition {{ $student->is_active
                                                ? 'border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100'
                                                : 'border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}"
                                        >
                                            {{ $student->is_active ? '🔒 Khóa tài khoản' : '🔓 Mở khóa' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                Không tìm thấy học viên nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Xem lịch sử thi thử N5 -->
    <div
        x-show="modalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        @keydown.escape.window="modalOpen = false"
    >
        <div
            @click.outside="modalOpen = false"
            class="w-full max-w-3xl overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200"
        >
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">
                        Lịch sử thi thử JLPT N5 — <span class="text-indigo-600" x-text="selectedName"></span>
                    </h3>
                    <p class="text-xs text-slate-500" x-text="selectedEmail"></p>
                </div>
                <button
                    type="button"
                    @click="modalOpen = false"
                    class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    ✕
                </button>
            </div>

            <div class="max-h-[65vh] overflow-y-auto p-6">
                <template x-if="selectedResults.length === 0">
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-8 text-center text-sm text-slate-500">
                        Học viên này chưa hoàn thành bài thi thử N5 nào.
                    </div>
                </template>

                <template x-if="selectedResults.length > 0">
                    <div class="overflow-hidden rounded-2xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Tên đề thi</th>
                                    <th class="px-4 py-3">Điểm số</th>
                                    <th class="px-4 py-3">Kết quả</th>
                                    <th class="px-4 py-3">Ngày thi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(item, idx) in selectedResults" :key="idx">
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-slate-900" x-text="item.exam_title"></td>
                                        <td class="px-4 py-3 font-bold text-indigo-700" x-text="`${item.score}/100 (${item.correct_count}/${item.total_questions} câu)`"></td>
                                        <td class="px-4 py-3">
                                            <span
                                                :class="item.is_passed
                                                    ? 'bg-emerald-50 text-emerald-700 ring-emerald-200'
                                                    : 'bg-rose-50 text-rose-700 ring-rose-200'"
                                                class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1"
                                                x-text="item.is_passed ? 'Đạt' : 'Chưa đạt'"
                                            ></span>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-slate-500" x-text="item.date"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function userManagement() {
        return {
            modalOpen: false,
            selectedName: '',
            selectedEmail: '',
            selectedResults: [],

            openHistory(name, email, results) {
                this.selectedName = name;
                this.selectedEmail = email;
                this.selectedResults = results || [];
                this.modalOpen = true;
            },
        };
    }
</script>
@endpush
