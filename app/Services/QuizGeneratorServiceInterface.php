<?php

namespace App\Services;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Collection;

interface QuizGeneratorServiceInterface
{
    /**
     * Génère un quiz avec N questions aléatoires, respectant les filtres de répartition par tag.
     */
    public function generateQuiz(int $n, array $filters = []): Quiz;
}