<?php

use App\Models\Lesson;
use App\Models\User;

test('khách chưa đăng nhập bị chuyển hướng về trang login khi truy cập các trang học tập', function (string $uri) {
    $this->get($uri)->assertRedirect('/login');
})->with([
    '/',
    '/alphabet',
    '/starred-vocabularies',
]);

test('tài khoản bị khóa bị chặn khỏi trang bảng chữ cái và từ vựng chưa nhớ', function (string $uri) {
    $lockedUser = User::factory()->create(['is_active' => false]);

    $this->actingAs($lockedUser)
        ->get($uri)
        ->assertRedirect('/login')
        ->assertSessionHas('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
})->with([
    '/',
    '/alphabet',
    '/starred-vocabularies',
]);

test('trang bảng chữ cái hiển thị đầy đủ Hiragana và Katakana', function () {
    $user = User::factory()->create(['is_active' => true]);

    $this->actingAs($user)
        ->get('/alphabet')
        ->assertOk()
        ->assertSee('Bảng chữ cái Hiragana &amp; Katakana', false)
        ->assertSee('Hiragana (ひらがな)')
        ->assertSee('Katakana (カタカナ)')
        ->assertSee('speakJapanese');
});

test('trang chủ hiển thị bài học đầu tiên cùng thanh điều hướng và 3 tab học tập', function () {
    $user = User::factory()->create(['is_active' => true]);

    $lesson1 = Lesson::create([
        'lesson_number' => 1,
        'title' => 'Bài 1: Làm quen',
        'description' => 'Giới thiệu bản thân và nghề nghiệp',
        'vocab_youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'grammar_youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
    ]);

    $lesson1->vocabularies()->create([
        'word' => 'わたし',
        'reading' => 'わたし',
        'meaning' => 'tôi',
        'example' => 'わたしは学生です。',
    ]);

    $lesson1->grammars()->create([
        'pattern' => '〜は〜です',
        'connection' => 'N1 は N2 です',
        'meaning' => 'N1 là N2',
        'usage_notes' => 'Trợ từ は đọc là wa.',
        'examples' => '私は学生です。 (Tôi là sinh viên.)',
    ]);

    $this->actingAs($user)
        ->get('/')
        ->assertOk()
        ->assertSee('Nihongo N5 AI')
        ->assertSee('Bài 1: Làm quen')
        ->assertSee('Từ vựng')
        ->assertSee('Ngữ pháp')
        ->assertSee('Bài tập luyện tập AI')
        ->assertSee('Danh sách từ vựng')
        ->assertSee('Thẻ Flashcard 3D')
        ->assertSee('Game Nối từ')
        ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ')
        ->assertSee('〜は〜です');
});

test('người học có thể chuyển sang bài học cụ thể qua route lessons.show', function () {
    $user = User::factory()->create(['is_active' => true]);

    $lesson1 = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);
    $lesson2 = Lesson::create(['lesson_number' => 2, 'title' => 'Đồ vật quanh ta']);

    $lesson2->vocabularies()->create([
        'word' => 'ほん',
        'reading' => 'ほん',
        'sino_vietnamese' => 'BỔN',
        'meaning' => 'sách',
    ]);

    $this->actingAs($user)
        ->get(route('lessons.show', $lesson2))
        ->assertOk()
        ->assertSee('Đồ vật quanh ta')
        ->assertSee('ほん')
        ->assertSee('BỔN');
});

test('học viên có thể đánh dấu sao và bỏ sao từ vựng qua AJAX', function () {
    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);
    $vocab = $lesson->vocabularies()->create([
        'word' => '先生',
        'reading' => 'せんせい',
        'sino_vietnamese' => 'TIÊN SINH',
        'meaning' => 'thầy, cô giáo',
    ]);

    $this->actingAs($user)
        ->postJson(route('vocabularies.toggle-star', $vocab))
        ->assertOk()
        ->assertJson([
            'starred' => true,
            'vocabulary_id' => $vocab->id,
            'starred_count' => 1,
        ]);

    $this->assertDatabaseHas('user_vocabularies', [
        'user_id' => $user->id,
        'vocabulary_id' => $vocab->id,
    ]);

    $this->actingAs($user)
        ->postJson(route('vocabularies.toggle-star', $vocab))
        ->assertOk()
        ->assertJson([
            'starred' => false,
            'vocabulary_id' => $vocab->id,
            'starred_count' => 0,
        ]);

    $this->assertDatabaseMissing('user_vocabularies', [
        'user_id' => $user->id,
        'vocabulary_id' => $vocab->id,
    ]);
});

test('trang từ vựng chưa nhớ chỉ hiển thị từ đã gắn sao và hỗ trợ lọc theo bài học', function () {
    $user = User::factory()->create(['is_active' => true]);
    $otherUser = User::factory()->create(['is_active' => true]);

    $lesson1 = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);
    $lesson2 = Lesson::create(['lesson_number' => 2, 'title' => 'Bài 2']);

    $vocab1 = $lesson1->vocabularies()->create([
        'word' => 'がくせい',
        'reading' => 'がくせい',
        'meaning' => 'học sinh',
    ]);

    $vocab2 = $lesson2->vocabularies()->create([
        'word' => 'とけい',
        'reading' => 'とけい',
        'meaning' => 'đồng hồ',
    ]);

    $otherVocab = $lesson2->vocabularies()->create([
        'word' => 'かばん',
        'reading' => 'かばん',
        'meaning' => 'cặp sách',
    ]);

    $user->starredVocabularies()->attach([$vocab1->id, $vocab2->id]);
    $otherUser->starredVocabularies()->attach([$otherVocab->id]);

    $this->actingAs($user)
        ->get('/starred-vocabularies')
        ->assertOk()
        ->assertSee('がくせい')
        ->assertSee('とけい')
        ->assertDontSee('かばん');

    $this->actingAs($user)
        ->get('/starred-vocabularies?lesson_id='.$lesson2->id)
        ->assertOk()
        ->assertSee('とけい')
        ->assertDontSee('がくせい');
});

test('flashcard 3D ở trang bài học và từ vựng chưa nhớ hỗ trợ xáo trộn bật tắt và tự động phát âm khi lật thẻ', function () {
    $user = User::factory()->create(['is_active' => true]);
    $lesson = Lesson::create(['lesson_number' => 1, 'title' => 'Bài 1']);
    $vocab = $lesson->vocabularies()->create([
        'word' => '水',
        'reading' => 'みず',
        'meaning' => 'nước',
    ]);
    $user->starredVocabularies()->attach($vocab->id);

    $this->actingAs($user)
        ->get(route('lessons.show', $lesson))
        ->assertOk()
        ->assertSee('Đang xáo trộn')
        ->assertSee('toggleShuffle()')
        ->assertSee('window.flipFlashcard(this)')
        ->assertSee('window.toggleFlashcardShuffle(this)');

    $this->actingAs($user)
        ->get(route('vocabularies.starred'))
        ->assertOk()
        ->assertSee('Đang xáo trộn')
        ->assertSee('toggleShuffle()')
        ->assertSee('window.flipFlashcard(this)')
        ->assertSee('window.toggleFlashcardShuffle(this)');
});
