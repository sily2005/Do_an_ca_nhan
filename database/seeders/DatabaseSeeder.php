<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo tài khoản Admin và User mẫu
        User::create([
            'name' => 'Quản trị viên',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Nguyễn Thị Trang',
            'email' => 'user@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // 2. Nạp 25 bài học & Từ vựng từ thư mục minna-no-nihongo-n5
        $lessonsMap = [];
        for ($i = 1; $i <= 25; $i++) {
            $unitFolder = database_path('data/minna-no-nihongo-n5/unit-'.str_pad($i, 2, '0', STR_PAD_LEFT));
            $metaFile = $unitFolder.'/_meta.json';
            $vocabFile = $unitFolder.'/vocabulary.json';

            $meta = File::exists($metaFile) ? json_decode(File::get($metaFile), true) : [];

            $lesson = Lesson::create([
                'lesson_number' => $i,
                'title' => $meta['title'] ?? "Bài {$i}: Minna no Nihongo N5",
                'description' => $meta['description'] ?? null,
            ]);

            $lessonsMap[$i] = $lesson;

            if (File::exists($vocabFile)) {
                $vocabs = json_decode(File::get($vocabFile), true) ?? [];
                foreach ($vocabs as $v) {
                    $lesson->vocabularies()->create([
                        'word' => $v['word'] ?? '',
                        'reading' => $v['reading'] ?? ($v['word'] ?? ''),
                        'sino_vietnamese' => ! empty($v['sinoVietnamese']) ? $v['sinoVietnamese'] : null,
                        'meaning' => $v['meaning'] ?? '',
                        'example' => $v['example'] ?? null,
                    ]);
                }
            }
        }

        // 3. Bảng ánh xạ 81 mẫu ngữ pháp N5 về đúng Bài 1 - 25 Minna no Nihongo
        $grammarToLessonMap = [
            // Bài 1
            'bunpou-n5-wa' => 1, 'bunpou-n5-desu' => 1, 'bunpou-n5-de-wa-arimasen-ja-nai' => 1,
            'bunpou-n5-ka-question' => 1, 'bunpou-n5-mo' => 1, 'bunpou-n5-no' => 1,
            // Bài 2
            'bunpou-n5-kore-sore-are-dore' => 2, 'bunpou-n5-kono-sono-ano-dono' => 2, 'bunpou-n5-ka-or' => 2,
            // Bài 3
            'bunpou-n5-koko-soko-asoko-doko' => 3,
            // Bài 4
            'bunpou-n5-ni-time' => 4, 'bunpou-n5-kara-from' => 4, 'bunpou-n5-made' => 4,
            'bunpou-n5-masu' => 4, 'bunpou-n5-masen' => 4, 'bunpou-n5-mashita' => 4, 'bunpou-n5-masen-deshita' => 4,
            // Bài 5
            'bunpou-n5-ni-destination' => 5, 'bunpou-n5-e' => 5, 'bunpou-n5-de-means' => 5,
            'bunpou-n5-to-with' => 5, 'bunpou-n5-goro' => 5, 'bunpou-n5-yo' => 5,
            // Bài 6
            'bunpou-n5-o' => 6, 'bunpou-n5-de-place' => 6, 'bunpou-n5-masen-ka' => 6,
            'bunpou-n5-mashou' => 6, 'bunpou-n5-nani-mo-nai-dare-mo-nai' => 6,
            // Bài 7
            'bunpou-n5-ni-indirect-object' => 7, 'bunpou-n5-mou-ta' => 7, 'bunpou-n5-mada-te-inai' => 7,
            // Bài 8
            'bunpou-n5-na-na-adjective' => 8, 'bunpou-n5-ku-nai-katta-ku-nakatta' => 8,
            'bunpou-n5-amari-nai' => 8, 'bunpou-n5-ga-but' => 8, 'bunpou-n5-ne' => 8,
            // Bài 9
            'bunpou-n5-ga-suki-ga-kirai' => 9, 'bunpou-n5-ga-jouzu-ga-heta' => 9,
            'bunpou-n5-zenzen-nai' => 9, 'bunpou-n5-kara-reason' => 9,
            // Bài 10
            'bunpou-n5-ga-aru-ga-iru' => 10, 'bunpou-n5-ni-location' => 10,
            'bunpou-n5-to-and' => 10, 'bunpou-n5-ya' => 10,
            // Bài 11
            'bunpou-n5-kurai-gurai' => 11, 'bunpou-n5-ni-frequency' => 11, 'bunpou-n5-dake' => 11,
            // Bài 12
            'bunpou-n5-deshita' => 12, 'bunpou-n5-yori' => 12, 'bunpou-n5-no-hou-ga-yori' => 12,
            'bunpou-n5-to-to-dochira-ga' => 12, 'bunpou-n5-no-naka-de-ga-ichiban' => 12,
            // Bài 13
            'bunpou-n5-ga-hoshii' => 13, 'bunpou-n5-tai' => 13, 'bunpou-n5-ni-iku' => 13,
            'bunpou-n5-nani-ka-dare-ka-doko-ka' => 13, 'bunpou-n5-o-kudasai' => 13,
            // Bài 14
            'bunpou-n5-te-kudasai' => 14, 'bunpou-n5-te-iru' => 14, 'bunpou-n5-mashou-ka' => 14, 'bunpou-n5-ga-subject' => 14,
            // Bài 15
            'bunpou-n5-te-mo-ii' => 15, 'bunpou-n5-te-wa-ikenai' => 15,
            // Bài 16
            'bunpou-n5-te' => 16, 'bunpou-n5-te-kara' => 16, 'bunpou-n5-kute-de' => 16,
            // Bài 17
            'bunpou-n5-nai' => 17, 'bunpou-n5-naide-kudasai' => 17,
            'bunpou-n5-nakereba-naranai-nakute-wa-ikenai' => 17, 'bunpou-n5-nakute-mo-ii' => 17,
            // Bài 18
            'bunpou-n5-mae-ni' => 18,
            // Bài 19
            'bunpou-n5-ta' => 19, 'bunpou-n5-ta-koto-ga-aru' => 19,
            'bunpou-n5-tari-tari-suru' => 19, 'bunpou-n5-ku-naru-ni-naru' => 19,
            // Bài 20
            'bunpou-n5-da' => 20,
            // Bài 21
            'bunpou-n5-deshou' => 21, 'bunpou-n5-to-iu-named' => 21,
            // Bài 23
            'bunpou-n5-ato-de' => 23, 'bunpou-n5-ni-suru' => 23,
            // Bài 24
            'bunpou-n5-nagara' => 24,
        ];

        // 4. Quét thư mục grammar/ và nạp đúng vào từng bài Minna no Nihongo
        $grammarDir = database_path('data/grammar');
        if (File::isDirectory($grammarDir)) {
            foreach (File::files($grammarDir) as $file) {
                $data = json_decode(File::get($file->getPathname()), true);
                if (! is_array($data) || ($data['level'] ?? '') !== 'N5') {
                    continue;
                }

                $grammarId = $data['id'] ?? '';
                // Nếu không có trong bảng map (hoặc thuộc bài 22, 25) thì gán mặc định vào bài phù hợp
                $lessonNumber = $grammarToLessonMap[$grammarId] ?? 22;

                if (isset($lessonsMap[$lessonNumber])) {
                    $exampleLines = [];
                    foreach ($data['examples'] ?? [] as $ex) {
                        $ja = $ex['ja'] ?? '';
                        $vi = $ex['vi'] ?? '';
                        if ($ja) {
                            $exampleLines[] = "{$ja} ({$vi})";
                        }
                    }

                    $lessonsMap[$lessonNumber]->grammars()->create([
                        'pattern' => $data['pattern'] ?? ($data['title'] ?? ''),
                        'connection' => $data['connection'] ?? null,
                        'meaning' => $data['meaningVi'] ?? ($data['meaning'] ?? ''),
                        'usage_notes' => $data['usageNotes'] ?? null,
                        'examples' => ! empty($exampleLines) ? implode("\n", $exampleLines) : null,
                    ]);
                }
            }
        }

        // 5. Tạo 1 Đề thi thử N5 mẫu
        $exam = Exam::create([
            'title' => 'Đề thi thử JLPT N5 - Tổng hợp sơ cấp',
            'duration_minutes' => 30,
            'pass_score' => 60,
        ]);

        $exam->questions()->createMany([
            [
                'question_text' => 'わたし（  ）がくせいです。',
                'option_a' => 'の',
                'option_b' => 'は',
                'option_c' => 'も',
                'option_d' => 'か',
                'correct_answer' => 'B',
                'explanation' => 'Trợ từ は (wa) đứng sau danh từ để đánh dấu chủ ngữ của câu: Tôi là học sinh.',
            ],
            [
                'question_text' => 'Từ 「先生」 có cách đọc và nghĩa là gì?',
                'option_a' => 'がくせい - Học sinh',
                'option_b' => 'いしゃ - Bác sĩ',
                'option_c' => 'せんせい - Thầy/cô giáo',
                'option_d' => 'かいしゃいん - Nhân viên công ty',
                'correct_answer' => 'C',
                'explanation' => '先生 (TIÊN SINH) đọc là せんせい, nghĩa là thầy giáo, cô giáo.',
            ],
        ]);

        $this->call(ExamSeeder::class);
    }
}
