package fr.cesi.clavierdor

import androidx.compose.runtime.Composable

actual fun defaultServerUrl(): String = "http://localhost:8000"

@Composable
actual fun PlatformBackHandler(enabled: Boolean, onBack: () -> Unit) = Unit
