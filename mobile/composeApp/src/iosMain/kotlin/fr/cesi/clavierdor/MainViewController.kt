package fr.cesi.clavierdor

import androidx.compose.ui.window.ComposeUIViewController

/** Point d'entrée iOS (appelé depuis Swift dans iosApp). */
fun MainViewController() = ComposeUIViewController { App() }
