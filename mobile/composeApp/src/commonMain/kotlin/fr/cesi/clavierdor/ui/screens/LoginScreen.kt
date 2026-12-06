package fr.cesi.clavierdor.ui.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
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
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.Screen
import fr.cesi.clavierdor.ui.components.Banner
import fr.cesi.clavierdor.ui.components.Hairline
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

    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState())) {
        TopBar()
        error?.let { Banner(it, error = true) }

        Text(
            if (register) "Rejoins la compétition." else "Content de te revoir.",
            style = Type.display(32),
            modifier = Modifier.fillMaxWidth()
                .background(if (register) Palette.Lime else Palette.Brand)
                .padding(horizontal = 20.dp, vertical = 32.dp),
        )
        Hairline()

        Column(Modifier.padding(20.dp), verticalArrangement = Arrangement.spacedBy(18.dp)) {
            if (register) SquareField("Nom", name, { name = it })
            SquareField("Email", email, { email = it }, keyboardType = KeyboardType.Email)
            SquareField("Mot de passe", password, { password = it }, password = true)
            if (register) SquareField("Confirmer le mot de passe", confirmation, { confirmation = it }, password = true)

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

        Hairline()
        Column(Modifier.background(Palette.Paper).padding(20.dp)) {
            SquareField("Adresse du serveur", server, { server = it }, keyboardType = KeyboardType.Uri)
            Spacer(Modifier.height(8.dp))
            Text(
                "Émulateur Android : http://10.0.2.2:8000 · Téléphone : IP du PC (ou Tailscale), avec php artisan serve --host=0.0.0.0",
                style = Type.body(12, color = Palette.Muted),
            )
        }
    }
}
