<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    /**
     * Nạp bộ đề thi thử JLPT N5 mẫu gồm 10 câu hỏi đầy đủ các dạng Mondai.
     */
    public function run(): void
    {
        $title = 'Đề thi thử JLPT N5 - Bộ đề chuẩn 10 câu (Đầy đủ các dạng Mondai)';

        $exam = Exam::query()->firstOrCreate(
            ['title' => $title],
            [
                'duration_minutes' => 15,
                'pass_score' => 60,
            ]
        );

        if ($exam->questions()->exists()) {
            return;
        }

        $exam->questions()->createMany([
            [
                'mondai_type' => 'Cách đọc Kanji (漢字読み)',
                'question_text' => 'まいにち 【学校】 へ いきます。Từ trong ngoặc đọc là gì?',
                'option_a' => 'がくせい',
                'option_b' => 'がっこう',
                'option_c' => 'かいしゃ',
                'option_d' => 'ぎんこう',
                'correct_answer' => 'B',
                'explanation' => '「学校」(HỌC HIỆU) đọc là がっこう (gakkō), nghĩa là trường học. Các đáp án khác: がくせい (học sinh), かいしゃ (công ty), ぎんこう (ngân hàng).',
            ],
            [
                'mondai_type' => 'Cách đọc Kanji (漢字読み)',
                'question_text' => 'あしたの 【午前】 9じに あいましょう。Từ trong ngoặc đọc là gì?',
                'option_a' => 'ごぜん',
                'option_b' => 'ごご',
                'option_c' => 'まいあさ',
                'option_d' => 'こんしゅう',
                'correct_answer' => 'A',
                'explanation' => '「午前」(NGỌ TIỀN) đọc là ごぜん (gozen), nghĩa là buổi sáng / trước 12 giờ trưa. 「午後」(ごご) là buổi chiều.',
            ],
            [
                'mondai_type' => 'Biểu hiện chữ viết (表記)',
                'question_text' => 'へやの なかで 【ほん】 を よみます。Chữ Kanji nào tương ứng với từ trong ngoặc?',
                'option_a' => '木',
                'option_b' => '休',
                'option_c' => '本',
                'option_d' => '体',
                'correct_answer' => 'C',
                'explanation' => 'ほん (quyển sách) viết bằng chữ Kanji là 「本」(BỔN). 木 là cây, 休 là nghỉ ngơi, 体 là cơ thể.',
            ],
            [
                'mondai_type' => 'Biểu hiện chữ viết (表記)',
                'question_text' => 'あついので 【あいすくりーむ】 が たべたいです。Cách viết Katakana nào đúng?',
                'option_a' => 'アイスクリーム',
                'option_b' => 'アリスクリム',
                'option_c' => 'アイスクイーム',
                'option_d' => 'エスクリーム',
                'correct_answer' => 'A',
                'explanation' => 'Từ mượn "ice cream" viết bằng Katakana chuẩn là 「アイスクリーム」.',
            ],
            [
                'mondai_type' => 'Chọn từ theo ngữ cảnh (文脈規定)',
                'question_text' => 'きのう デパートで あたらしい （　　） を かいました。',
                'option_a' => 'きっぷ',
                'option_b' => 'かばん',
                'option_c' => 'えき',
                'option_d' => 'ひこうき',
                'correct_answer' => 'B',
                'explanation' => 'Câu có nghĩa: "Hôm qua tôi đã mua một chiếc túi xách (かばん) mới ở trung tâm thương mại." きっぷ là vé tàu, えき là nhà ga, ひこうき là máy bay.',
            ],
            [
                'mondai_type' => 'Từ đồng nghĩa (言い換え類義)',
                'question_text' => 'Câu nào có nghĩa gần giống nhất với: 「この へやは とても きれいです。」',
                'option_a' => 'この へやは あまり ひろくないです。',
                'option_b' => 'この へやは きたなくないです。',
                'option_c' => 'この へやは たいへん しずかです。',
                'option_d' => 'この へやは すこし ふるいです。',
                'correct_answer' => 'B',
                'explanation' => 'きれい (đẹp, sạch sẽ) đồng nghĩa gần nhất với きたなくない (không bẩn/không bừa bộn). しずか là yên tĩnh, ひろい là rộng, ふるい là cũ.',
            ],
            [
                'mondai_type' => 'Ngữ pháp điền trợ từ/chia thể (文の文法1)',
                'question_text' => 'わたしは いつも バス （　　） かいしゃへ いきます。',
                'option_a' => 'を',
                'option_b' => 'に',
                'option_c' => 'で',
                'option_d' => 'と',
                'correct_answer' => 'C',
                'explanation' => 'Trợ từ 「で」 đứng sau phương tiện giao thông (バスで = bằng xe buýt) để chỉ phương tiện di chuyển.',
            ],
            [
                'mondai_type' => 'Ngữ pháp điền trợ từ/chia thể (文の文法1)',
                'question_text' => 'すみませんが、ここに なまえを （　　） ください。',
                'option_a' => 'かいて',
                'option_b' => 'かく',
                'option_c' => 'かきます',
                'option_d' => 'かいた',
                'correct_answer' => 'A',
                'explanation' => 'Mẫu câu yêu cầu lịch sự dùng 「Động từ thể て + ください」. Động từ かく (viết) chia sang thể て là かいて.',
            ],
            [
                'mondai_type' => 'Sắp xếp thứ tự câu dấu sao ★ (文の文法2)',
                'question_text' => "Chọn từ nằm ở vị trí dấu ★:\nつくえの ＿＿＿ ＿＿＿ ★ ＿＿＿ あります。\n1. 上に　2. ノートが　3. しろい　4. 三さつ",
                'option_a' => '上に',
                'option_b' => 'ノートが',
                'option_c' => 'しろい',
                'option_d' => '三さつ',
                'correct_answer' => 'B',
                'explanation' => 'Thứ tự câu đúng là: 「つくえの 上に(1) しろい(3) ノートが(2) 三さつ(4) あります。」(Trên bàn có 3 quyển vở màu trắng). Do đó vị trí ★ là ノートが (B).',
            ],
            [
                'mondai_type' => 'Đọc hiểu ngắn (読解)',
                'question_text' => "Đọc đoạn văn sau và trả lời câu hỏi:\n「わたしは まいにち あさ 6じに おきます。あさごはんを たべてから、7じはんに うちを でます。かいしゃは 9じから 5じまでです。」\nHỏi: Người này mấy giờ ra khỏi nhà?",
                'option_a' => '6 giờ sáng',
                'option_b' => '7 giờ sáng',
                'option_c' => '7 giờ 30 sáng',
                'option_d' => '9 giờ sáng',
                'correct_answer' => 'C',
                'explanation' => 'Trong đoạn văn có câu 「7じはんに うちを でます。」 (Tôi ra khỏi nhà lúc 7 giờ rưỡi). 「はん」 nghĩa là rưỡi (30 phút).',
            ],
        ]);
    }
}
