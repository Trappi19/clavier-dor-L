package fr.cesi.clavierdor.data

import com.russhwolf.settings.Settings
import fr.cesi.clavierdor.defaultServerUrl

/** Données conservées entre deux lancements : adresse du serveur et token. */
class Session(private val settings: Settings = Settings()) {

    var serverUrl: String
        get() = settings.getString(KEY_SERVER, defaultServerUrl())
        set(value) = settings.putString(KEY_SERVER, value.trim().trimEnd('/'))

    var token: String?
        get() = settings.getStringOrNull(KEY_TOKEN)
        set(value) {
            if (value == null) settings.remove(KEY_TOKEN) else settings.putString(KEY_TOKEN, value)
        }

    var userName: String?
        get() = settings.getStringOrNull(KEY_USER)
        set(value) {
            if (value == null) settings.remove(KEY_USER) else settings.putString(KEY_USER, value)
        }

    val isLoggedIn: Boolean get() = token != null

    fun clear() {
        token = null
        userName = null
    }

    private companion object {
        const val KEY_SERVER = "server_url"
        const val KEY_TOKEN = "token"
        const val KEY_USER = "user_name"
    }
}
