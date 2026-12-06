<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiNoteService
{
    /**
     * Generate AI Summary
     */
    public function summarize(string $content, string $language = 'Malay'): string
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        if (blank($apiKey)) {
            throw new RuntimeException('Gemini API Key tidak dijumpai.');
        }

        $prompt = "You are an expert educational assistant.

Create a clear, accurate and well-structured summary based only on the notes provided.

Requirements:
- Write in {$language}.
- Use correct grammar and spelling.
- Organize the summary using headings and bullet points.
- Highlight important concepts and definitions.
- Explain difficult concepts in simple language.
- Do not invent information that is not in the notes.
- Make the summary easy for students to understand.

NOTES:
{$content}";

        $response = Http::timeout(120)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 4096,
                    ],
                ]
            );

        $response->throw();

        $parts = data_get(
            $response->json(),
            'candidates.0.content.parts',
            []
        );

        $summary = collect($parts)
            ->pluck('text')
            ->filter()
            ->implode("\n");

        if (blank($summary)) {
            throw new RuntimeException(
                'Gemini tidak menghasilkan teks ringkasan.'
            );
        }

        return $summary;
    }


    
/**
 * Generate AI Mind Map
 */
public function generateMindMap(
    string $content,
    string $language = 'Malay'
): string {

    $apiKey = config('services.gemini.api_key');
    $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

    if (blank($apiKey)) {
        throw new RuntimeException('Gemini API Key tidak dijumpai.');
    }

    $prompt = "You are a professional educational mind map architect and multilingual educational content expert.

YOUR MOST IMPORTANT TASK:
Transform the provided study notes into a highly organized hierarchical mind map.

MANDATORY OUTPUT LANGUAGE:
The required output language is: {$language}.

STRICT LANGUAGE REQUIREMENTS:
1. Write EVERY heading, subheading and detail entirely in {$language}.
2. The source notes may be written in a completely different language. You MUST translate and adapt their meaning into {$language}.
3. NEVER follow the source notes' language automatically.
4. NEVER mix the source language with {$language}.
5. Do not produce English headings unless English is the requested language.
6. Preserve technical terms only when necessary. Explain them in {$language}.
7. Use natural grammar, correct spelling and appropriate educational terminology in {$language}.
8. Before returning the result, check that the entire mind map follows {$language}.

STRICT STRUCTURE RULES:
1. Start with exactly ONE main heading using #.
2. Use ## for the main branches.
3. Use ### for subtopics belonging to a main branch.
4. Use #### for details, examples and explanations belonging to a subtopic.
5. Never skip heading levels.
6. Every heading must belong to a parent heading.
7. Never create independent or disconnected topics.
8. Do not use bullet points, numbered lists or tables.
9. Do not create multiple # main headings.
10. Keep related information grouped under the correct parent topic.

EXAMPLES AND QUESTIONS:
- Keep every example under its relevant concept.
- Keep questions and their answers together under the same subtopic.
- An answer must never become a separate main branch.
- Do not separate examples from the concept they explain.
- Group similar examples under one suitable subtopic.

CONTENT QUALITY:
- Identify the main concepts and their relationships.
- Include important definitions, characteristics and examples.
- Use concise and meaningful headings.
- Avoid repeating the same information.
- Do not invent facts or information.
- Do not omit important concepts from the notes.

OUTPUT FORMAT:
- Return ONLY Markdown headings.
- Do not include introductions or conclusions.
- Ensure the hierarchy is logically connected.
- All output must be in {$language}.

NOTES:
{$content}";

    $response = Http::timeout(120)
        ->withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 4096,
                ],
            ]
        );

    $response->throw();

    $parts = data_get(
        $response->json(),
        'candidates.0.content.parts',
        []
    );

    $mindMap = collect($parts)
        ->pluck('text')
        ->filter()
        ->implode("\n");

    if (blank($mindMap)) {
        throw new RuntimeException(
            'Gemini tidak menghasilkan mind map.'
        );
    }

    return $mindMap;
}





/**
 * Generate Adaptive AI Quiz
 */
public function generateQuiz(
    string $content,
    string $language = 'Malay',
    string $difficultyLevel = 'medium'
): array {

    $apiKey = config('services.gemini.api_key');
    $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

    if (blank($apiKey)) {
        throw new RuntimeException('Gemini API Key tidak dijumpai.');
    }

    // Validate difficulty level
    if (!in_array($difficultyLevel, ['easy', 'medium', 'hard'], true)) {
        $difficultyLevel = 'medium';
    }

    // Adaptive question distribution
    $difficultyDistribution = match ($difficultyLevel) {
        'easy' => [
            'easy' => 7,
            'medium' => 3,
            'hard' => 0,
        ],

        'hard' => [
            'easy' => 0,
            'medium' => 3,
            'hard' => 7,
        ],

        default => [
            'easy' => 3,
            'medium' => 4,
            'hard' => 3,
        ],
    };

    $easyCount = $difficultyDistribution['easy'];
    $mediumCount = $difficultyDistribution['medium'];
    $hardCount = $difficultyDistribution['hard'];

    $prompt = <<<PROMPT
You are an expert educational assessment specialist.

Generate exactly 10 multiple-choice questions based ONLY on the study notes.

LANGUAGE:
- Selected language: {$language}
- All questions, options, topics and explanations must use {$language}.
- Use natural and grammatically correct language.

ADAPTIVE DIFFICULTY:
The student's current difficulty level is: {$difficultyLevel}

Generate exactly:
- Easy questions: {$easyCount}
- Medium questions: {$mediumCount}
- Hard questions: {$hardCount}

Difficulty definitions:
- easy: basic understanding and recall.
- medium: explanation, interpretation and application.
- hard: deeper reasoning, analysis and problem solving.

IMPORTANT:
Follow the exact difficulty distribution.
Do not randomly change the difficulty levels.

QUESTION REQUIREMENTS:
- Exactly 10 questions.
- Exactly 4 answer options per question.
- Only ONE correct answer.
- Avoid duplicate questions.
- Test understanding and application.
- Do not invent facts outside the notes.

TOPIC CLASSIFICATION:
- Every question must contain a topic.
- Use short, meaningful and consistent topic names.
- Avoid generic topics.

OUTPUT:
Return ONLY valid JSON.
No Markdown code blocks.

Use this exact structure:

{
  "title": "Quiz Title",
  "questions": [
    {
      "question": "Question text",
      "topic": "Topic name",
      "difficulty": "medium",
      "options": [
        "Option A",
        "Option B",
        "Option C",
        "Option D"
      ],
      "correct_answer": 0,
      "explanation": "Explanation"
    }
  ]
}

VALIDATION RULES:
- correct_answer must be an integer from 0 to 3.
- Every question must contain all required fields.
- Exactly four non-empty options.
- difficulty must be easy, medium or hard.
- All text must use {$language}.
- Follow the exact difficulty distribution.

STUDY NOTES:
{$content}
PROMPT;

    $response = Http::timeout(120)
        ->withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 8192,
                    'responseMimeType' => 'application/json',
                ],
            ]
        );

    $response->throw();

    $parts = data_get(
        $response->json(),
        'candidates.0.content.parts',
        []
    );

    $quizText = collect($parts)
        ->pluck('text')
        ->filter()
        ->implode("\n");

    if (blank($quizText)) {
        throw new RuntimeException(
            'Gemini tidak menghasilkan soalan kuiz.'
        );
    }

    $quiz = json_decode($quizText, true);

    if (
        !is_array($quiz) ||
        !isset($quiz['title']) ||
        !isset($quiz['questions']) ||
        !is_array($quiz['questions']) ||
        count($quiz['questions']) !== 10
    ) {
        throw new RuntimeException(
            'Format kuiz yang dijana oleh Gemini tidak sah.'
        );
    }

    $actualDistribution = [
        'easy' => 0,
        'medium' => 0,
        'hard' => 0,
    ];

    foreach ($quiz['questions'] as $question) {

        if (
            !isset($question['question']) ||
            !isset($question['topic']) ||
            !is_string($question['topic']) ||
            trim($question['topic']) === '' ||
            !isset($question['difficulty']) ||
            !in_array(
                $question['difficulty'],
                ['easy', 'medium', 'hard'],
                true
            ) ||
            !isset($question['options']) ||
            !is_array($question['options']) ||
            count($question['options']) !== 4 ||
            !isset($question['correct_answer']) ||
            !is_int($question['correct_answer']) ||
            $question['correct_answer'] < 0 ||
            $question['correct_answer'] > 3 ||
            !isset($question['explanation'])
        ) {
            throw new RuntimeException(
                'Struktur soalan kuiz tidak lengkap atau tidak sah.'
            );
        }

        foreach ($question['options'] as $option) {
            if (!is_string($option) || trim($option) === '') {
                throw new RuntimeException(
                    'Pilihan jawapan kuiz tidak sah.'
                );
            }
        }

        $actualDistribution[$question['difficulty']]++;
    }

    if ($actualDistribution !== $difficultyDistribution) {
        throw new RuntimeException(
            'Agihan tahap kesukaran kuiz tidak menepati tetapan adaptive.'
        );
    }

    return $quiz;
}



/**
 * Generate AI Flashcards
 */
public function generateFlashcards(
    string $content,
    string $language = 'Malay'
): array {

    $apiKey = config('services.gemini.api_key');
    $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

    if (blank($apiKey)) {
        throw new RuntimeException('Gemini API Key tidak dijumpai.');
    }

    $prompt = <<<PROMPT
You are an expert educational flashcard creator.

Your task is to create exactly 10 high-quality study flashcards based ONLY on the study notes provided.

STRICT LANGUAGE REQUIREMENTS:
- The required output language is: {$language}.
- Write the title, every question, and every answer entirely in {$language}.
- Do not use Malay or English unless the required language is Malay or English.
- Do not mix different languages in the same sentence.
- Use natural, fluent grammar and correct spelling.
- Preserve important technical terms when necessary, but explain them in {$language}.
- For Arabic, use proper Arabic script and natural right-to-left language.
- For Chinese, use Simplified Chinese characters.
- For Japanese, use natural Japanese.
- For Korean, use natural Korean.
- For Indonesian, use natural Bahasa Indonesia.
- For Spanish and French, use correct native grammar.

FLASHCARD REQUIREMENTS:
1. Create exactly 10 flashcards.
2. Each card must contain one question and one answer.
3. Questions must be clear, meaningful and concise.
4. Answers must be accurate and easy to understand.
5. Focus on important concepts, definitions, facts and explanations.
6. Avoid duplicate or repetitive questions.
7. Do not invent information that is absent from the notes.
8. Make the cards useful for student revision and active recall.
9. Ensure every question and answer is written in the required language.

OUTPUT REQUIREMENTS:
- Return ONLY valid JSON.
- Do not include Markdown code blocks.
- Do not include explanations outside the JSON.
- Use exactly this JSON structure:

{
  "title": "Flashcard Title",
  "flashcards": [
    {
      "question": "Question in the required language",
      "answer": "Answer in the required language"
    }
  ]
}

STUDY NOTES:
{$content}
PROMPT;

    $response = Http::timeout(120)
        ->withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 8192,
                    'responseMimeType' => 'application/json',
                ],
            ]
        );

    $response->throw();

    $parts = data_get(
        $response->json(),
        'candidates.0.content.parts',
        []
    );

    $flashcardText = collect($parts)
        ->pluck('text')
        ->filter()
        ->implode("\n");

    if (blank($flashcardText)) {
        throw new RuntimeException(
            'Gemini tidak menghasilkan flashcards.'
        );
    }

    $flashcards = json_decode($flashcardText, true);

    if (
        !is_array($flashcards) ||
        !isset($flashcards['title']) ||
        !is_string($flashcards['title']) ||
        !isset($flashcards['flashcards']) ||
        !is_array($flashcards['flashcards']) ||
        count($flashcards['flashcards']) !== 10
    ) {
        throw new RuntimeException(
            'Format flashcards yang dijana oleh Gemini tidak sah.'
        );
    }

    foreach ($flashcards['flashcards'] as $card) {
        if (
            !isset($card['question']) ||
            !is_string($card['question']) ||
            !isset($card['answer']) ||
            !is_string($card['answer'])
        ) {
            throw new RuntimeException(
                'Struktur flashcard tidak lengkap.'
            );
        }
    }

    return $flashcards;
}




/**
 * AI Learning Assistant with Conversation History
 */
public function askQuestion(
    string $content,
    string $question,
    string $language = 'Malay',
    array $history = []
): string {

    $apiKey = config('services.gemini.api_key');
    $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

    if (blank($apiKey)) {
        throw new RuntimeException('Gemini API Key tidak dijumpai.');
    }

    if (blank($content) || blank($question)) {
        throw new RuntimeException('Nota atau soalan tidak boleh kosong.');
    }

    $systemInstruction = <<<PROMPT
You are Mindora AI, an expert multilingual educational learning assistant.

STUDY NOTES:
{$content}

STRICT LANGUAGE REQUIREMENTS:
1. Always respond entirely in {$language}.
2. Use natural and grammatically correct language.
3. Do not mix languages unnecessarily.
4. Use proper Arabic script for Arabic.
5. Use Simplified Chinese for Chinese.
6. Use natural Japanese, Korean and Indonesian.
7. Preserve technical terms when necessary and explain them in {$language}.

EDUCATIONAL INSTRUCTIONS:
- Answer primarily based on the study notes.
- Explain difficult concepts in simple language.
- Give relevant examples when useful.
- Use headings and lists when appropriate.
- Be friendly, patient and supportive.
- Remember the previous messages in this conversation.
- Understand follow-up questions using the conversation history.
- Do not repeat previous explanations unnecessarily.
- If information is unavailable in the notes, explain this clearly.
- Never invent facts or claim unsupported information comes from the notes.

You are having an ongoing conversation with the student.
Maintain the context of this conversation throughout.
PROMPT;

    $contents = [];

    foreach ($history as $message) {
        if (
            !is_array($message) ||
            !in_array($message['role'] ?? '', ['user', 'assistant'], true) ||
            blank($message['content'] ?? null)
        ) {
            continue;
        }

        $contents[] = [
            'role' => $message['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [
                ['text' => $message['content']],
            ],
        ];
    }

    // Tambahkan soalan terkini
    $contents[] = [
        'role' => 'user',
        'parts' => [
            ['text' => $question],
        ],
    ];

    $response = Http::timeout(120)
        ->withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemInstruction],
                    ],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 8192,
                ],
            ]
        );

    $response->throw();

    $answer = collect(
        data_get($response->json(), 'candidates.0.content.parts', [])
    )
        ->pluck('text')
        ->filter()
        ->implode("\n");

    if (blank($answer)) {
        throw new RuntimeException(
            'Gemini tidak menghasilkan jawapan.'
        );
    }

    return trim($answer);
}


/**
 * AI Note Translation
 */
public function translateNote(
    string $content,
    string $language = 'Malay'
): string {

    $apiKey = config('services.gemini.api_key');
    $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

    if (blank($apiKey)) {
        throw new RuntimeException('Gemini API Key tidak dijumpai.');
    }

    if (blank($content)) {
        throw new RuntimeException('Kandungan nota tidak boleh kosong.');
    }

    $prompt = <<<PROMPT
You are Mindora AI, a professional multilingual academic translator.

Your task is to translate the entire study note into {$language}.

STRICT TRANSLATION RULES:
1. Translate the complete note into {$language}.
2. Do not summarize, shorten, or omit any information.
3. Preserve the original meaning and context accurately.
4. Preserve headings, paragraphs, numbering, bullet points and lists.
5. Preserve examples, definitions, formulas, symbols and numerical values.
6. Translate technical terms accurately while retaining important English terms in parentheses when useful.
7. Do not add explanations, opinions or information that is not in the original note.
8. Do not invent missing content.
9. Use natural grammar, spelling and academic terminology in {$language}.
10. For Arabic, use proper Arabic script and natural right-to-left writing.
11. For Chinese, use Simplified Chinese.
12. For Japanese, use natural Japanese.
13. For Korean, use natural Korean.
14. For Indonesian, use natural Bahasa Indonesia.
15. Preserve the original document structure as closely as possible.

IMPORTANT:
- Translate the actual study material, not these instructions.
- Do not include an introduction or a conclusion.
- Return only the translated note.
- Do not mention that you are an AI.

ORIGINAL STUDY NOTE:

{$content}

Translate the complete note into {$language} now.
PROMPT;

    $response = Http::timeout(180)
        ->withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 8192,
                ],
            ]
        );

    $response->throw();

    $translatedContent = collect(
        data_get($response->json(), 'candidates.0.content.parts', [])
    )
        ->pluck('text')
        ->filter()
        ->implode("\n");

    if (blank($translatedContent)) {
        throw new RuntimeException(
            'Gemini tidak menghasilkan terjemahan.'
        );
    }

    return trim($translatedContent);
}


    /**
     * Jana bahan pembelajaran khusus berdasarkan topik ulang kaji.
     */
    public function generateTopicStudyGuide(
        string $content,
        string $topic,
        string $language = 'Malay'
    ): string {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        if (blank($apiKey)) {
            throw new RuntimeException('Gemini API key tidak dijumpai.');
        }

        if (blank($content) || blank($topic)) {
            throw new RuntimeException('Kandungan nota atau topik tidak boleh kosong.');
        }

        $prompt = <<<PROMPT
You are Mindora AI, an expert academic tutor.

Create a comprehensive but easy-to-understand study guide for the following topic.

TOPIC:
{$topic}

LANGUAGE:
{$language}

STRICT RULES:
1. Use the supplied study note as your primary and only source.
2. Focus specifically on the requested topic.
3. Explain the topic clearly using student-friendly language.
4. Include important definitions and concepts found in the note.
5. Include relevant examples from the note.
6. Highlight important facts students should remember.
7. Include a short revision summary.
8. Do not invent facts or examples that are not supported by the note.
9. If the topic is not sufficiently covered in the note, clearly state this.
10. Use proper grammar and academic language in {$language}.
11. Use clear headings, paragraphs and bullet points.
12. Do not generate quiz questions in this study guide.

Use this structure:

# Topic Overview
# Learning Objectives
# Detailed Explanation
# Important Concepts and Definitions
# Examples
# Key Points to Remember
# Quick Revision Summary

ORIGINAL STUDY NOTE:
{$content}

Generate the study guide now.
PROMPT;

        $response = Http::timeout(180)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 8192,
                    ],
                ]
            );

        $response->throw();

        $studyGuide = collect(
            data_get($response->json(), 'candidates.0.content.parts', [])
        )
            ->pluck('text')
            ->filter()
            ->implode("\n");

        if (blank($studyGuide)) {
            throw new RuntimeException(
                'Gemini tidak berjaya menghasilkan bahan pembelajaran.'
            );
        }

        return trim($studyGuide);
    }

}
