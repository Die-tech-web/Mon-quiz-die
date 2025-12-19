<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Services\QuizGeneratorServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class QuizController extends Controller
{
    private QuizGeneratorServiceInterface $quizGeneratorService;

    public function __construct(QuizGeneratorServiceInterface $quizGeneratorService)
    {
        $this->quizGeneratorService = $quizGeneratorService;
    }

    /**
     * Génère un quiz aléatoire.
     */
    public function generate(Request $request): JsonResponse
    {
        $request->validate([
            'n' => 'required|integer|min:1|max:50', // Limiter à 50 pour éviter les abus
            'filters' => 'nullable|array',
            'filters.*' => 'numeric|min:0|max:1', // Pourcentages entre 0 et 1
        ]);

        $n = $request->input('n');
        $filters = $request->input('filters', []);

        try {
            $quiz = $this->quizGeneratorService->generateQuiz($n, $filters);

            return response()->json([
                'success' => true,
                'data' => [
                    'quiz_id' => $quiz->id,
                    'questions' => $quiz->questions->map(function ($question) {
                        return [
                            'id' => $question->id,
                            'content' => $question->content,
                            'type' => $question->type,
                            'difficulty' => $question->difficulty,
                            'tags' => $question->tags->pluck('name'),
                        ];
                    }),
                    'score' => $quiz->score,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur génération quiz: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du quiz.',
            ], 500);
        }
    }

    /**
     * Récupérer les détails d'un quiz.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $quiz = Quiz::with('questions.tags')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'quiz_id' => $quiz->id,
                    'questions' => $quiz->questions->map(function ($question) {
                        return [
                            'id' => $question->id,
                            'content' => $question->content,
                            'type' => $question->type,
                            'difficulty' => $question->difficulty,
                            'tags' => $question->tags->pluck('name'),
                        ];
                    }),
                    'score' => $quiz->score,
                    'created_at' => $quiz->created_at,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz non trouvé.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Erreur récupération quiz: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du quiz.',
            ], 500);
        }
    }
}
