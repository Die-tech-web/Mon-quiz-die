<?php

namespace App\Repositories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Collection;

interface QuestionRepositoryInterface
{
    /**
     * Récupère toutes les questions.
     */
    public function getAll(): Collection;

    /**
     * Récupère les questions par tags.
     */
    public function getByTags(array $tagNames): Collection;

    /**
     * Sélectionne aléatoirement N questions, respectant une répartition par tag si fournie.
     */
    public function selectRandom(int $n, array $filters = []): Collection;
}