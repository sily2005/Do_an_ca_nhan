<?php

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

test('khách chưa đăng nhập hoặc tài khoản bị khóa không thể gọi API sinh bài tập AI', function () {
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    $this->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5])
        ->assertUnauthorized();

    $lockedUser = User::factory()->create(['is_active' => false]);

    $this->actingAs($lockedUser)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5])
        ->assertRedirect('/login');
});

test('trả về thông báo lỗi tiếng Việt rõ ràng khi thiếu GEMINI_API_KEY', function () {
    config(['services.gemini.api_key' => null]);

    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5])
        ->assertStatus(422)
        ->assertJsonStructure(['message'])
        ->assertJsonPath('message', 'Chưa cấu hình GEMINI_API_KEY trong hệ thống. Vui lòng thiết lập khóa API Google Gemini trong tệp .env.');
});

test('validate số lượng câu hỏi chỉ chấp nhận 5 hoặc 10', function () {
    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 7])
        ->assertStatus(422)
        ->assertJsonValidationErrors('count');
});

test('sinh câu hỏi AI thành công, lưu lịch sử chống trùng lặp trong session và truyền vào lần gọi sau', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);

    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Làm quen']);
    foreach (range(1, 7) as $i) {
        $lesson->vocabularies()->create([
            'word' => "学生{$i}",
            'reading' => "がくせい{$i}",
            'sino_vietnamese' => "HỌC SINH {$i}",
            'meaning' => "học sinh {$i}",
        ]);
    }
    $lesson->grammars()->create([
        'pattern' => '〜は〜です',
        'connection' => 'N1 は N2 です',
        'meaning' => 'N1 là N2',
        'usage_notes' => 'GHI_CHU_CHI_TIET_KHONG_DUOC_GUI',
        'examples' => 'VI_DU_KHONG_DUOC_GUI',
    ]);
    $lesson->grammars()->create([
        'pattern' => '〜ではありません',
        'meaning' => 'Không phải là',
    ]);

    $firstBatch = [
        [
            'mondai_type' => 'Cách đọc Kanji (漢字読み)',
            'question_text' => 'わたしは学生です。Từ 「学生」 đọc là gì?',
            'option_a' => 'せんせい',
            'option_b' => 'がくせい',
            'option_c' => 'かいしゃいん',
            'option_d' => 'いしゃ',
            'correct_answer' => 'B',
            'explanation' => '学生 (HỌC SINH) đọc là がくせい.',
        ],
    ];

    $secondBatch = [
        [
            'mondai_type' => 'Ngữ pháp điền trợ từ/chia thể (文の文法1)',
            'question_text' => 'わたし（  ）がくせいです。',
            'option_a' => 'は',
            'option_b' => 'の',
            'option_c' => 'を',
            'option_d' => 'に',
            'correct_answer' => 'A',
            'explanation' => 'Trợ từ は đánh dấu chủ đề của câu.',
        ],
    ];

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::sequence()
            ->push([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => json_encode($firstBatch, JSON_UNESCAPED_UNICODE)],
                            ],
                        ],
                    ],
                ],
            ], 200)
            ->push([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => json_encode($secondBatch, JSON_UNESCAPED_UNICODE)],
                            ],
                        ],
                    ],
                ],
            ], 200),
    ]);

    $firstResponse = $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5]);

    $firstResponse->assertOk()
        ->assertJsonCount(1, 'questions')
        ->assertJsonPath('questions.0.correct_answer', 'B')
        ->assertJsonPath('history_count', 1);

    $secondResponse = $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 10]);

    $secondResponse->assertOk()
        ->assertJsonCount(1, 'questions')
        ->assertJsonPath('history_count', 2);

    $sentRequests = Http::recorded();
    expect($sentRequests)->toHaveCount(2);

    /** @var Request $req1 */
    $req1 = $sentRequests[0][0];
    $promptText = $req1['contents'][0]['parts'][0]['text'];

    preg_match_all('/^- 学生\d+: học sinh \d+$/m', $promptText, $vocabMatches);

    expect($req1->url())->toBe('https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent')
        ->and($req1->header('x-goog-api-key'))->toBe(['test-gemini-key'])
        ->and($req1['generationConfig']['responseMimeType'])->toBe('application/json')
        ->and($req1['generationConfig']['temperature'])->toBe(0.7)
        ->and($promptText)->toContain('Bài 1: Làm quen (Giáo trình Minna no Nihongo N5)')
        ->and($vocabMatches[0])->toHaveCount(5)
        ->and($promptText)->toContain('- 〜は〜です')
        ->and($promptText)->toContain('- 〜ではありません')
        ->and($promptText)->not->toContain('HỌC SINH')
        ->and($promptText)->not->toContain('GHI_CHU_CHI_TIET_KHONG_DUOC_GUI')
        ->and($promptText)->not->toContain('VI_DU_KHONG_DUOC_GUI');

    /** @var Request $req2 */
    $req2 = $sentRequests[1][0];
    expect($req2['contents'][0]['parts'][0]['text'])->toContain('わたしは学生です。Từ 「学生」 đọc là gì?');

    expect(session("ai_quiz_history_{$lesson->id}"))->toBe([
        'わたしは学生です。Từ 「学生」 đọc là gì?',
        'わたし（  ）がくせいです。',
    ]);
});

test('tự động xoay vòng qua danh sách model mới khi gặp lỗi 503, 429 hoặc 404', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);

    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    $validPayload = [
        [
            'mondai_type' => 'Cách đọc Kanji (漢字読み)',
            'question_text' => '「日本」 đọc là gì?',
            'option_a' => 'にほん',
            'option_b' => 'ちゅうごく',
            'option_c' => 'かんこく',
            'option_d' => 'ベトナム',
            'correct_answer' => 'A',
            'explanation' => '日本 đọc là にほん.',
        ],
    ];

    Http::fake([
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent' => Http::response(['error' => ['message' => 'High demand']], 503),
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-lite-latest:generateContent' => Http::response(['error' => ['message' => 'Rate limit']], 429),
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite:generateContent' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => json_encode($validPayload, JSON_UNESCAPED_UNICODE)],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5])
        ->assertOk()
        ->assertJsonCount(1, 'questions')
        ->assertJsonPath('questions.0.correct_answer', 'A');

    $recordedUrls = collect(Http::recorded())
        ->map(fn (array $pair): string => $pair[0]->url())
        ->all();

    expect($recordedUrls)->toBe([
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent',
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-lite-latest:generateContent',
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite:generateContent',
    ]);
});

test('phân loại thông báo lỗi rõ ràng khi tất cả model trả về 503 hoặc 404', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);

    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['error' => ['message' => 'Service unavailable']], 503)
            ->push(['error' => ['message' => 'Service unavailable']], 503)
            ->push(['error' => ['message' => 'Service unavailable']], 503)
            ->push(['error' => ['message' => 'Model not found']], 404)
            ->push(['error' => ['message' => 'Model not found']], 404)
            ->push(['error' => ['message' => 'Model not found']], 404),
    ]);

    $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5])
        ->assertStatus(422)
        ->assertJsonPath('message', 'Hệ thống Google Gemini AI hiện đang quá tải hoặc chạm giới hạn lượt gọi. Vui lòng thử lại sau vài giây.');

    $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5])
        ->assertStatus(422)
        ->assertJsonPath('message', 'Các mô hình Google Gemini đã cấu hình không còn khả dụng (HTTP 404). Vui lòng cập nhật GEMINI_MODELS.');

    expect(Http::recorded())->toHaveCount(6);
});

test('sinh đề thi tổng hợp Admin trải đều Bài 1 đến Bài 25 không nhồi danh sách từ vựng dài', function () {
    config(['services.gemini.api_key' => 'test-gemini-key']);

    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);
    $lesson->vocabularies()->create([
        'word' => 'TU_VUNG_KHONG_NHAC_TRONG_DE_TONG_HOP',
        'reading' => 'test',
        'meaning' => 'test',
    ]);

    $examPayload = [
        [
            'mondai_type' => 'Cách đọc Kanji (漢字読み)',
            'question_text' => '「先生」 đọc là gì?',
            'option_a' => 'せんせい',
            'option_b' => 'がくせい',
            'option_c' => 'いしゃ',
            'option_d' => 'かいしゃ',
            'correct_answer' => 'A',
            'explanation' => '先生 đọc là せんせい.',
        ],
    ];

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => json_encode($examPayload, JSON_UNESCAPED_UNICODE)],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($admin)
        ->postJson(route('admin.exams.generate-ai'), ['count' => 10, 'title' => 'Đề tổng hợp N5'])
        ->assertOk()
        ->assertJsonCount(1, 'questions');

    /** @var Request $req */
    $req = Http::recorded()[0][0];
    $prompt = $req['contents'][0]['parts'][0]['text'];

    expect($req->url())->toBe('https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent')
        ->and($prompt)->toContain('Bài 1 đến Bài 25 giáo trình Minna no Nihongo I')
        ->and($prompt)->not->toContain('TU_VUNG_KHONG_NHAC_TRONG_DE_TONG_HOP');
});

test('dừng ngay lập tức khi GEMINI_API_KEY không hợp lệ', function () {
    config(['services.gemini.api_key' => 'invalid-key']);

    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::response([
            'error' => ['message' => 'API key not valid'],
        ], 403),
    ]);

    $this->actingAs($user)
        ->postJson(route('lessons.ai-quiz', $lesson), ['count' => 5])
        ->assertStatus(422)
        ->assertJsonPath('message', 'GEMINI_API_KEY không hợp lệ hoặc không có quyền truy cập Gemini API.');

    expect(Http::recorded())->toHaveCount(1);
});

test('giao diện bài học có đầy đủ các nút điều khiển Tab 3 luyện tập AI', function () {
    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);

    $this->actingAs($user)
        ->get(route('lessons.show', $lesson))
        ->assertOk()
        ->assertSee('Tạo bài tập bằng AI')
        ->assertSee('Làm lại các câu làm sai')
        ->assertSee('Sinh bộ câu hỏi mới (Không trùng lặp)');
});
