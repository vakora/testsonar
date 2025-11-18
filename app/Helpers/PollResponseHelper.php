<?php

namespace App\Helpers;

use App\Models\Poll;
use App\Models\PollResponse;
use App\Models\PollQuestion;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Carbon\Carbon;

class PollResponseHelper
{
    /**
     * Create a new poll response with automatic field population
     */
    public static function createResponse(
        int $pollId,
        ?int $userId = null,
        ?string $userPhone = null,
        ?int $companyId = null
    ): PollResponse {
        $response = new PollResponse();
        $response->poll_id = $pollId;
        $response->responsed_by = $userId ?? Auth::id();
        $response->user_phone = $userPhone;
        $response->company_id = $companyId;
        $response->response_date = now();
        $response->ip_address = self::getClientIpAddress();
        $response->response_type = 'public';

        $response->save();

        return $response;
    }

    /**
     * Get client IP address with proxy support
     */
    public static function getClientIpAddress(): string
    {
        $ipKeys = [
            'HTTP_CF_CONNECTING_IP',     // Cloudflare
            'HTTP_CLIENT_IP',            // Proxy
            'HTTP_X_FORWARDED_FOR',      // Load balancer/proxy
            'HTTP_X_FORWARDED',          // Proxy
            'HTTP_FORWARDED_FOR',        // Proxy
            'HTTP_FORWARDED',            // Proxy
            'REMOTE_ADDR'                // Standard
        ];

        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = explode(',', $ip)[0];
                }
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Process poll answers and calculate scores
     */
    public static function processAnswers(PollResponse $response, array $answers): PollResponse
    {
        $poll = $response->poll;
        $questions = $poll->questions()->with('options')->get();
        $processedAnswers = [];
        $totalScore = 0;
        $answeredCount = 0;

        foreach ($answers as $questionId => $answerData) {
            $question = $questions->find($questionId);
            if (!$question) {
                continue;
            }

            $score = self::calculateQuestionScore($question, $answerData);

            if ($score !== null) {
                $processedAnswers[(string)$questionId] = [
                    'score' => $score,
                    'answer' => $answerData['answer'] ?? null,
                    'option_id' => $answerData['option_id'] ?? null,
                    'custom_answer' => $answerData['custom_answer'] ?? null,
                ];

                $totalScore += $score;
                $answeredCount++;
            }
        }

        // Update response with processed data
        $response->answered = $processedAnswers;
        $response->total_score = round($totalScore, 1);
        $response->score = $answeredCount > 0 ? round($totalScore / $answeredCount, 1) : null;
        $response->completed_at = now();

        $response->save();

        // Update company average if applicable
        if ($response->company_id) {
            self::updateCompanyAverage($response->company_id);
        }

        return $response;
    }

    /**
     * Calculate score for a specific question based on answer
     */
    public static function calculateQuestionScore(PollQuestion $question, array $answerData): ?float
    {
        if (!isset($answerData['option_id']) && !isset($answerData['custom_answer'])) {
            return null;
        }

        switch ($question->question_type) {
            case 'multiple_choice':
            case 'single_choice':
                if (isset($answerData['option_id'])) {
                    $option = $question->options()->find($answerData['option_id']);
                    return $option ? (float)$option->score : 0;
                }
                break;

            case 'rating':
                if (isset($answerData['score'])) {
                    return (float)$answerData['score'];
                }
                break;

            case 'text':
                // For text questions, you might want to implement custom scoring logic
                // For now, return a default score or null
                return isset($answerData['custom_answer']) ? 1.0 : null;

            case 'yes_no':
                if (isset($answerData['answer'])) {
                    // Assuming 'yes' = 1, 'no' = 0
                    return $answerData['answer'] === 'yes' ? 1.0 : 0.0;
                }
                break;
        }

        return null;
    }

    /**
     * Update company's average poll score
     */
    public static function updateCompanyAverage(int $companyId): void
    {
        $company = Company::find($companyId);
        if (!$company) {
            return;
        }

        $averageScore = PollResponse::where('company_id', $companyId)
            ->whereNotNull('completed_at')
            ->whereNotNull('score')
            ->avg('score');

        $company->poll_score_average = $averageScore ? round($averageScore, 1) : null;
        $company->save();
    }

    /**
     * Get poll responses with filtering based on user permissions
     */
    public static function getFilteredResponses(
        ?int $pollId = null,
        ?int $userId = null,
        ?int $companyId = null,
        ?string $status = null
    ): Collection {
        $user = Auth::user();
        $query = PollResponse::with(['poll', 'user', 'company']);

        // Apply basic filters
        if ($pollId) {
            $query->where('poll_id', $pollId);
        }

        if ($userId) {
            $query->where('responsed_by', $userId);
        }

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        if ($status === 'completed') {
            $query->whereNotNull('completed_at');
        } elseif ($status === 'incomplete') {
            $query->whereNull('completed_at');
        }

        // Apply permission-based filtering
        if (!$user->isSuperAdmin()) {
            if ($user->isAdmin()) {
                $query->whereHas('poll', function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhereHas('conference', function ($q) use ($user) {
                            $q->where('state_id', $user->state_id);
                        });
                });
            } else {
                // Regular users can only see their own responses
                $query->where('responsed_by', $user->id);
            }
        }

        return $query->get();
    }

    /**
     * Generate poll response statistics
     */
    public static function getResponseStatistics(int $pollId): array
    {
        $poll = Poll::with('questions')->find($pollId);
        if (!$poll) {
            return [];
        }

        $responses = PollResponse::where('poll_id', $pollId)
            ->whereNotNull('completed_at')
            ->get();

        $totalResponses = $responses->count();
        $averageScore = $responses->whereNotNull('score')->avg('score');
        $completionRate = $totalResponses > 0 ?
            ($responses->whereNotNull('completed_at')->count() / $totalResponses) * 100 : 0;

        // Question-wise statistics
        $questionStats = [];
        foreach ($poll->questions as $question) {
            $questionResponses = $responses->map(function ($response) use ($question) {
                return $response->getAnswer($question->id);
            })->filter();

            $questionStats[$question->id] = [
                'question' => $question->question_text,
                'response_count' => $questionResponses->count(),
                'average_score' => $questionResponses->avg('score'),
                'scores' => $questionResponses->pluck('score')->toArray(),
            ];
        }

        return [
            'total_responses' => $totalResponses,
            'average_score' => round($averageScore ?? 0, 1),
            'completion_rate' => round($completionRate, 1),
            'question_statistics' => $questionStats,
            'score_distribution' => self::getScoreDistribution($responses),
        ];
    }

    /**
     * Get score distribution for visualization
     */
    public static function getScoreDistribution(Collection $responses): array
    {
        $scores = $responses->whereNotNull('score')->pluck('score');

        $ranges = [
            '0-1' => [0, 1],
            '1-2' => [1, 2],
            '2-3' => [2, 3],
            '3-4' => [3, 4],
            '4-5' => [4, 5],
        ];

        $distribution = [];
        foreach ($ranges as $label => $range) {
            $count = $scores->filter(function ($score) use ($range) {
                return $score >= $range[0] && $score <= $range[1];
            })->count();

            $distribution[$label] = $count;
        }

        return $distribution;
    }

    /**
     * Export poll responses to array for CSV/Excel export
     */
    public static function exportResponses(int $pollId): array
    {
        $poll = Poll::with('questions.options')->find($pollId);
        if (!$poll) {
            return [];
        }

        $responses = self::getFilteredResponses($pollId);
        $export = [];

        // Header row
        $headers = [
            'Response ID',
            'Respondent',
            'Company',
            'Phone',
            'IP Address',
            'Total Score',
            'Average Score',
            'Completed At',
            'Created At',
        ];

        // Add question headers
        foreach ($poll->questions as $question) {
            $headers[] = $question->question_text;
        }

        $export[] = $headers;

        // Data rows
        foreach ($responses as $response) {
            $row = [
                $response->id,
                $response->user->name ?? 'Anonymous',
                $response->company->name ?? 'N/A',
                $response->user_phone ?? 'N/A',
                $response->ip_address,
                $response->total_score,
                $response->score,
                $response->completed_at?->format('Y-m-d H:i:s'),
                $response->created_at->format('Y-m-d H:i:s'),
            ];

            // Add question answers
            foreach ($poll->questions as $question) {
                $answer = $response->getAnswer($question->id);
                if ($answer) {
                    $answerText = $answer['custom_answer'] ??
                        $answer['answer'] ??
                        ($answer['score'] ?? 'N/A');
                } else {
                    $answerText = 'No Answer';
                }
                $row[] = $answerText;
            }

            $export[] = $row;
        }

        return $export;
    }

    /**
     * Validate poll response data before processing
     */
    public static function validateResponseData(int $pollId, array $answers): array
    {
        $errors = [];
        $poll = Poll::with('questions')->find($pollId);

        if (!$poll) {
            $errors[] = 'Poll not found';
            return $errors;
        }

        foreach ($poll->questions as $question) {
            if ($question->is_required && !isset($answers[$question->id])) {
                $errors[] = "Question '{$question->question_text}' is required";
            }

            if (isset($answers[$question->id])) {
                $answerData = $answers[$question->id];

                // Validate based on question type
                switch ($question->question_type) {
                    case 'multiple_choice':
                    case 'single_choice':
                        if (!isset($answerData['option_id'])) {
                            $errors[] = "Please select an option for '{$question->question_text}'";
                        } else {
                            $validOption = $question->options()->find($answerData['option_id']);
                            if (!$validOption) {
                                $errors[] = "Invalid option selected for '{$question->question_text}'";
                            }
                        }
                        break;

                    case 'rating':
                        if (
                            !isset($answerData['score']) ||
                            $answerData['score'] < 0 ||
                            $answerData['score'] > 5
                        ) {
                            $errors[] = "Please provide a valid rating (0-5) for '{$question->question_text}'";
                        }
                        break;

                    case 'text':
                        if (
                            !isset($answerData['custom_answer']) ||
                            empty(trim($answerData['custom_answer']))
                        ) {
                            $errors[] = "Please provide an answer for '{$question->question_text}'";
                        }
                        break;
                }
            }
        }

        return $errors;
    }

    /**
     * Get user's response progress for a poll
     */
    public static function getUserProgress(int $pollId, int $userId): array
    {
        $poll = Poll::with('questions')->find($pollId);
        $response = PollResponse::where('poll_id', $pollId)
            ->where('responsed_by', $userId)
            ->first();

        if (!$poll) {
            return ['error' => 'Poll not found'];
        }

        $totalQuestions = $poll->questions->count();
        $answeredQuestions = 0;

        if ($response && $response->answered) {
            $answeredQuestions = collect($response->answered)
                ->filter(fn($answer) => isset($answer['score']) && $answer['score'] !== null)
                ->count();
        }

        return [
            'total_questions' => $totalQuestions,
            'answered_questions' => $answeredQuestions,
            'progress_percentage' => $totalQuestions > 0 ?
                round(($answeredQuestions / $totalQuestions) * 100, 1) : 0,
            'is_completed' => $response && $response->completed_at !== null,
            'current_score' => $response->score ?? null,
            'response_id' => $response->id ?? null,
        ];
    }

    /**
     * Delete poll response and update related data
     */
    public static function deleteResponse(int $responseId): bool
    {
        $response = PollResponse::find($responseId);
        if (!$response) {
            return false;
        }

        $companyId = $response->company_id;
        $deleted = $response->delete();

        // Update company average if applicable
        if ($deleted && $companyId) {
            self::updateCompanyAverage($companyId);
        }

        return $deleted;
    }

    /**
     * Bulk delete responses with permission check
     */
    public static function bulkDeleteResponses(array $responseIds): array
    {
        $user = Auth::user();
        $deleted = [];
        $errors = [];

        foreach ($responseIds as $responseId) {
            $response = PollResponse::find($responseId);

            if (!$response) {
                $errors[] = "Response {$responseId} not found";
                continue;
            }

            // Permission check
            if (!$user->isSuperAdmin()) {
                if ($user->isAdmin()) {
                    $hasPermission = $response->poll->created_by === $user->id ||
                        $response->poll->conference->state_id === $user->state_id;
                } else {
                    $hasPermission = $response->responsed_by === $user->id;
                }

                if (!$hasPermission) {
                    $errors[] = "No permission to delete response {$responseId}";
                    continue;
                }
            }

            if (self::deleteResponse($responseId)) {
                $deleted[] = $responseId;
            } else {
                $errors[] = "Failed to delete response {$responseId}";
            }
        }

        return [
            'deleted' => $deleted,
            'errors' => $errors,
            'deleted_count' => count($deleted),
            'error_count' => count($errors),
        ];
    }
}
