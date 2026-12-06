package fr.cesi.clavierdor

import androidx.compose.runtime.Composable

/** Simulateur iOS : le Mac hôte est joignable en localhost. */
actual fun defaultServerUrl(): String = "http://localhost:8000"

@Composable
actual fun PlatformBackHandler(enabled: Boolean, onBack: () -> Unit) = Unit
