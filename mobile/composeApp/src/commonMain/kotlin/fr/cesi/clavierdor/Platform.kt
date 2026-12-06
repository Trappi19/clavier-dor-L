package fr.cesi.clavierdor

import androidx.compose.runtime.Composable

/** Adresse par défaut du serveur Laravel selon la plateforme. */
expect fun defaultServerUrl(): String

/** Bouton retour système (Android). Sans effet ailleurs. */
@Composable
expect fun PlatformBackHandler(enabled: Boolean = true, onBack: () -> Unit)
