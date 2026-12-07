# Clavier d'Or · app mobile

App **Kotlin Multiplatform + Compose Multiplatform** (Android, iOS, et une version PC pour tester vite).
Elle consomme l'API Laravel du dossier parent (doc : `../docs/API.md`).

## Lancer

1. Démarrer Laravel (dossier parent) : `php artisan serve` (ou `composer run dev`)
2. Ouvrir **ce dossier `mobile/`** dans Android Studio (File → Open)
3. Lancer `composeApp` (▶) sur un émulateur / téléphone, ou la version PC : `./gradlew :composeApp:run`

**Serveur** : par défaut l'app pointe vers l'adresse publique Tailscale Funnel
(`ServerConfig.PUBLIC_URL`), joignable de partout tant que le PC lance `composer run dev:public`.
Sur l'écran de connexion, « Serveur → Changer » propose aussi :

| Raccourci | Adresse | Côté PC |
|---|---|---|
| Public (partout) | `https://gmymmufle.tail156261.ts.net` | `composer run dev:public` |
| Émulateur | `http://10.0.2.2:8000` | `composer run dev` |
| USB / PC | `http://localhost:8000` | `composer run dev` (+ `adb reverse tcp:8000 tcp:8000` en USB) |

L'adresse publique est fixe (nom de la machine + nom de la tailnet). Si la machine est renommée
dans Tailscale, changer `ServerConfig.PUBLIC_URL`.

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
