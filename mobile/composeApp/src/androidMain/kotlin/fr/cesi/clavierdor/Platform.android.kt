package fr.cesi.clavierdor

import androidx.activity.compose.BackHandler
import androidx.compose.runtime.Composable

/** 10.0.2.2 = le PC hôte vu depuis l'émulateur Android. */
actual fun defaultServerUrl(): String = "http://10.0.2.2:8000"

@Composable
actual fun PlatformBackHandler(enabled: Boolean, onBack: () -> Unit) = BackHandler(enabled, onBack)
