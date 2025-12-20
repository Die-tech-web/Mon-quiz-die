<?php

namespace App\Repositories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Collection;

class QuestionRepository implements QuestionRepositoryInterface
{
    /**
     * Récupère toutes les questions.
     */
    public function getAll(): Collection
    {
        return Question::with('tags')->get();
    }

    /**
     * Récupère les questions par tags.
     */
    public function getByTags(array $tagNames): Collection
    {
        return Question::whereHas('tags', function ($query) use ($tagNames) {
            $query->whereIn('name', $tagNames);
        })->with('tags')->get();
    }

    /**
     * Sélectionne aléatoirement N questions, respectant une répartition par tag si fournie.
     */
    public function selectRandom(int $n, array $filters = []): Collection
    {
        if (empty($filters)) {
            // Sélection aléatoire simple
            return Question::inRandomOrder()->limit($n)->with('tags')->get();
        }

        // Utiliser une Eloquent Collection pour respecter le type de retour
        $selectedQuestions = new Collection();
        $totalWeight = array_sum($filters);

        foreach ($filters as $tag => $weight) {
            $count = (int) round(($weight / $totalWeight) * $n);
            if ($count > 0) {
                $questions = Question::whereHas('tags', function ($query) use ($tag) {
                    $query->where('name', $tag);
                })->inRandomOrder()->limit($count)->with('tags')->get();
                $selectedQuestions = $selectedQuestions->merge($questions);
            }
        }

        // Compléter si nécessaire (au cas où la répartition ne donne pas exactement N)
        $remaining = $n - $selectedQuestions->count();
        if ($remaining > 0) {
            $existingIds = $selectedQuestions->pluck('id');
            $additionalQuestions = Question::whereNotIn('id', $existingIds)
                ->inRandomOrder()
                ->limit($remaining)
                ->with('tags')
                ->get();
            $selectedQuestions = $selectedQuestions->merge($additionalQuestions);
        }

        return $selectedQuestions;
    }
}