package fr.cesi.clavierdor.ui.screens

import fr.cesi.clavierdor.ui.components.Appear
import androidx.compose.foundation.background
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
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.data.PodiumEntry
import fr.cesi.clavierdor.formatDate
import fr.cesi.clavierdor.ui.components.Banner
import fr.cesi.clavierdor.ui.components.BarCell
import fr.cesi.clavierdor.ui.components.Hairline
import fr.cesi.clavierdor.ui.components.Loading
import fr.cesi.clavierdor.ui.components.Tag
import fr.cesi.clavierdor.ui.components.TopBar
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type

@Composable
fun PodiumScreen(app: AppContext) {
    var entries by remember { mutableStateOf<List<PodiumEntry>?>(null) }
    var error by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(Unit) {
        runCatching { app.api.podium() }
            .onSuccess { entries = it }
            .onFailure { error = app.errorMessage(it) }
    }

    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState())) {
        TopBar { BarCell("Retour", onClick = app::back) }
        error?.let { Banner(it, error = true) }

        Appear { Text(
            "Podium",
            style = Type.display(34),
            modifier = Modifier.fillMaxWidth().padding(horizontal = 20.dp, vertical = 28.dp),
        ) }
        Hairline()

        val list = entries ?: run { Loading(); return@Column }
        if (list.isEmpty()) {
            Text("Aucune partie terminée pour l'instant. Sois le premier !", style = Type.body(15, color = Palette.Muted), modifier = Modifier.padding(20.dp))
        }

        list.take(3).forEachIndexed { i, entry ->
            val color = listOf(Palette.Sun, Palette.Silver, Palette.Coral)[i]
            Appear(index = i + 1) {
            Column {
            Column(Modifier.fillMaxWidth().background(color).padding(20.dp)) {
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Tag(listOf("1er", "2e", "3e")[i])
                    Spacer(Modifier.weight(1f))
                    Text(formatDate(entry.finishedAt), style = Type.body(13))
                }
                Spacer(Modifier.height(14.dp))
                Text("${entry.totalScore}", style = Type.display(48))
                Text(entry.playerName, style = Type.display(18))
                Text("${entry.role ?: "Aucun rôle"} · ${entry.userName}", style = Type.body(13))
            }
            Hairline()
            }
            }
        }

        list.drop(3).forEachIndexed { i, entry ->
            Appear(index = i + 4) {
            Column {
            Row(Modifier.fillMaxWidth().padding(horizontal = 20.dp, vertical = 16.dp), verticalAlignment = Alignment.CenterVertically) {
                Text("${entry.rank}", style = Type.display(16), modifier = Modifier.width(40.dp))
                Column(Modifier.weight(1f)) {
                    Text(entry.playerName, style = Type.body(16, androidx.compose.ui.text.font.FontWeight.Medium))
                    Text("${entry.role ?: "Aucun rôle"} · ${formatDate(entry.finishedAt)}", style = Type.body(13, color = Palette.Muted))
                }
                Text("${entry.totalScore}", style = Type.display(20))
            }
            Hairline()
            }
            }
        }
    }
}
