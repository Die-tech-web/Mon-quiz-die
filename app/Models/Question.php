<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Question extends Model
{
    protected $fillable = ['content', 'type', 'difficulty'];

    /**
     * Relation many-to-many avec les tags.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Relation many-to-many avec les quizzes.
     */
    public function quizzes(): BelongsToMany
    {
        // Préciser le nom de la table pivot pour éviter les erreurs si la
        // migration utilise un nom différent de la convention Eloquent.
        return $this->belongsToMany(Quiz::class, 'question_quiz');
    }
}
