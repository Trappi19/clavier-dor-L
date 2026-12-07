package fr.cesi.clavierdor.ui.screens

import fr.cesi.clavierdor.ui.components.Motion
import fr.cesi.clavierdor.ui.components.Appear
import androidx.compose.animation.core.tween
import androidx.compose.animation.animateColorAsState
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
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
import androidx.compose.ui.draw.alpha
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.Screen
import fr.cesi.clavierdor.data.Role
import fr.cesi.clavierdor.ui.components.Banner
import fr.cesi.clavierdor.ui.components.BarCell
import fr.cesi.clavierdor.ui.components.Hairline
import fr.cesi.clavierdor.ui.components.Loading
import fr.cesi.clavierdor.ui.components.SectionHeader
import fr.cesi.clavierdor.ui.components.SquareButton
import fr.cesi.clavierdor.ui.components.SquareField
import fr.cesi.clavierdor.ui.components.Tag
import fr.cesi.clavierdor.ui.components.TopBar
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type
import kotlinx.coroutines.launch

@Composable
fun NewGameScreen(app: AppContext) {
    val scope = rememberCoroutineScope()
    var roles by remember { mutableStateOf<List<Role>?>(null) }
    var playerName by remember { mutableStateOf(app.session.userName ?: "") }
    var selected by remember { mutableStateOf<Role?>(null) }
    var loading by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(Unit) {
        runCatching { app.api.roles() }
            .onSuccess { roles = it }
            .onFailure { error = app.errorMessage(it) }
    }

    Column(Modifier.fillMaxSize()) {
        TopBar { BarCell("Retour", onClick = app::back) }
        error?.let { Banner(it, error = true) }

        Column(Modifier.weight(1f).verticalScroll(rememberScrollState())) {
            Column(Modifier.fillMaxWidth().background(Palette.Brand).padding(horizontal = 20.dp, vertical = 28.dp)) {
                Appear { Text("Nouvelle partie", style = Type.display(30)) }
                Spacer(Modifier.height(8.dp))
                Appear(index = 1) { Text("Choisis ton pseudo, puis ton rôle de développeur.", style = Type.body(15)) }
            }
            Hairline()
            SquareField("Pseudo du joueur", playerName, { playerName = it.take(50) }, Modifier.padding(20.dp))
            Hairline()
            SectionHeader("Rôle")

            val list = roles
            if (list == null) {
                Loading()
            } else {
                list.forEachIndexed { i, role ->
                    Appear(index = i) {
                        Column {
                            RoleCell(role, selected?.id == role.id) { selected = role }
                            Hairline()
                        }
                    }
                }
            }
        }

        Hairline()
        Box(Modifier.background(Palette.White).padding(16.dp)) {
            SquareButton(
                "Lancer la partie",
                primary = true,
                enabled = selected != null && playerName.isNotBlank(),
                loading = loading,
                modifier = Modifier.fillMaxWidth(),
                onClick = {
                    val role = selected ?: return@SquareButton
                    scope.launch {
                        loading = true
                        error = null
                        try {
                            val game = app.api.startGame(playerName.trim(), role.id)
                            app.replace(Screen.Play(game.id))
                        } catch (e: Exception) {
                            error = app.errorMessage(e)
                        } finally {
                            loading = false
                        }
                    }
                },
            )
        }
    }
}

@Composable
private fun RoleCell(role: Role, selected: Boolean, onClick: () -> Unit) {
    val bg by animateColorAsState(if (selected) Palette.Brand else Palette.White, tween(Motion.MEDIUM))
    Column(
        Modifier.fillMaxWidth()
            .background(bg)
            .clickable(enabled = role.isAvailable, onClick = onClick)
            .alpha(if (role.isAvailable) 1f else 0.35f)
            .padding(20.dp),
    ) {
        Row(Modifier.fillMaxWidth(), verticalAlignment = Alignment.CenterVertically) {
            Text(role.name, style = Type.display(19), modifier = Modifier.weight(1f))
            if (role.isAvailable) {
                Box(Modifier.size(22.dp).border(1.dp, Palette.Black).background(if (selected) Palette.Black else Palette.White))
            } else {
                Tag("Bientôt")
            }
        }
        Spacer(Modifier.height(10.dp))
        Text(role.description, style = Type.body(14))
    }
}
