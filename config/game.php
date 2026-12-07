<?php

return [
    /*
     | Site exposé publiquement (composer run dev:public, Tailscale Funnel).
     */
    'public_mode' => (bool) env('PUBLIC_MODE', false),

    /*
     | Menu de debug (bouton en bas à droite pendant une partie).
     | Actif par défaut uniquement en local ET hors mode public
     | (sinon n'importe quel visiteur pourrait gonfler le podium).
     | Forcer avec GAME_DEBUG_MENU=true / false dans le .env.
     */
    'debug_menu' => (bool) env('GAME_DEBUG_MENU', env('APP_ENV') === 'local' && ! env('PUBLIC_MODE', false)),
];
