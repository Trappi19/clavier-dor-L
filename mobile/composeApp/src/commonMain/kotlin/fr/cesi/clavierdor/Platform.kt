package fr.cesi.clavierdor

import androidx.compose.runtime.Composable

/** Bouton retour système (Android). Sans effet ailleurs. */
@Composable
expect fun PlatformBackHandler(enabled: Boolean = true, onBack: () -> Unit)
