<?php

namespace App\Services;

use App\Models\Quiz;
use App\Repositories\QuestionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class QuizGeneratorService implements QuizGeneratorServiceInterface
{
    private QuestionRepositoryInterface $questionRepository;

    public function __construct(QuestionRepositoryInterface $questionRepository)
    {
        $this->questionRepository = $questionRepository;
    }

    /**
     * Génère un quiz avec N questions aléatoires, respectant les filtres de répartition par tag.
     */
    public function generateQuiz(int $n, array $filters = []): Quiz
    {
        // Sélectionner les questions
        $questions = $this->questionRepository->selectRandom($n, $filters);

        // Créer le quiz
        $quiz = Quiz::create(['score' => 0]);

        // Attacher les questions au quiz
        $quiz->questions()->attach($questions->pluck('id'));

        return $quiz->load('questions.tags');
    }
}