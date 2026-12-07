package fr.cesi.clavierdor

/** Adresses du serveur Laravel. */
object ServerConfig {
    /**
     * Adresse publique (Tailscale Funnel, lancée avec `composer run dev:public`).
     * Joignable de partout (Wi-Fi, 4G) tant que le PC fait tourner la commande.
     */
    const val PUBLIC_URL = "https://gmymmufle.tail156261.ts.net"

    /** Raccourcis proposés sur l'écran de connexion. */
    val presets = listOf(
        "Public (partout)" to PUBLIC_URL,
        "Émulateur" to "http://10.0.2.2:8000",
        "USB / PC" to "http://localhost:8000",
    )

    /** Anciennes valeurs par défaut (avant le Funnel), remplacées au premier lancement. */
    val legacyDefaults = setOf("http://10.0.2.2:8000", "http://localhost:8000")
}
