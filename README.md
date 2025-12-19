# Quiz Generator API

## Contexte général

Cette application est une API backend développée en Laravel pour la génération automatique de quizzes d'entraînement. Elle permet de créer des quizzes aléatoires à partir d'une banque de questions, avec possibilité de filtrer par répartition de tags (ex. : 30% biologie, 70% math).

L'application respecte les principes SOLID, POO et clean code :
- **SOLID** : Interfaces pour les repositories/services, injection de dépendances.
- **POO** : Héritage, polymorphisme, encapsulation.
- **Clean code** : Méthodes courtes, noms explicites, commentaires.

## Fonctionnalités

- **Modèle de données** :
  - `Question` : contenu, type (multiple_choice, true_false), difficulté (easy, medium, hard), tags.
  - `Quiz` : liste de questions, score total.
  - `Tag` : étiquettes pour catégoriser les questions (biologie, math, histoire, physique).

- **Génération de quiz** :
  - Sélection aléatoire de N questions.
  - Respect de la répartition par tag si des filtres sont fournis (ex. : {"biologie": 0.5, "math": 0.5}).
  - Note : Les filtres sont expérimentaux et peuvent nécessiter des ajustements pour des répartitions complexes.

- **API REST** :
  - Endpoint POST `/api/quizzes/generate` pour créer un quiz.
  - Endpoint GET `/api/quizzes/{id}` pour récupérer les détails d'un quiz.

## Installation et configuration

### Prérequis
- PHP 8.1+
- Composer
- SQLite (configuré par défaut)

### Étapes d'installation
1. Cloner le projet ou utiliser le dossier existant.
2. Installer les dépendances :
   ```bash
   composer install
   ```
3. Configurer l'environnement :
   - Copier `.env.example` vers `.env` (déjà fait).
   - Générer la clé d'application :
     ```bash
     php artisan key:generate
     ```
4. Migrer la base de données :
   ```bash
   php artisan migrate
   ```
5. Seeder les données de test :
   ```bash
   php artisan db:seed
   ```
   (Crée 4 tags et 20 questions avec associations aléatoires.)

## Lancement du serveur

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

L'API sera accessible sur `http://127.0.0.1:8000`.

## Test des endpoints

Utilisez curl ou Postman pour tester l'API.

### 1. Générer un quiz de 5 questions (aléatoire)
```bash
curl -X POST http://127.0.0.1:8000/api/quizzes/generate \
  -H "Content-Type: application/json" \
  -d '{"n": 5}'
```

**Réponse attendue** :
```json
{
  "success": true,
  "data": {
    "quiz_id": 1,
    "questions": [
      {
        "id": 3,
        "content": "En quelle année a eu lieu la Révolution française ?",
        "type": "multiple_choice",
        "difficulty": "medium",
        "tags": ["histoire"]
      },
      // ... autres questions
    ],
    "score": 0
  }
}
```

### 2. Générer un quiz de 10 questions avec répartition (50% biologie, 50% math)
```bash
curl -X POST http://127.0.0.1:8000/api/quizzes/generate \
  -H "Content-Type: application/json" \
  -d '{"n": 10, "filters": {"biologie": 0.5, "math": 0.5}}'
```

### 3. Générer un quiz de 3 questions (minimum)
```bash
curl -X POST http://127.0.0.1:8000/api/quizzes/generate \
  -H "Content-Type: application/json" \
  -d '{"n": 3}'
```

### 4. Erreur : Nombre de questions invalide (trop élevé)
```bash
curl -X POST http://127.0.0.1:8000/api/quizzes/generate \
  -H "Content-Type: application/json" \
  -d '{"n": 60}'
```

**Réponse d'erreur** :
```json
{
  "message": "The n field must not be greater than 50.",
  "errors": {
    "n": ["The n field must not be greater than 50."]
  }
}
```

### 5. Récupérer les détails d'un quiz
```bash
curl -X GET http://127.0.0.1:8000/api/quizzes/1
```

**Réponse attendue** :
```json
{
  "success": true,
  "data": {
    "quiz_id": 1,
    "questions": [
      {
        "id": 3,
        "content": "En quelle année a eu lieu la Révolution française ?",
        "type": "multiple_choice",
        "difficulty": "medium",
        "tags": ["histoire"]
      }
    ],
    "score": 0,
    "created_at": "2025-12-19T19:39:55.000000Z"
  }
}
```

### 6. Erreur : Quiz non trouvé
```bash
curl -X GET http://127.0.0.1:8000/api/quizzes/999
```

**Réponse d'erreur** :
```json
{
  "success": false,
  "message": "Quiz non trouvé."
}
```

### 7. Erreur : Filtres invalides
```bash
curl -X POST http://127.0.0.1:8000/api/quizzes/generate \
  -H "Content-Type: application/json" \
  -d '{"n": 5, "filters": {"inconnu": 0.5}}'
```

## Architecture

- **Repository Pattern** : `QuestionRepository` pour l'accès aux données.
- **Service Layer** : `QuizGeneratorService` pour la logique métier.
- **Injection de dépendances** : Via `AppServiceProvider`.
- **Validation** : Dans le contrôleur avec Laravel's Request validation.
- **Gestion d'erreurs** : Try-catch avec réponses JSON appropriées.

## Structure des fichiers

- `app/Models/` : Modèles Eloquent (Question, Quiz, Tag).
- `app/Repositories/` : Interfaces et implémentations des repositories.
- `app/Services/` : Interfaces et implémentations des services.
- `app/Http/Controllers/Api/` : Contrôleurs API.
- `database/migrations/` : Migrations des tables.
- `database/seeders/` : Seeders pour données de test.
- `routes/api.php` : Routes API.

## Améliorations possibles

- Ajouter des types de questions supplémentaires (QCM avec options).
- Implémenter la validation des réponses et calcul du score.
- Ajouter une authentification pour les utilisateurs.
- Pagination et filtres avancés pour la liste des questions.
- Tests unitaires et fonctionnels.

## Livrable

Ce projet constitue le livrable demandé : un fichier de code bien commenté pour une API de génération de quiz aléatoire avec répartition par tags.
