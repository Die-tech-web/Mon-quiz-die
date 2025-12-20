<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Quiz extends Model
{
    protected $fillable = ['score'];

    /**
     * Relation many-to-many avec les questions.
     */
    public function questions(): BelongsToMany
    {
        // Forcer le nom de la table pivot afin qu'il corresponde à la
        // migration (question_quiz) et éviter les insertions dans une table
        // inexistante.
        return $this->belongsToMany(Question::class, 'question_quiz');
    }
}
