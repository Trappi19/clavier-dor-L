# Clavier d'Or — Plan du projet (INFETPP7)

Portage du quiz Unity `Quiz-Game_V2` en **site web MVC (Laravel)** + **API** pour une **app mobile cross-platform**.

## Stack

| Partie | Techno |
|---|---|
| Web MVC | Laravel 13 + Blade + Tailwind (responsive, mobile-first) |
| API mobile | Laravel `routes/api.php` + Sanctum (tokens) |
| Mobile | Kotlin Multiplatform + Compose Multiplatform (Android, iOS, desktop), Ktor — dossier `mobile/` |
| BDD | MariaDB locale `clavier_dor` (PC portable) |
| PDF | `barryvdh/laravel-dompdf` |

La logique du jeu est écrite **une seule fois** dans `app/Services/` et appelée par les controllers web **et** API.

## Modèle de données

- `users` — comptes (inscription / connexion)
- `themes` — 5 thèmes ordonnés (`position` 1..5)
- `roles` — rôles du jeu (effet, quotas par thème / par partie, `is_available`)
- `questions` — table unique : `type` = `normal` | `difficile` (DevOps) | `secours` (Multi Langage)
- `games` — une partie : joueur, rôle, statut, thème courant, ordre des questions, question affichée, compteurs de rôle, scores par thème, total
- `game_answers` — chaque réponse / skip (historique détaillé + source du rôle Cache)

## Règles reprises du jeu Unity

- 5 thèmes × 20 questions tirées au hasard parmi 40
- Bonne réponse : +1 — **Boss** (3 dernières questions du thème) : +2
- Rôles :
  - Débugueur : skip +1 (1/thème)
  - Hacker : retire 2 mauvaises réponses (2/thème)
  - Compilateur : indice (5/thème, 1 par question)
  - Cache : rejoue une question déjà répondue, +1 si juste (1/thème)
  - DevOps : question difficile, +3 / −1 (1/thème)
  - Multi Langage : question dans une autre langue (1/thème)
  - Fullstack : skip +2 (1/partie)
- **Sauvegarde automatique** après chaque réponse + bouton « Sauvegarder et quitter » (remplace les 3 slots Unity)
- Historique des parties, podium, export PDF

## Étapes

1. [x] Analyse du projet Unity + dump BDD
2. [x] Script de correction de la BDD Unity (`database/sql/fix_quizgame.sql`)
3. [x] Migrations, models, seeders (données corrigées)
4. [x] Authentification web (inscription / connexion / déconnexion)
5. [x] Layout responsive (Tailwind) — DA carrée : traits noirs 1px, aplats de couleur par thème, police Unbounded + Inter
6. [x] `GameService` + effets de rôles (pattern Strategy)
7. [x] Écrans de jeu : nouvelle partie, choix du rôle, quiz, fin de thème, fin de partie
8. [x] Parties en cours / reprise, historique, podium
9. [x] Export PDF des scores
10. [x] API Sanctum (auth + jeu), doc dans `docs/API.md` — **point d'étape mi-parcours**
11. [x] App mobile (connexion, nouvelle partie, jeu, rôles, fin de thème, résultats, parties, podium, menu debug)
12. [ ] Tests, jeu de données, retour d'expérience, soutenance (J8)

## Lancer le projet

| Commande | Usage |
|---|---|
| `composer run dev` | Développement sur le PC (Vite, rechargement auto) |
| `composer run dev:phone` | + téléphone sur le même réseau (affiche l'IP à saisir) |
| `composer run dev:public` | **Soutenance** : site + API publics en https via Tailscale Funnel, debug coupé (`APP_DEBUG=false`, menu debug masqué) |

## Outils de test

- **Menu debug** (bouton en bas à droite pendant une partie) : bonne réponse, passer la question, finir le thème / la partie. Actif seulement si `APP_ENV=local` hors mode public (ou `GAME_DEBUG_MENU=true`), routes en 404 sinon.

## Plus tard (reporté)

- [ ] **Rôle Espion** : voir la réponse d'une question aléatoire pendant 5 s en début de thème (non codé dans Unity, `is_available = false` en attendant)
- [ ] **Rôle Frontend** : couleurs d'interface aléatoires, pas de bonus (non codé dans Unity, `is_available = false` en attendant)
- [ ] **Attribution du Clavier d'or** : condition à définir (proposition : score total ≥ 90), badge sur profil / historique / PDF

## Tests

`php artisan test` (31 tests) : auth web et API, déroulement complet d'une partie, barème (boss, DevOps, Cache), quotas de chaque rôle, menu debug, PDF, podium, accès aux parties d'un autre joueur.

## Corrections du jeu de données (vs Unity)

- Questions 126 → 129 (Sport) : choix décalés d'une ligne, question « Tour de France » sans la bonne réponse → corrigées
- `quiz_questions.correct_choice` désynchronisé de `quiz_choices` (45 lignes) → la nouvelle table `questions` n'a qu'une seule source de vérité
- Coquilles des questions difficiles corrigées
