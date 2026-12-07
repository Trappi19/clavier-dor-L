package fr.cesi.clavierdor.ui.screens

import fr.cesi.clavierdor.ui.components.Appear
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.heightIn
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.Screen
import fr.cesi.clavierdor.data.Game
import fr.cesi.clavierdor.ui.components.Arrow
import fr.cesi.clavierdor.ui.components.BarCell
import fr.cesi.clavierdor.ui.components.Hairline
import fr.cesi.clavierdor.ui.components.Label
import fr.cesi.clavierdor.ui.components.TopBar
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type
import kotlinx.coroutines.launch

@Composable
fun HomeScreen(app: AppContext) {
    val scope = rememberCoroutineScope()
    var lastGame by remember { mutableStateOf<Game?>(null) }
    var inProgress by remember { mutableStateOf(0) }

    LaunchedEffect(Unit) {
        runCatching { app.api.games("in_progress") }
            .onSuccess { inProgress = it.size; lastGame = it.firstOrNull() }
            .onFailure { app.errorMessage(it) }
    }

    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState())) {
        TopBar {
            BarCell("Déconnexion", onClick = { scope.launch { app.api.logout(); app.logout() } })
        }

        Column(Modifier.padding(horizontal = 20.dp, vertical = 28.dp)) {
            Appear { Label("Bonjour ${app.session.userName ?: ""}") }
            Spacer(Modifier.height(10.dp))
            Appear(index = 1) { Text("Prêt à jouer ?", style = Type.display(34)) }
        }
        Hairline()

        Appear(index = 2) { HomeCell("Jouer", "Nouvelle partie", Palette.Brand) { app.go(Screen.NewGame) } }
        Hairline()
        val game = lastGame
        if (game != null) {
            Appear(index = 3) {
                HomeCell(
                    "Reprendre",
                    game.playerName,
                    Palette.Lime,
                    detail = "Thème ${game.currentTheme?.position ?: 1}/5 · ${game.totalScore} pts",
                ) { app.go(Screen.Play(game.id)) }
            }
            Hairline()
        }
        Appear(index = 4) { HomeCell("Mes parties", "$inProgress en cours", Palette.White) { app.go(Screen.Games) } }
        Hairline()
        Appear(index = 5) { HomeCell("Classement", "Podium", Palette.Sun) { app.go(Screen.Podium) } }
        Hairline()
    }
}

@Composable
private fun HomeCell(label: String, title: String, color: Color, detail: String? = null, onClick: () -> Unit) {
    Column(
        Modifier.fillMaxWidth().heightIn(min = 132.dp).background(color).clickable(onClick = onClick).padding(20.dp),
        verticalArrangement = Arrangement.SpaceBetween,
    ) {
        Label(label)
        Spacer(Modifier.height(28.dp))
        Row(Modifier.fillMaxWidth(), verticalAlignment = Alignment.Bottom) {
            Column(Modifier.weight(1f)) {
                Text(title, style = Type.display(24))
                detail?.let { Text(it, style = Type.body(14)) }
            }
            Arrow(26.dp)
        }
    }
}
