package fr.cesi.clavierdor.data

import io.ktor.client.HttpClient
import io.ktor.client.call.body
import io.ktor.client.plugins.HttpTimeout
import io.ktor.client.plugins.contentnegotiation.ContentNegotiation
import io.ktor.client.request.HttpRequestBuilder
import io.ktor.client.request.bearerAuth
import io.ktor.client.request.delete
import io.ktor.client.request.get
import io.ktor.client.request.header
import io.ktor.client.request.post
import io.ktor.client.request.setBody
import io.ktor.client.statement.HttpResponse
import io.ktor.client.statement.bodyAsText
import io.ktor.http.ContentType
import io.ktor.http.HttpHeaders
import io.ktor.http.contentType
import io.ktor.http.isSuccess
import io.ktor.serialization.kotlinx.json.json
import kotlinx.coroutines.CancellationException
import kotlinx.serialization.json.Json

class ApiException(val status: Int, override val message: String) : Exception(message)

/**
 * Client de l'API Laravel. Toutes les routes sont sous {serveur}/api.
 * Le token Sanctum est envoyé en "Authorization: Bearer".
 */
class ApiClient(private val session: Session) {

    private val json = Json {
        ignoreUnknownKeys = true
        explicitNulls = false
    }

    private val http = HttpClient {
        install(ContentNegotiation) { json(json) }
        install(HttpTimeout) {
            connectTimeoutMillis = 8_000
            requestTimeoutMillis = 15_000
        }
        expectSuccess = false
    }

    private fun url(path: String) = "${session.serverUrl}/api$path"

    private fun HttpRequestBuilder.common() {
        header(HttpHeaders.Accept, "application/json")
        session.token?.let { bearerAuth(it) }
    }

    private suspend inline fun <reified T> HttpResponse.read(): T {
        if (status.isSuccess()) return body()
        throw toApiException()
    }

    private suspend fun HttpResponse.toApiException(): ApiException {
        val text = bodyAsText()
        val error = runCatching { json.decodeFromString<ApiError>(text) }.getOrNull()
        val message = error?.errors?.values?.firstOrNull()?.firstOrNull()
            ?: error?.message
            ?: "Erreur ${status.value}"
        return ApiException(status.value, if (status.value == 401) "Session expirée, reconnecte-toi." else message)
    }

    private suspend inline fun <reified T> get(path: String): T =
        call { http.get(url(path)) { common() }.read() }

    private suspend inline fun <reified T> post(path: String, body: Map<String, String>? = null): T =
        call {
            http.post(url(path)) {
                common()
                if (body != null) {
                    contentType(ContentType.Application.Json)
                    setBody(body)
                }
            }.read()
        }

    /** Transforme les erreurs réseau en message lisible. */
    private suspend inline fun <T> call(block: () -> T): T = try {
        block()
    } catch (e: ApiException) {
        throw e
    } catch (e: CancellationException) {
        throw e
    } catch (e: Exception) {
        throw ApiException(0, "Serveur injoignable (${session.serverUrl}). Vérifie l'adresse et que Laravel tourne.")
    }

    // ---------------------------------------------------------------- Auth

    suspend fun login(email: String, password: String): AuthResponse =
        post("/login", mapOf("email" to email, "password" to password, "device_name" to "mobile"))

    suspend fun register(name: String, email: String, password: String, confirmation: String): AuthResponse =
        post(
            "/register",
            mapOf(
                "name" to name, "email" to email, "password" to password,
                "password_confirmation" to confirmation, "device_name" to "mobile",
            ),
        )

    suspend fun logout() {
        runCatching { http.post(url("/logout")) { common() } }
    }

    suspend fun config(): AppConfig = get("/config")

    // ---------------------------------------------------------------- Référentiel

    suspend fun roles(): List<Role> = get<DataWrapper<List<Role>>>("/roles").data

    suspend fun podium(): List<PodiumEntry> = get<DataWrapper<List<PodiumEntry>>>("/podium").data

    // ---------------------------------------------------------------- Parties

    suspend fun games(status: String? = null): List<Game> =
        get<DataWrapper<List<Game>>>("/games" + (status?.let { "?status=$it" } ?: "")).data

    suspend fun startGame(playerName: String, roleId: Int): Game =
        post<DataWrapper<Game>>("/games", mapOf("player_name" to playerName, "role_id" to roleId.toString())).data

    suspend fun game(id: Int): Game = get<DataWrapper<Game>>("/games/$id").data

    suspend fun answer(id: Int, questionId: Int, choice: Int): AnswerResponse =
        post("/games/$id/answer", mapOf("question_id" to questionId.toString(), "choice" to choice.toString()))

    suspend fun useRole(id: Int): ActionResponse = post("/games/$id/action")

    suspend fun nextTheme(id: Int): Game = post<DataWrapper<Game>>("/games/$id/next-theme").data

    suspend fun results(id: Int): ResultsResponse = get("/games/$id/results")

    suspend fun deleteGame(id: Int) {
        call { http.delete(url("/games/$id")) { common() }.let { if (!it.status.isSuccess()) throw it.toApiException() } }
    }

    suspend fun debug(id: Int, action: String): Game =
        post<DataWrapper<Game>>("/games/$id/debug", mapOf("action" to action)).data
}
