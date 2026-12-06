package fr.cesi.clavierdor

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.safeDrawingPadding
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import fr.cesi.clavierdor.data.ApiClient
import fr.cesi.clavierdor.data.ApiException
import fr.cesi.clavierdor.data.Session
import fr.cesi.clavierdor.ui.screens.GamesScreen
import fr.cesi.clavierdor.ui.screens.HomeScreen
import fr.cesi.clavierdor.ui.screens.LoginScreen
import fr.cesi.clavierdor.ui.screens.NewGameScreen
import fr.cesi.clavierdor.ui.screens.PlayScreen
import fr.cesi.clavierdor.ui.screens.PodiumScreen
import fr.cesi.clavierdor.ui.screens.ResultsScreen
import fr.cesi.clavierdor.ui.theme.ClavierTheme
import fr.cesi.clavierdor.ui.theme.Palette

/** Écrans de l'application. */
sealed interface Screen {
    data object Login : Screen
    data object Home : Screen
    data object NewGame : Screen
    data object Games : Screen
    data object Podium : Screen
    data class Play(val gameId: Int) : Screen
    data class Results(val gameId: Int) : Screen
}

/** Navigation simple par pile d'écrans + accès à l'API et à la session. */
class AppContext(val session: Session, val api: ApiClient, start: Screen) {
    var stack by mutableStateOf(listOf(start))
        private set
    var debugMenu by mutableStateOf(false)

    val current: Screen get() = stack.last()
    val canGoBack: Boolean get() = stack.size > 1

    fun go(screen: Screen) { stack = stack + screen }
    fun replace(screen: Screen) { stack = stack.dropLast(1) + screen }
    fun reset(screen: Screen) { stack = listOf(screen) }
    fun back() { if (canGoBack) stack = stack.dropLast(1) }

    fun logout() {
        session.clear()
        debugMenu = false
        reset(Screen.Login)
    }

    /** Message lisible pour une erreur ; déconnecte si le token est expiré. */
    fun errorMessage(e: Throwable): String {
        if (e is ApiException && e.status == 401) logout()
        return e.message ?: "Erreur inconnue"
    }
}

@Composable
fun App() {
    ClavierTheme {
        val app = remember {
            val session = Session()
            AppContext(session, ApiClient(session), if (session.isLoggedIn) Screen.Home else Screen.Login)
        }

        // Le menu debug n'existe que si le serveur l'autorise (APP_ENV=local)
        LaunchedEffect(app.session.token) {
            if (app.session.isLoggedIn) {
                app.debugMenu = runCatching { app.api.config().debugMenu }.getOrDefault(false)
            }
        }

        PlatformBackHandler(enabled = app.canGoBack) { app.back() }

        Box(Modifier.fillMaxSize().background(Palette.White).safeDrawingPadding()) {
            when (val screen = app.current) {
                Screen.Login -> LoginScreen(app)
                Screen.Home -> HomeScreen(app)
                Screen.NewGame -> NewGameScreen(app)
                Screen.Games -> GamesScreen(app)
                Screen.Podium -> PodiumScreen(app)
                is Screen.Play -> PlayScreen(app, screen.gameId)
                is Screen.Results -> ResultsScreen(app, screen.gameId)
            }
        }
    }
}

/** "2026-12-06T03:12:00.000000Z" → "06/12/2026" */
fun formatDate(iso: String?): String {
    if (iso == null || iso.length < 10) return ""
    val (y, m, d) = iso.substring(0, 10).split("-")
    return "$d/$m/$y"
}
