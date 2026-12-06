# Clavier d'Or · app mobile

App **Kotlin Multiplatform + Compose Multiplatform** (Android, iOS, et une version PC pour tester vite).
Elle consomme l'API Laravel du dossier parent (doc : `../docs/API.md`).

## Lancer

1. Démarrer Laravel (dossier parent) : `php artisan serve` (ou `composer run dev`)
2. Ouvrir **ce dossier `mobile/`** dans Android Studio (File → Open)
3. Lancer une des configurations :

| Cible | Commande | Adresse du serveur par défaut |
|---|---|---|
| Android (émulateur) | Run ▶ `composeApp` | `http://10.0.2.2:8000` |
| PC (fenêtre format téléphone) | `./gradlew :composeApp:run` | `http://localhost:8000` |
| iOS | sur Mac uniquement (Xcode) | `http://localhost:8000` |

**Vrai téléphone** : lancer Laravel avec `php artisan serve --host=0.0.0.0`, puis saisir l'IP du PC
(ou son IP Tailscale) dans « Adresse du serveur » sur l'écran de connexion.

Compte de test : `test@example.com` / `password`

## Structure

```
composeApp/src/
├── commonMain/          code partagé (95 %)
│   ├── data/            Models (JSON), ApiClient (Ktor), Session (token, serveur)
│   ├── ui/theme/        Palette + polices de la DA (Unbounded, Inter)
│   ├── ui/components/   Boutons carrés, champs, traits 1px, barre du haut…
│   ├── ui/screens/      Connexion, Accueil, Nouvelle partie, Jeu, Résultats, Parties, Podium
│   └── App.kt           Navigation (pile d'écrans)
├── androidMain/         MainActivity, manifeste (HTTP autorisé pour le serveur local)
├── iosMain/             MainViewController (point d'entrée iOS)
└── desktopMain/         main.kt (fenêtre PC)
```

Toute la logique du jeu reste côté serveur (`GameService`) : l'app affiche l'état renvoyé par l'API,
ce qui garantit les mêmes règles sur le site et sur mobile.

## Menu debug

Le bouton jaune **DEBUG** (barre du thème) n'apparaît que si le serveur l'autorise
(`APP_ENV=local`, voir `GET /api/config`). Mêmes actions que sur le site.
