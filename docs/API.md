# API Clavier d'Or (app mobile)

Base : `http://<ip-du-pc>:8000/api` · JSON uniquement · en-tête `Accept: application/json`

Authentification par token **Sanctum** : `Authorization: Bearer <token>` sur toutes les routes marquées 🔒.

## Auth

| Méthode | Route | Corps | Réponse |
|---|---|---|---|
| POST | `/register` | `name, email, password, password_confirmation, device_name?` | `201 {token, user}` |
| POST | `/login` | `email, password, device_name?` | `200 {token, user}` · `422` si identifiants faux |
| POST | `/logout` 🔒 | — | `200` (révoque le token courant) |
| GET | `/me` 🔒 | — | `{data: user}` |

## Référentiel

| Méthode | Route | Réponse |
|---|---|---|
| GET | `/roles` | `{data: [{id, name, effect, description, uses_per_theme, uses_per_game, is_available}]}` |
| GET | `/themes` | `{data: [{id, position, name, color}]}` |
| GET | `/config` | `{debug_menu}` : le menu debug est-il actif sur ce serveur |
| GET | `/podium` 🔒 | `{data: [{rank, game_id, player_name, user_name, role, total_score, finished_at}]}` (top 20) |

## Parties 🔒

| Méthode | Route | Corps | Réponse |
|---|---|---|---|
| GET | `/games?status=in_progress\|finished` | — | `{data: [Game]}` |
| POST | `/games` | `player_name, role_id` | `201 {data: Game}` |
| GET | `/games/{id}` | — | `{data: Game}` |
| POST | `/games/{id}/answer` | `question_id, choice (1-4)` | `{result, game}` · `409` si la question a déjà changé |
| POST | `/games/{id}/action` | — | `{message, game}` (action du rôle) |
| POST | `/games/{id}/next-theme` | — | `{data: Game}` (termine la partie après le thème 5) |
| GET | `/games/{id}/results` | — | `{game, themes: [{position, name, color, points, correct}]}` |
| DELETE | `/games/{id}` | — | `204` |
| POST | `/games/{id}/debug` | `action` : `correct`, `skip`, `theme-correct`, `theme-skip`, `game-correct`, `game-skip` | `{data: Game}` · **404 hors local** |

Erreurs : `401` non connecté · `403` partie d'un autre joueur · `422` action impossible (`{message}`) ou validation (`{message, errors}`).

### Objet `Game`

```json
{
  "id": 12,
  "player_name": "Sevan",
  "status": "in_progress",
  "role": { "id": 2, "name": "Hacker", "effect": "hacker", "...": "..." },
  "current_theme": { "id": 1, "position": 1, "name": "Culture générale", "color": "#3B72F0" },
  "theme_completed": false,
  "question_number": 18,
  "questions_per_theme": 20,
  "is_boss": true,
  "theme_scores": [17, 0, 0, 0, 0],
  "total_score": 17,
  "question": {
    "id": 24,
    "type": "normal",
    "text": "Quelle planète du système solaire est la plus grande ?",
    "choices": [
      { "index": 1, "text": "Mars", "hidden": false },
      { "index": 2, "text": "Saturne", "hidden": true },
      { "index": 3, "text": "Jupiter", "hidden": false },
      { "index": 4, "text": "Uranus", "hidden": true }
    ],
    "hint": null
  },
  "role_action": { "label": "Hack", "remaining": 1, "can_use": false },
  "finished_at": null
}
```

- `question` vaut `null` quand le thème est terminé (`theme_completed: true`) → appeler `next-theme`.
- La bonne réponse n'est **jamais** envoyée avant la réponse du joueur.
- `type` : `normal`, `difficile` (DevOps +3 / −1), `secours` (Multi Langage), `cache` (+1).

### Réponse de `/answer`

```json
{
  "result": { "correct": true, "correct_choice": 3, "chosen_choice": 3, "points": 2, "question_id": 24 },
  "game": { "...": "état mis à jour" }
}
```

## Boucle de jeu côté mobile

1. `POST /login` → stocker le token
2. `GET /roles` → écran de choix · `POST /games`
3. Afficher `game.question` · `POST /answer` → afficher `result` (vert / rouge) puis `game`
4. Si `game.theme_completed` → écran de fin de thème → `POST /next-theme`
5. Si `game.status == "finished"` → `GET /results`

Reprise d'une partie : `GET /games?status=in_progress` puis `GET /games/{id}` (sauvegarde automatique côté serveur).
