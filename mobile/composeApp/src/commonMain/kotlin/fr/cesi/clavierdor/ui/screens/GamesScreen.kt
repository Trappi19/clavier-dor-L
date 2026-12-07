package fr.cesi.clavierdor.ui.screens

import fr.cesi.clavierdor.ui.components.Appear
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.width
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
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.Screen
import fr.cesi.clavierdor.data.Game
import fr.cesi.clavierdor.formatDate
import fr.cesi.clavierdor.ui.components.Arrow
import fr.cesi.clavierdor.ui.components.Banner
import fr.cesi.clavierdor.ui.components.BarCell
import fr.cesi.clavierdor.ui.components.Hairline
import fr.cesi.clavierdor.ui.components.Loading
import fr.cesi.clavierdor.ui.components.SectionHeader
import fr.cesi.clavierdor.ui.components.SquareButton
import fr.cesi.clavierdor.ui.components.TopBar
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type
import kotlinx.coroutines.launch

@Composable
fun GamesScreen(app: AppContext) {
    val scope = rememberCoroutineScope()
    var games by remember { mutableStateOf<List<Game>?>(null) }
    var error by remember { mutableStateOf<String?>(null) }
    var confirmDelete by remember { mutableStateOf<Int?>(null) }

    suspend fun load() {
        runCatching { app.api.games() }
            .onSuccess { games = it }
            .onFailure { error = app.errorMessage(it) }
    }

    LaunchedEffect(Unit) { load() }

    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState())) {
        TopBar { BarCell("Retour", onClick = app::back) }
        error?.let { Banner(it, error = true) }

        Appear { Text("Mes parties", style = Type.display(30), modifier = Modifier.padding(horizontal = 20.dp, vertical = 28.dp)) }
        Hairline()

        val list = games ?: run { Loading(); return@Column }
        val inProgress = list.filter { !it.isFinished }
        val finished = list.filter { it.isFinished }.sortedByDescending { it.finishedAt }

        SectionHeader("En cours · ${inProgress.size}", Palette.Lime)
        if (inProgress.isEmpty()) {
            Text("Aucune partie en cours.", style = Type.body(15, color = Palette.Muted), modifier = Modifier.padding(20.dp))
            Hairline()
        }
        inProgress.forEachIndexed { i, game ->
            Appear(index = i) {
            Column {
            Column(Modifier.fillMaxWidth().padding(20.dp)) {
                Text(game.playerName, style = Type.display(18))
                Spacer(Modifier.height(4.dp))
                Text(
                    "${game.role?.name ?: ""} · Thème ${game.currentTheme?.position ?: 1}/5 · Question ${game.questionNumber}/20 · ${game.totalScore} pts",
                    style = Type.body(13, color = Palette.Muted),
                )
                Spacer(Modifier.height(14.dp))
                Row {
                    SquareButton("Reprendre", { app.go(Screen.Play(game.id)) }, Modifier.weight(1f), primary = true)
                    Spacer(Modifier.width(8.dp))
                    SquareButton(
                        if (confirmDelete == game.id) "Confirmer" else "Supprimer",
                        onClick = {
                            if (confirmDelete != game.id) {
                                confirmDelete = game.id
                            } else {
                                scope.launch {
                                    runCatching { app.api.deleteGame(game.id) }.onFailure { error = app.errorMessage(it) }
                                    confirmDelete = null
                                    load()
                                }
                            }
                        },
                        modifier = Modifier.weight(1f),
                    )
                }
            }
            Hairline()
            }
            }
        }

        SectionHeader("Historique", Palette.Sun)
        if (finished.isEmpty()) {
            Text("Aucune partie terminée pour l'instant.", style = Type.body(15, color = Palette.Muted), modifier = Modifier.padding(20.dp))
            Hairline()
        }
        finished.forEachIndexed { i, game ->
            Appear(index = inProgress.size + i) {
            Column {
            Row(
                Modifier.fillMaxWidth().clickable { app.go(Screen.Results(game.id)) }.padding(20.dp),
                verticalAlignment = Alignment.CenterVertically,
            ) {
                Column(Modifier.weight(1f)) {
                    Text(game.playerName, style = Type.display(17))
                    Text("${game.role?.name ?: ""} · ${formatDate(game.finishedAt)}", style = Type.body(13, color = Palette.Muted))
                }
                Text("${game.totalScore}", style = Type.display(22))
                Spacer(Modifier.width(12.dp))
                Arrow()
            }
            Hairline()
            }
            }
        }
    }
}
