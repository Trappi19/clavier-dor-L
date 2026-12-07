package fr.cesi.clavierdor.ui.screens

import kotlin.math.roundToInt
import fr.cesi.clavierdor.ui.components.Motion
import fr.cesi.clavierdor.ui.components.Appear
import androidx.compose.animation.core.tween
import androidx.compose.animation.core.Animatable
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.Screen
import fr.cesi.clavierdor.data.ResultsResponse
import fr.cesi.clavierdor.formatDate
import fr.cesi.clavierdor.ui.components.Banner
import fr.cesi.clavierdor.ui.components.BarCell
import fr.cesi.clavierdor.ui.components.Hairline
import fr.cesi.clavierdor.ui.components.Label
import fr.cesi.clavierdor.ui.components.Loading
import fr.cesi.clavierdor.ui.components.SquareButton
import fr.cesi.clavierdor.ui.components.Tag
import fr.cesi.clavierdor.ui.components.TopBar
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type
import fr.cesi.clavierdor.ui.theme.hexColor

@Composable
fun ResultsScreen(app: AppContext, gameId: Int) {
    var results by remember { mutableStateOf<ResultsResponse?>(null) }
    var error by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(gameId) {
        runCatching { app.api.results(gameId) }
            .onSuccess { results = it }
            .onFailure { error = app.errorMessage(it) }
    }

    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState())) {
        TopBar { BarCell("Accueil", onClick = { app.reset(Screen.Home) }) }
        error?.let { Banner(it, error = true) }

        val data = results ?: run { Loading(); return@Column }
        val game = data.game

        Column(Modifier.fillMaxWidth().background(Palette.Brand).padding(20.dp)) {
            Appear { Tag("Partie terminée") }
            Spacer(Modifier.height(20.dp))
            Appear(index = 1) { Text(game.playerName, style = Type.display(30)) }
            Appear(index = 2) { Text("${game.role?.name ?: "Aucun rôle"} · ${formatDate(game.finishedAt)}", style = Type.body(14)) }
        }
        Hairline()
        Column(Modifier.fillMaxWidth().background(Palette.Sun).padding(20.dp)) {
            Label("Score total")
            // Le score total défile de 0 jusqu'à sa valeur
            val shown = remember { Animatable(0f) }
            LaunchedEffect(game.totalScore) {
                shown.animateTo(game.totalScore.toFloat(), tween(1200, delayMillis = 250, easing = Motion.Easing))
            }
            Text("${shown.value.roundToInt()}", style = Type.display(72))
            Text("100 points de base, hors bonus et malus de rôle", style = Type.body(13))
        }
        Hairline()

        data.themes.forEachIndexed { i, theme ->
            Appear(index = i + 3) {
            Column {
            Row(Modifier.fillMaxWidth().padding(horizontal = 20.dp, vertical = 16.dp), verticalAlignment = Alignment.CenterVertically) {
                Box(Modifier.size(18.dp).border(1.dp, Palette.Black).background(hexColor(theme.color)))
                Spacer(Modifier.width(14.dp))
                Column(Modifier.weight(1f)) {
                    Text(theme.name, style = Type.body(16, FontWeight.Medium))
                    Text("${theme.correct}/20 bonnes réponses", style = Type.body(13, color = Palette.Muted))
                }
                Text("${theme.points}", style = Type.display(22))
            }
            Hairline()
            }
            }
        }

        Column(Modifier.padding(20.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
            SquareButton("Rejouer", { app.reset(Screen.Home); app.go(Screen.NewGame) }, Modifier.fillMaxWidth(), primary = true)
            SquareButton("Mes parties", { app.reset(Screen.Home); app.go(Screen.Games) }, Modifier.fillMaxWidth())
        }
    }
}
