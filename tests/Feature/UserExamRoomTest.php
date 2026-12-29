<?php

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\User;
use Database\Seeders\ExamSeeder;

test('khách chưa đăng nhập hoặc tài khoản bị khóa bị chặn truy cập phòng thi thử N5', function () {
    $exam = Exam::create(['title' => 'Đề test', 'duration_minutes' => 15, 'pass_score' => 60]);

    $this->get('/exams')->assertRedirect('/login');
    $this->get(route('exams.take', $exam))->assertRedirect('/login');

    $locked = User::factory()->create(['is_active' => false]);
    $this->actingAs($locked)->get('/exams')->assertRedirect('/login');
});

test('ExamSeeder tạo sẵn đề thi thử N5 mẫu gồm 10 câu đủ dạng Mondai và không tạo trùng', function () {
    $this->seed(ExamSeeder::class);
    $this->seed(ExamSeeder::class);

    $exam = Exam::where('title', 'Đề thi thử JLPT N5 - Bộ đề chuẩn 10 câu (Đầy đủ các dạng Mondai)')->first();

    expect($exam)->not->toBeNull()
        ->and($exam->questions()->count())->toBe(10);
});

test('trang danh sách đề thi hiển thị bộ đề và chỉ hiển thị lịch sử thi của chính học viên', function () {
    $this->seed(ExamSeeder::class);

    $student = User::factory()->create(['is_active' => true]);
    $otherStudent = User::factory()->create(['is_active' => true]);
    $exam = Exam::firstOrFail();

    $myResult = ExamResult::create([
        'user_id' => $student->id,
        'exam_id' => $exam->id,
        'score' => 80,
        'correct_count' => 8,
        'total_questions' => 10,
        'is_passed' => true,
        'answers' => [],
    ]);

    $otherResult = ExamResult::create([
        'user_id' => $otherStudent->id,
        'exam_id' => $exam->id,
        'score' => 30,
        'correct_count' => 3,
        'total_questions' => 10,
        'is_passed' => false,
        'answers' => [],
    ]);

    $this->actingAs($student)
        ->get(route('exams.index'))
        ->assertOk()
        ->assertSee($exam->title)
        ->assertSee('80 / 100')
        ->assertSee('8 / 10 câu')
        ->assertSee(route('exams.result', $myResult))
        ->assertDontSee(route('exams.result', $otherResult));
});

test('phòng thi trực tuyến hiển thị câu hỏi, nhãn Mondai, lưới điều hướng và đồng hồ đếm ngược', function () {
    $this->seed(ExamSeeder::class);

    $student = User::factory()->create(['is_active' => true]);
    $exam = Exam::firstOrFail();

    $this->actingAs($student)
        ->get(route('exams.take', $exam))
        ->assertOk()
        ->assertSee($exam->title)
        ->assertSee('durationSeconds: 900')
        ->assertSee('Cách đọc Kanji (漢字読み)')
        ->assertSee('Nộp bài thi');
});

test('hệ thống chấm điểm tự động thang 100, xác định Đạt hoặc Chưa đạt và hiển thị chi tiết giải thích', function () {
    $student = User::factory()->create(['is_active' => true]);
    $exam = Exam::create([
        'title' => 'Đề kiểm tra nhanh N5',
        'duration_minutes' => 10,
        'pass_score' => 60,
    ]);

    $q1 = $exam->questions()->create([
        'mondai_type' => 'Cách đọc Kanji (漢字読み)',
        'question_text' => '「先生」 đọc là gì?',
        'option_a' => 'せんせい',
        'option_b' => 'がくせい',
        'option_c' => 'いしゃ',
        'option_d' => 'かいしゃいん',
        'correct_answer' => 'A',
        'explanation' => '先生 đọc là せんせい.',
    ]);

    $q2 = $exam->questions()->create([
        'mondai_type' => 'Ngữ pháp điền trợ từ/chia thể (文の文法1)',
        'question_text' => 'わたし（　）がくせいです。',
        'option_a' => 'の',
        'option_b' => 'は',
        'option_c' => 'を',
        'option_d' => 'に',
        'correct_answer' => 'B',
        'explanation' => 'Trợ từ は đánh dấu chủ đề.',
    ]);

    $q3 = $exam->questions()->create([
        'mondai_type' => 'Chọn từ theo ngữ cảnh (文脈規定)',
        'question_text' => '水を（　）ます。',
        'option_a' => 'たべ',
        'option_b' => 'よみ',
        'option_c' => 'のみ',
        'option_d' => 'み',
        'correct_answer' => 'C',
        'explanation' => 'のみます nghĩa là uống.',
    ]);

    // 2/3 câu đúng = 67% >= 60% -> Đạt
    $passResponse = $this->actingAs($student)->post(route('exams.submit', $exam), [
        'answers' => [
            $q1->id => 'A',
            $q2->id => 'B',
            $q3->id => 'A',
        ],
    ]);

    $passResult = ExamResult::latest('id')->firstOrFail();
    $passResponse->assertRedirect(route('exams.result', $passResult));

    expect($passResult->score)->toBe(67)
        ->and($passResult->correct_count)->toBe(2)
        ->and($passResult->total_questions)->toBe(3)
        ->and($passResult->is_passed)->toBeTrue();

    $this->actingAs($student)
        ->get(route('exams.result', $passResult))
        ->assertOk()
        ->assertSee('ĐẠT (合格)')
        ->assertSee('67')
        ->assertSeeInOrder(['2', '/3'])
        ->assertSee('先生 đọc là せんせい.');

    // 1/3 câu đúng = 33% < 60% -> Chưa đạt
    $failResponse = $this->actingAs($student)->post(route('exams.submit', $exam), [
        'answers' => [
            $q1->id => 'A',
            $q2->id => 'D',
        ],
    ]);

    $failResult = ExamResult::latest('id')->firstOrFail();
    $failResponse->assertRedirect(route('exams.result', $failResult));

    expect($failResult->score)->toBe(33)
        ->and($failResult->correct_count)->toBe(1)
        ->and($failResult->is_passed)->toBeFalse();

    $this->actingAs($student)
        ->get(route('exams.result', $failResult))
        ->assertOk()
        ->assertSee('CHƯA ĐẠT (不合格)');
});

test('học viên khác không thể xem chi tiết bài làm của người khác', function () {
    $owner = User::factory()->create(['is_active' => true]);
    $intruder = User::factory()->create(['is_active' => true]);
    $exam = Exam::create(['title' => 'Đề riêng', 'duration_minutes' => 15, 'pass_score' => 60]);

    $result = ExamResult::create([
        'user_id' => $owner->id,
        'exam_id' => $exam->id,
        'score' => 100,
        'correct_count' => 1,
        'total_questions' => 1,
        'is_passed' => true,
        'answers' => [],
    ]);

    $this->actingAs($intruder)
        ->get(route('exams.result', $result))
        ->assertForbidden();
});
