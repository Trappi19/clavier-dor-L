<?php

return [
    /*
     | Menu de debug (bouton en bas à droite pendant une partie).
     | Actif par défaut uniquement quand APP_ENV=local.
     | Forcer avec GAME_DEBUG_MENU=true / false dans le .env.
     */
    'debug_menu' => (bool) env('GAME_DEBUG_MENU', env('APP_ENV') === 'local'),
];
