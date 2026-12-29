<?php

namespace App\Services;

use App\Models\Lesson;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiService
{
    private const BASE_URL = 'https://generativelanguage.googleapis.com/v1beta/models';

    /**
     * Danh sách model Gemini mặc định ổn định, phản hồi nhanh trên gói miễn phí.
     *
     * @var array<int, string>
     */
    private const DEFAULT_MODELS = [
        'gemini-3.5-flash-lite',
        'gemini-flash-lite-latest',
        'gemini-3.1-flash-lite',
    ];

    /**
     * Các mã lỗi HTTP tạm thời cho phép tự động chuyển sang model tiếp theo.
     *
     * @var array<int, int>
     */
    private const FALLBACK_STATUS_CODES = [404, 429, 503];

    /**
     * Sinh bộ câu hỏi trắc nghiệm JLPT N5 bám sát từ vựng và ngữ pháp của một bài học.
     *
     * @param  array<int, string>  $excludeQuestions
     * @return array<int, array{
     *     mondai_type: string,
     *     question_text: string,
     *     option_a: string,
     *     option_b: string,
     *     option_c: string,
     *     option_d: string,
     *     correct_answer: string,
     *     explanation: string
     * }>
     */
    public function generateLessonQuiz(Lesson $lesson, int $count = 5, array $excludeQuestions = []): array
    {
        $vocabularies = $lesson->vocabularies()
            ->select(['id', 'word', 'meaning'])
            ->inRandomOrder()
            ->limit(5)
            ->get();

        $grammars = $lesson->grammars()
            ->select(['id', 'pattern'])
            ->orderBy('id')
            ->get();

        $prompt = $this->buildPrompt($lesson, $count, $vocabularies, $grammars, $excludeQuestions);

        return $this->executePrompt($prompt);
    }

    /**
     * Sinh bộ câu hỏi đề thi thử JLPT N5 tổng hợp trải đều Bài 1 - 25 để Admin kiểm duyệt.
     *
     * @return array<int, array{
     *     mondai_type: string,
     *     question_text: string,
     *     option_a: string,
     *     option_b: string,
     *     option_c: string,
     *     option_d: string,
     *     correct_answer: string,
     *     explanation: string
     * }>
     */
    public function generateExamQuestions(int $count = 10, string $examTitle = ''): array
    {
        $prompt = $this->buildExamPrompt($count, $examTitle);

        return $this->executePrompt($prompt);
    }

    /**
     * Thực thi gọi Gemini API qua cơ chế 2 tầng bảo vệ (xoay vòng đa model và phục hồi lỗi).
     *
     * @return array<int, array{
     *     mondai_type: string,
     *     question_text: string,
     *     option_a: string,
     *     option_b: string,
     *     option_c: string,
     *     option_d: string,
     *     correct_answer: string,
     *     explanation: string
     * }>
     */
    private function executePrompt(string $prompt): array
    {
        $apiKey = config('services.gemini.api_key');

        if (blank($apiKey)) {
            throw new RuntimeException('Chưa cấu hình GEMINI_API_KEY trong hệ thống. Vui lòng thiết lập khóa API Google Gemini trong tệp .env.');
        }

        $lastException = null;
        $lastStatus = null;
        $lastApiError = null;
        $hadConnectionError = false;
        $models = $this->resolveModels();

        // Tầng 1 & Tầng 2: Xoay vòng qua danh sách model khả dụng khi gặp 503, 429, 404 hoặc lỗi kết nối mạng
        foreach ($models as $model) {
            try {
                $response = $this->requestModel($model, $apiKey, $prompt);
            } catch (ConnectionException $e) {
                $lastException = $e;
                $hadConnectionError = true;
                Log::warning('Gemini API connection failed, falling back to next model.', [
                    'model' => $model,
                    'error' => $e->getMessage(),
                ]);

                continue;
            }

            if ($response->failed()) {
                $status = $response->status();
                $apiError = $response->json('error.message');
                $lastStatus = $status;
                $lastApiError = $apiError;

                if ($status === 401 || $status === 403) {
                    throw new RuntimeException('GEMINI_API_KEY không hợp lệ hoặc không có quyền truy cập Gemini API.');
                }

                if (in_array($status, self::FALLBACK_STATUS_CODES, true)) {
                    Log::warning('Gemini model unavailable, falling back to next model.', [
                        'model' => $model,
                        'status' => $status,
                        'error' => $apiError,
                    ]);

                    continue;
                }

                throw new RuntimeException(
                    'Lỗi từ Google Gemini API'.($apiError ? ": {$apiError}" : " (HTTP {$status}).")
                );
            }

            $rawText = (string) $response->json('candidates.0.content.parts.0.text', '');

            if (blank($rawText)) {
                Log::warning('Gemini model returned empty response, falling back to next model.', [
                    'model' => $model,
                ]);

                continue;
            }

            return $this->parseAndNormalizeQuestions($rawText);
        }

        throw new RuntimeException(
            $this->buildFailureMessage($lastStatus, $lastApiError, $hadConnectionError),
            0,
            $lastException
        );
    }

    /**
     * Lấy danh sách model từ cấu hình (hoặc danh sách mặc định).
     *
     * @return array<int, string>
     */
    private function resolveModels(): array
    {
        $configured = config('services.gemini.models', self::DEFAULT_MODELS);

        if (is_string($configured)) {
            $configured = explode(',', $configured);
        }

        if (! is_array($configured)) {
            return self::DEFAULT_MODELS;
        }

        $models = array_values(array_filter(array_map(
            fn ($model): string => trim((string) $model),
            $configured
        )));

        return $models !== [] ? $models : self::DEFAULT_MODELS;
    }

    /**
     * Phân loại thông báo lỗi tiếng Việt rõ ràng khi tất cả các model đều thất bại.
     */
    private function buildFailureMessage(?int $lastStatus, ?string $lastApiError, bool $hadConnectionError): string
    {
        if ($lastStatus === 404) {
            return 'Các mô hình Google Gemini đã cấu hình không còn khả dụng (HTTP 404). Vui lòng cập nhật GEMINI_MODELS.';
        }

        if (in_array($lastStatus, [429, 503], true)) {
            return 'Hệ thống Google Gemini AI hiện đang quá tải hoặc chạm giới hạn lượt gọi. Vui lòng thử lại sau vài giây.';
        }

        if ($hadConnectionError) {
            return 'Không thể kết nối tới Google Gemini API (quá thời gian hoặc lỗi mạng). Vui lòng thử lại sau vài giây.';
        }

        return 'Không thể sinh câu hỏi từ Google Gemini AI'
            .($lastApiError ? ": {$lastApiError}" : '. Vui lòng thử lại sau vài giây.');
    }

    /**
     * Gửi yêu cầu sinh nội dung tới một model Gemini cụ thể.
     *
     * @throws ConnectionException
     */
    private function requestModel(string $model, string $apiKey, string $prompt): Response
    {
        return Http::timeout(15)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post(self::BASE_URL."/{$model}:generateContent", [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.7,
                ],
            ]);
    }

    /**
     * Xây dựng prompt sinh đề thi thử JLPT N5 tổng hợp trải đều Bài 1 - 25 Minna no Nihongo.
     */
    private function buildExamPrompt(int $count, string $examTitle): string
    {
        $titleNote = $examTitle !== '' ? " cho bộ đề \"{$examTitle}\"" : '';

        return <<<PROMPT
Bạn là chuyên gia biên soạn đề thi JLPT N5 chuẩn quốc tế.
Hãy biên soạn đúng {$count} câu hỏi trắc nghiệm tổng hợp trình độ JLPT N5{$titleNote}, trải đều kiến thức từ Bài 1 đến Bài 25 giáo trình Minna no Nihongo I (tuyệt đối không dùng kiến thức N4 trở lên).

YÊU CẦU PHÂN BỔ ĐA DẠNG 7 DẠNG BÀI JLPT N5:
1. "Cách đọc Kanji (漢字読み)"
2. "Biểu hiện chữ viết (表記)"
3. "Chọn từ theo ngữ cảnh (文脈規定)"
4. "Từ đồng nghĩa (言い換え類義)"
5. "Ngữ pháp điền trợ từ/chia thể (文の文法1)"
6. "Sắp xếp thứ tự câu dấu sao ★ (文の文法2)"
7. "Đọc hiểu ngắn (読解)"

YÊU CẦU ĐỊNH DẠNG ĐẦU RA:
Trả về một MẢNG JSON thuần túy gồm đúng {$count} object. Mỗi object BẮT BUỘC có đúng các key sau:
- "mondai_type": string
- "question_text": string
- "option_a": string
- "option_b": string
- "option_c": string
- "option_d": string
- "correct_answer": string ("A", "B", "C", hoặc "D")
- "explanation": string (giải thích chi tiết bằng tiếng Việt)
PROMPT;
    }

    /**
     * Xây dựng prompt ngắn gọn bám sát bài học và định dạng JSON chuẩn JLPT N5.
     *
     * @param  Collection<int, mixed>  $vocabularies
     * @param  Collection<int, mixed>  $grammars
     * @param  array<int, string>  $excludeQuestions
     */
    private function buildPrompt(
        Lesson $lesson,
        int $count,
        Collection $vocabularies,
        Collection $grammars,
        array $excludeQuestions
    ): string {
        $vocabLines = $vocabularies->map(
            fn ($vocab): string => "- {$vocab->word}: {$vocab->meaning}"
        )->implode("\n");

        $grammarLines = $grammars->map(
            fn ($grammar): string => "- {$grammar->pattern}"
        )->implode("\n");

        $excludeBlock = '';
        if (! empty($excludeQuestions)) {
            $recentExcludes = array_slice($excludeQuestions, -20);
            $formattedExcludes = implode("\n", array_map(
                fn (string $q): string => "- {$q}",
                $recentExcludes
            ));
            $excludeBlock = <<<TEXT

DANH SÁCH CÂU HỎI ĐÃ XUẤT HIỆN (KHÔNG SINH TRÙNG):
{$formattedExcludes}
TEXT;
        }

        $vocabSection = $vocabLines !== '' ? $vocabLines : '(Áp dụng từ vựng trọng tâm của bài học này trong Minna no Nihongo N5)';
        $grammarSection = $grammarLines !== '' ? $grammarLines : '(Áp dụng mẫu câu trọng tâm của bài học này trong Minna no Nihongo N5)';

        return <<<PROMPT
Bạn là giảng viên tiếng Nhật luyện thi JLPT N5 theo giáo trình Minna no Nihongo I.
Hãy tạo đúng {$count} câu hỏi trắc nghiệm JLPT N5 bám sát nội dung bài học:
Bài {$lesson->lesson_number}: {$lesson->title} (Giáo trình Minna no Nihongo N5)

PHẠM VI KIẾN THỨC BẮT BUỘC (không dùng kiến thức vượt cấp N4 trở lên):
[Từ vựng gợi ý của bài]
{$vocabSection}

[Công thức / Mẫu câu ngữ pháp của bài]
{$grammarSection}
{$excludeBlock}

YÊU CẦU PHÂN BỔ ĐA DẠNG CÁC DẠNG BÀI CHUẨN JLPT N5:
1. "Cách đọc Kanji (漢字読み)"
2. "Biểu hiện chữ viết (表記)"
3. "Chọn từ theo ngữ cảnh (文脈規定)"
4. "Từ đồng nghĩa (言い換え類義)"
5. "Ngữ pháp điền trợ từ/chia thể (文の文法1)"
6. "Sắp xếp thứ tự câu dấu sao ★ (文の文法2)"

YÊU CẦU ĐỊNH DẠNG ĐẦU RA:
Trả về một MẢNG JSON thuần túy gồm đúng {$count} object. Mỗi object BẮT BUỘC có đúng các key sau:
- "mondai_type": string
- "question_text": string
- "option_a": string
- "option_b": string
- "option_c": string
- "option_d": string
- "correct_answer": string ("A", "B", "C", hoặc "D")
- "explanation": string (giải thích chi tiết bằng tiếng Việt)
PROMPT;
    }

    /**
     * Giải mã và chuẩn hóa mảng câu hỏi JSON từ Gemini.
     *
     * @return array<int, array{
     *     mondai_type: string,
     *     question_text: string,
     *     option_a: string,
     *     option_b: string,
     *     option_c: string,
     *     option_d: string,
     *     correct_answer: string,
     *     explanation: string
     * }>
     */
    private function parseAndNormalizeQuestions(string $rawText): array
    {
        $cleaned = trim($rawText);
        if (str_starts_with($cleaned, '```')) {
            $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $cleaned) ?? $cleaned;
        }

        $decoded = json_decode(trim($cleaned), true);

        if (! is_array($decoded)) {
            throw new RuntimeException('Dữ liệu trả về từ Gemini AI không đúng định dạng JSON hợp lệ. Vui lòng thử lại.');
        }

        if (isset($decoded['questions']) && is_array($decoded['questions'])) {
            $decoded = $decoded['questions'];
        }

        $questions = [];
        foreach ($decoded as $item) {
            if (! is_array($item)) {
                continue;
            }

            $correct = strtoupper(trim((string) ($item['correct_answer'] ?? '')));
            if (! in_array($correct, ['A', 'B', 'C', 'D'], true)) {
                continue;
            }

            $questionText = trim((string) ($item['question_text'] ?? ''));
            if ($questionText === '') {
                continue;
            }

            $questions[] = [
                'mondai_type' => trim((string) ($item['mondai_type'] ?? 'Luyện tập N5')),
                'question_text' => $questionText,
                'option_a' => trim((string) ($item['option_a'] ?? '')),
                'option_b' => trim((string) ($item['option_b'] ?? '')),
                'option_c' => trim((string) ($item['option_c'] ?? '')),
                'option_d' => trim((string) ($item['option_d'] ?? '')),
                'correct_answer' => $correct,
                'explanation' => trim((string) ($item['explanation'] ?? 'Chưa có giải thích chi tiết.')),
            ];
        }

        if (empty($questions)) {
            throw new RuntimeException('Gemini AI không tạo được câu hỏi hợp lệ cho bài học này. Vui lòng thử lại.');
        }

        return $questions;
    }
}
