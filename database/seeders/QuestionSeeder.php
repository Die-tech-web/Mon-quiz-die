<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Tag;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des questions avec tags
        $biologieTag = Tag::where('name', 'biologie')->first();
        $mathTag = Tag::where('name', 'math')->first();
        $histoireTag = Tag::where('name', 'histoire')->first();
        $physiqueTag = Tag::where('name', 'physique')->first();

        $question1 = Question::create([
            'content' => 'Quelle est la formule chimique de l\'eau ?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy'
        ]);
        $question1->tags()->attach([$biologieTag->id, $physiqueTag->id]);

        $question2 = Question::create([
            'content' => 'Quel est le résultat de 2 + 2 ?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy'
        ]);
        $question2->tags()->attach($mathTag->id);

        $question3 = Question::create([
            'content' => 'En quelle année a eu lieu la Révolution française ?',
            'type' => 'multiple_choice',
            'difficulty' => 'medium'
        ]);
        $question3->tags()->attach($histoireTag->id);

        $question4 = Question::create([
            'content' => 'Quelle est la vitesse de la lumière ?',
            'type' => 'multiple_choice',
            'difficulty' => 'hard'
        ]);
        $question4->tags()->attach($physiqueTag->id);

        $question5 = Question::create([
            'content' => 'Quel est le plus grand océan ?',
            'type' => 'multiple_choice',
            'difficulty' => 'easy'
        ]);
        $question5->tags()->attach([$biologieTag->id, $histoireTag->id]);

        // Ajouter plus de questions pour tester la génération
        for ($i = 6; $i <= 20; $i++) {
            $question = Question::create([
                'content' => "Question de test numéro $i",
                'type' => 'multiple_choice',
                'difficulty' => ['easy', 'medium', 'hard'][array_rand(['easy', 'medium', 'hard'])]
            ]);
            $tags = [$biologieTag->id, $mathTag->id, $histoireTag->id, $physiqueTag->id];
            $selectedKeys = array_rand($tags, rand(1, 2));
            if (!is_array($selectedKeys)) {
                $selectedKeys = [$selectedKeys];
            }
            $selectedTagIds = array_map(fn($key) => $tags[$key], $selectedKeys);
            $question->tags()->attach($selectedTagIds);
        }
    }
}
