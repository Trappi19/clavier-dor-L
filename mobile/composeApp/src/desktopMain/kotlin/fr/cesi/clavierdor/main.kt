package fr.cesi.clavierdor

import androidx.compose.ui.unit.dp
import androidx.compose.ui.window.Window
import androidx.compose.ui.window.application
import androidx.compose.ui.window.rememberWindowState

/** Version PC, au format téléphone, pour tester sans émulateur. */
fun main() = application {
    Window(
        onCloseRequest = ::exitApplication,
        title = "Clavier d'Or",
        state = rememberWindowState(width = 420.dp, height = 860.dp),
    ) {
        App()
    }
}
