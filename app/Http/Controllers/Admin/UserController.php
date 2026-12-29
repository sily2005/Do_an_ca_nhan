<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Hiển thị danh sách học viên, hỗ trợ tìm kiếm và xem lịch sử thi thử N5.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->where('role', 'user')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->withCount('examResults')
            ->with(['examResults' => function ($query): void {
                $query->with('exam:id,title,pass_score')->latest();
            }])
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    /**
     * Khóa hoặc mở khóa tài khoản học viên.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Không thể khóa tài khoản Quản trị viên.');
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $actionLabel = $user->is_active ? 'mở khóa' : 'khóa';

        return back()->with('success', "Đã {$actionLabel} tài khoản học viên {$user->name}.");
    }
}
