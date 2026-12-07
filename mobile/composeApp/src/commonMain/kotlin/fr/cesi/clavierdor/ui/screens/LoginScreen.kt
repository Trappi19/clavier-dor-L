package fr.cesi.clavierdor.ui.screens

import fr.cesi.clavierdor.ui.components.Motion
import fr.cesi.clavierdor.ui.components.Appear
import androidx.compose.animation.togetherWith
import androidx.compose.animation.slideInVertically
import androidx.compose.animation.shrinkVertically
import androidx.compose.animation.fadeOut
import androidx.compose.animation.fadeIn
import androidx.compose.animation.expandVertically
import androidx.compose.animation.core.tween
import androidx.compose.animation.animateContentSize
import androidx.compose.animation.animateColorAsState
import androidx.compose.animation.AnimatedVisibility
import androidx.compose.animation.AnimatedContent
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.BoxWithConstraints
import androidx.compose.foundation.layout.heightIn
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.Screen
import fr.cesi.clavierdor.ServerConfig
import fr.cesi.clavierdor.ui.components.Banner
import fr.cesi.clavierdor.ui.components.Hairline
import fr.cesi.clavierdor.ui.components.Label
import fr.cesi.clavierdor.ui.components.SquareButton
import fr.cesi.clavierdor.ui.components.SquareField
import fr.cesi.clavierdor.ui.components.TopBar
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type
import kotlinx.coroutines.launch

@Composable
fun LoginScreen(app: AppContext) {
    val scope = rememberCoroutineScope()
    var register by remember { mutableStateOf(false) }
    var server by remember { mutableStateOf(app.session.serverUrl) }
    var name by remember { mutableStateOf("") }
    var email by remember { mutableStateOf("") }
    var password by remember { mutableStateOf("") }
    var confirmation by remember { mutableStateOf("") }
    var loading by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }

    fun submit() {
        scope.launch {
            loading = true
            error = null
            try {
                app.session.serverUrl = server
                val auth = if (register) {
                    app.api.register(name, email, password, confirmation)
                } else {
                    app.api.login(email, password)
                }
                app.session.token = auth.token
                app.session.userName = auth.user.name
                app.reset(Screen.Home)
            } catch (e: Exception) {
                error = app.errorMessage(e)
            } finally {
                loading = false
            }
        }
    }

    // Hauteur minimale = écran : la section Serveur reste collée en bas
    BoxWithConstraints(Modifier.fillMaxSize()) {
        Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState()).heightIn(min = maxHeight)) {
            TopBar()
            error?.let { Banner(it, error = true) }

            val heroColor by animateColorAsState(if (register) Palette.Lime else Palette.Brand, tween(Motion.MEDIUM))
            Box(Modifier.fillMaxWidth().background(heroColor).padding(horizontal = 20.dp, vertical = 32.dp)) {
                AnimatedContent(
                    targetState = register,
                    transitionSpec = {
                        (fadeIn(tween(Motion.MEDIUM)) + slideInVertically(tween(Motion.MEDIUM, easing = Motion.Easing)) { it / 3 }) togetherWith
                            fadeOut(tween(Motion.SHORT))
                    },
                    label = "hero",
                ) { isRegister ->
                    Appear {
                        Text(if (isRegister) "Rejoins la compétition." else "Content de te revoir.", style = Type.display(32))
                    }
                }
            }
            Hairline()

            Column(Modifier.padding(20.dp).animateContentSize(tween(Motion.MEDIUM, easing = Motion.Easing)), verticalArrangement = Arrangement.spacedBy(18.dp)) {
                if (register) Appear { SquareField("Nom", name, { name = it }) }
                SquareField("Email", email, { email = it }, keyboardType = KeyboardType.Email)
                SquareField("Mot de passe", password, { password = it }, password = true)
                if (register) Appear { SquareField("Confirmer le mot de passe", confirmation, { confirmation = it }, password = true) }

                Spacer(Modifier.height(4.dp))
                SquareButton(
                    if (register) "Créer mon compte" else "Se connecter",
                    onClick = ::submit,
                    primary = true,
                    loading = loading,
                    modifier = Modifier.fillMaxWidth(),
                )
                SquareButton(
                    if (register) "J'ai déjà un compte" else "Créer un compte",
                    onClick = { register = !register; error = null },
                    modifier = Modifier.fillMaxWidth(),
                )
            }

            Spacer(Modifier.weight(1f))
            Hairline()
            ServerSection(server, onChange = { server = it })
        }
    }
}

/** Choix du serveur : public par défaut, replié pour ne pas encombrer. */
@Composable
private fun ServerSection(server: String, onChange: (String) -> Unit) {
    var open by remember { mutableStateOf(false) }
    val preset = ServerConfig.presets.firstOrNull { it.second == server }?.first

    Column(Modifier.fillMaxWidth().background(Palette.Paper)) {
        Row(
            Modifier.fillMaxWidth().clickable { open = !open }.padding(horizontal = 20.dp, vertical = 16.dp),
            verticalAlignment = Alignment.CenterVertically,
        ) {
            Column(Modifier.weight(1f)) {
                Label("Serveur")
                Spacer(Modifier.height(4.dp))
                Text(preset ?: server, style = Type.body(14, FontWeight.Medium))
            }
            Text(if (open) "Fermer" else "Changer", style = Type.body(14, color = Palette.Muted))
        }

        AnimatedVisibility(
            visible = open,
            enter = expandVertically(tween(Motion.MEDIUM, easing = Motion.Easing)) + fadeIn(tween(Motion.MEDIUM)),
            exit = shrinkVertically(tween(Motion.SHORT)) + fadeOut(tween(Motion.SHORT)),
        ) {
        Column {
            Hairline()
            Column(Modifier.padding(20.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                ServerConfig.presets.forEach { (label, url) ->
                    SquareButton(
                        label,
                        onClick = { onChange(url) },
                        primary = url == server,
                        trailing = if (url == server) "✓" else null,
                        modifier = Modifier.fillMaxWidth(),
                    )
                }
                Spacer(Modifier.height(6.dp))
                SquareField("Adresse personnalisée", server, onChange, keyboardType = KeyboardType.Uri)
                Text(
                    "Public : le PC doit lancer composer run dev:public. Émulateur / USB : composer run dev " +
                        "(USB : adb reverse tcp:8000 tcp:8000).",
                    style = Type.body(12, color = Palette.Muted),
                )
            }
        }
        }
    }
}
