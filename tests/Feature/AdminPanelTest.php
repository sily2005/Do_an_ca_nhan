<?php

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\Http;

test('học viên thường bị chặn truy cập các route quản trị viên', function (string $uri) {
    $student = User::factory()->create(['role' => 'user', 'is_active' => true]);

    $this->actingAs($student)
        ->get($uri)
        ->assertRedirect('/')
        ->assertSessionHas('error');
})->with([
    '/admin/dashboard',
    '/admin/users',
    '/admin/lessons',
    '/admin/exams',
    '/admin/exams/create',
]);

test('dashboard thống kê hiển thị đúng KPI và dữ liệu biểu đồ từ MySQL', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $student1 = User::factory()->create(['role' => 'user', 'is_active' => true]);
    $student2 = User::factory()->create(['role' => 'user', 'is_active' => true]);

    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);
    $lesson->vocabularies()->create(['word' => '本', 'reading' => 'ほん', 'meaning' => 'sách']);
    $lesson->vocabularies()->create(['word' => '水', 'reading' => 'みず', 'meaning' => 'nước']);
    $lesson->grammars()->create(['pattern' => '〜は〜です', 'meaning' => 'là']);

    $exam = Exam::create(['title' => 'Đề thi thử N5 số 1', 'duration_minutes' => 30, 'pass_score' => 60]);
    ExamResult::create(['user_id' => $student1->id, 'exam_id' => $exam->id, 'score' => 8, 'total_questions' => 10, 'is_passed' => true]);
    ExamResult::create(['user_id' => $student2->id, 'exam_id' => $exam->id, 'score' => 4, 'total_questions' => 10, 'is_passed' => false]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('totalUsers', 2)
        ->assertViewHas('totalMaterials', 3)
        ->assertViewHas('totalExams', 1)
        ->assertViewHas('examLabels', ['Đề thi thử N5 số 1'])
        ->assertViewHas('examAttemptCounts', [2])
        ->assertViewHas('passRate', 50.0)
        ->assertViewHas('failRate', 50.0)
        ->assertSee('Đề thi thử N5 số 1')
        ->assertSee('Tất cả đề thi N5')
        ->assertSee('Điểm trung bình')
        ->assertSee('examAttemptsChart')
        ->assertSee('passRateChart');
});

test('dashboard thống kê lọc chính xác tỷ lệ đạt, số lượt thi và điểm trung bình theo từng đề thi', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $student1 = User::factory()->create(['role' => 'user', 'is_active' => true]);
    $student2 = User::factory()->create(['role' => 'user', 'is_active' => true]);

    $exam1 = Exam::create(['title' => 'Đề số 1', 'duration_minutes' => 30, 'pass_score' => 60]);
    $exam2 = Exam::create(['title' => 'Đề số 2', 'duration_minutes' => 30, 'pass_score' => 60]);

    // Đề 1: 2 lượt đạt (80, 100) => 100% đạt, avg = 90
    ExamResult::create(['user_id' => $student1->id, 'exam_id' => $exam1->id, 'score' => 80, 'correct_count' => 8, 'total_questions' => 10, 'is_passed' => true]);
    ExamResult::create(['user_id' => $student2->id, 'exam_id' => $exam1->id, 'score' => 100, 'correct_count' => 10, 'total_questions' => 10, 'is_passed' => true]);

    // Đề 2: 1 lượt chưa đạt (40) => 0% đạt, 100% chưa đạt, avg = 40
    ExamResult::create(['user_id' => $student1->id, 'exam_id' => $exam2->id, 'score' => 40, 'correct_count' => 4, 'total_questions' => 10, 'is_passed' => false]);

    // Tổng hợp tất cả đề
    $this->actingAs($admin)
        ->getJson(route('admin.dashboard'))
        ->assertOk()
        ->assertJson([
            'selected_exam_id' => null,
            'exam_title' => 'Tất cả đề thi N5',
            'total_attempts' => 3,
            'passed_count' => 2,
            'failed_count' => 1,
            'pass_rate' => 66.7,
            'fail_rate' => 33.3,
            'average_score' => 73.3,
        ]);

    // Lọc riêng Đề số 1 qua query param HTML
    $this->actingAs($admin)
        ->get(route('admin.dashboard', ['exam_id' => $exam1->id]))
        ->assertOk()
        ->assertViewHas('selectedExamId', $exam1->id)
        ->assertViewHas('filteredAttempts', 2)
        ->assertViewHas('passRate', 100.0)
        ->assertViewHas('failRate', 0.0)
        ->assertViewHas('averageScore', 90.0);

    // Lọc riêng Đề số 2 qua Fetch JSON
    $this->actingAs($admin)
        ->getJson(route('admin.dashboard', ['exam_id' => $exam2->id]))
        ->assertOk()
        ->assertJson([
            'selected_exam_id' => $exam2->id,
            'exam_title' => 'Đề số 2',
            'total_attempts' => 1,
            'passed_count' => 0,
            'failed_count' => 1,
            'pass_rate' => 0.0,
            'fail_rate' => 100.0,
            'average_score' => 40.0,
        ]);
});

test('quản trị viên tìm kiếm học viên và khóa mở khóa tài khoản thành công', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $alice = User::factory()->create(['name' => 'Nguyễn Lan Anh', 'email' => 'lananh@example.com', 'role' => 'user', 'is_active' => true]);
    User::factory()->create(['name' => 'Trần Quốc Bảo', 'email' => 'quocbao@example.com', 'role' => 'user', 'is_active' => true]);

    $this->actingAs($admin)
        ->get(route('admin.users.index', ['search' => 'lananh']))
        ->assertOk()
        ->assertSee('Nguyễn Lan Anh')
        ->assertDontSee('Trần Quốc Bảo');

    $this->actingAs($admin)
        ->patch(route('admin.users.toggle-status', $alice))
        ->assertRedirect();

    expect($alice->fresh()->is_active)->toBeFalse();

    $this->actingAs($admin)
        ->patch(route('admin.users.toggle-status', $alice))
        ->assertRedirect();

    expect($alice->fresh()->is_active)->toBeTrue();

    $this->actingAs($admin)
        ->patch(route('admin.users.toggle-status', $admin))
        ->assertSessionHas('error');

    expect($admin->fresh()->is_active)->toBeTrue();
});

test('quản trị viên thực hiện CRUD bài học, từ vựng và ngữ pháp thành công', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $this->actingAs($admin)
        ->post(route('admin.lessons.store'), [
            'lesson_number' => 26,
            'title' => 'Bài mở rộng',
            'description' => 'Ôn tập thêm',
            'vocab_youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'grammar_youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])
        ->assertRedirect(route('admin.lessons.index'));

    $lesson = Lesson::where('lesson_number', 26)->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.lessons.update', $lesson), [
            'lesson_number' => 26,
            'title' => 'Bài mở rộng đã sửa',
            'description' => 'Mô tả mới',
            'vocab_youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'grammar_youtube_url' => null,
        ])
        ->assertRedirect();

    expect($lesson->fresh()->title)->toBe('Bài mở rộng đã sửa');

    $this->actingAs($admin)
        ->post(route('admin.lessons.vocabularies.store', $lesson), [
            'word' => '日本',
            'reading' => 'にほん',
            'sino_vietnamese' => 'NHẬT BẢN',
            'meaning' => 'Nhật Bản',
            'example' => '日本へ行きます。',
        ])
        ->assertRedirect();

    $vocab = $lesson->vocabularies()->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.vocabularies.update', $vocab), [
            'word' => '日本語',
            'reading' => 'にほんご',
            'sino_vietnamese' => 'NHẬT BẢN NGỮ',
            'meaning' => 'Tiếng Nhật',
            'example' => '日本語を勉強します。',
        ])
        ->assertRedirect();

    expect($vocab->fresh()->word)->toBe('日本語');

    $this->actingAs($admin)
        ->post(route('admin.lessons.grammars.store', $lesson), [
            'pattern' => '〜ます',
            'connection' => 'V-masu',
            'meaning' => 'Thể lịch sự hiện tại/tương lai',
            'usage_notes' => 'Dùng trong giao tiếp lịch sự.',
            'examples' => '食べます。 (Ăn.)',
        ])
        ->assertRedirect();

    $grammar = $lesson->grammars()->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.grammars.update', $grammar), [
            'pattern' => '〜ません',
            'connection' => 'V-masen',
            'meaning' => 'Thể phủ định lịch sự',
        ])
        ->assertRedirect();

    expect($grammar->fresh()->pattern)->toBe('〜ません');

    $this->actingAs($admin)->delete(route('admin.vocabularies.destroy', $vocab))->assertRedirect();
    $this->actingAs($admin)->delete(route('admin.grammars.destroy', $grammar))->assertRedirect();
    $this->actingAs($admin)->delete(route('admin.lessons.destroy', $lesson))->assertRedirect(route('admin.lessons.index'));

    $this->assertDatabaseMissing('lessons', ['id' => $lesson->id]);
});

test('quản trị viên có thể sinh câu hỏi đề thi bằng Gemini AI hoặc tạo sửa xóa đề thi thủ công', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);

    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $aiQuestions = [
        [
            'mondai_type' => 'Cách đọc Kanji (漢字読み)',
            'question_text' => '「学校」 đọc là gì?',
            'option_a' => 'がっこう',
            'option_b' => 'がくせい',
            'option_c' => 'せんせい',
            'option_d' => 'かいしゃ',
            'correct_answer' => 'A',
            'explanation' => '学校 đọc là がっこう.',
        ],
    ];

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => json_encode($aiQuestions, JSON_UNESCAPED_UNICODE)],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($admin)
        ->postJson(route('admin.exams.generate-ai'), ['count' => 10, 'title' => 'Đề thử N5'])
        ->assertOk()
        ->assertJsonCount(1, 'questions')
        ->assertJsonPath('questions.0.correct_answer', 'A');

    $this->actingAs($admin)
        ->post(route('admin.exams.store'), [
            'title' => 'Đề thi thử JLPT N5 - Chính thức',
            'duration_minutes' => 45,
            'pass_score' => 70,
            'questions' => [
                [
                    'question_text' => '「学校」 đọc là gì?',
                    'option_a' => 'がっこう',
                    'option_b' => 'がくせい',
                    'option_c' => 'せんせい',
                    'option_d' => 'かいしゃ',
                    'correct_answer' => 'A',
                    'explanation' => '学校 đọc là がっこう.',
                ],
            ],
        ])
        ->assertRedirect();

    $exam = Exam::where('title', 'Đề thi thử JLPT N5 - Chính thức')->firstOrFail();
    expect($exam->questions()->count())->toBe(1);

    $this->actingAs($admin)
        ->get(route('admin.exams.show', $exam))
        ->assertOk()
        ->assertSee('Đề thi thử JLPT N5 - Chính thức');

    $this->actingAs($admin)
        ->put(route('admin.exams.update', $exam), [
            'title' => 'Đề thi thử JLPT N5 - Bản sửa',
            'duration_minutes' => 50,
            'pass_score' => 65,
            'questions' => [
                [
                    'question_text' => 'Câu hỏi mới 1',
                    'option_a' => 'A1',
                    'option_b' => 'B1',
                    'option_c' => 'C1',
                    'option_d' => 'D1',
                    'correct_answer' => 'B',
                    'explanation' => 'Giải thích 1',
                ],
                [
                    'question_text' => 'Câu hỏi mới 2',
                    'option_a' => 'A2',
                    'option_b' => 'B2',
                    'option_c' => 'C2',
                    'option_d' => 'D2',
                    'correct_answer' => 'C',
                    'explanation' => 'Giải thích 2',
                ],
            ],
        ])
        ->assertRedirect(route('admin.exams.show', $exam));

    expect($exam->fresh()->title)->toBe('Đề thi thử JLPT N5 - Bản sửa')
        ->and($exam->questions()->count())->toBe(2);

    $this->actingAs($admin)
        ->delete(route('admin.exams.destroy', $exam))
        ->assertRedirect(route('admin.exams.index'));

    $this->assertDatabaseMissing('exams', ['id' => $exam->id]);
});
