<?php

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('khách chưa đăng nhập hoặc tài khoản bị khóa không thể truy cập trang hồ sơ', function () {
    $this->get('/profile')->assertRedirect('/login');

    $locked = User::factory()->create(['is_active' => false]);
    $this->actingAs($locked)->get('/profile')->assertRedirect('/login');
});

test('thanh điều hướng gắn link tên tài khoản dẫn tới trang hồ sơ cá nhân', function () {
    $student = User::factory()->create(['name' => 'Nguyễn Minh Khôi', 'is_active' => true]);
    Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    $this->actingAs($student)
        ->get('/')
        ->assertOk()
        ->assertSee(route('profile.show'))
        ->assertSee('Nguyễn Minh Khôi');
});

test('trang hồ sơ hiển thị chính xác thống kê thành tích và dữ liệu biểu đồ tiến bộ', function () {
    $student = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    $v1 = $lesson->vocabularies()->create(['word' => '水', 'reading' => 'みず', 'meaning' => 'nước']);
    $v2 = $lesson->vocabularies()->create(['word' => '本', 'reading' => 'ほん', 'meaning' => 'sách']);
    $lesson->vocabularies()->create(['word' => '山', 'reading' => 'やま', 'meaning' => 'núi']);
    $lesson->vocabularies()->create(['word' => '川', 'reading' => 'かわ', 'meaning' => 'sông']);

    $student->starredVocabularies()->attach([$v1->id]); // 1 chưa nhớ => 3 đã thuộc

    $exam = Exam::create(['title' => 'Đề thi thử N5', 'duration_minutes' => 15, 'pass_score' => 60]);
    ExamResult::create(['user_id' => $student->id, 'exam_id' => $exam->id, 'score' => 50, 'correct_count' => 5, 'total_questions' => 10, 'is_passed' => false]);
    ExamResult::create(['user_id' => $student->id, 'exam_id' => $exam->id, 'score' => 90, 'correct_count' => 9, 'total_questions' => 10, 'is_passed' => true]);

    $this->actingAs($student)
        ->get(route('profile.show'))
        ->assertOk()
        ->assertViewHas('starredCount', 1)
        ->assertViewHas('masteredCount', 3)
        ->assertViewHas('totalExamsTaken', 2)
        ->assertViewHas('highestScore', 90)
        ->assertViewHas('passRate', 50.0)
        ->assertViewHas('chartScores', [50, 90])
        ->assertSee('Biểu đồ tiến bộ cá nhân')
        ->assertSee('personalProgressChart');
});

test('học viên có thể cập nhật tên hiển thị của mình', function () {
    $student = User::factory()->create(['name' => 'Tên Cũ', 'is_active' => true]);

    $this->actingAs($student)
        ->patch(route('profile.update'), [
            'name' => 'Tên Mới Đã Đổi',
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHas('success');

    expect($student->fresh()->name)->toBe('Tên Mới Đã Đổi');
});

test('học viên đổi mật khẩu thành công khi đúng mật khẩu hiện tại và từ chối khi sai', function () {
    $student = User::factory()->create([
        'password' => Hash::make('matkhaucu123'),
        'is_active' => true,
    ]);

    $this->actingAs($student)
        ->from(route('profile.show'))
        ->put(route('profile.password'), [
            'current_password' => 'sai-mat-khau',
            'password' => 'matkhaumoi123',
            'password_confirmation' => 'matkhaumoi123',
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('matkhaucu123', $student->fresh()->password))->toBeTrue();

    $this->actingAs($student)
        ->from(route('profile.show'))
        ->put(route('profile.password'), [
            'current_password' => 'matkhaucu123',
            'password' => 'matkhaumoi123',
            'password_confirmation' => 'matkhaumoi123',
        ])
        ->assertRedirect(route('profile.show'))
        ->assertSessionHas('success');

    expect(Hash::check('matkhaumoi123', $student->fresh()->password))->toBeTrue();
});
