package fr.cesi.clavierdor.data

import kotlinx.serialization.SerialName
import kotlinx.serialization.Serializable

/** Modèles JSON de l'API Laravel (voir docs/API.md). */

@Serializable
data class DataWrapper<T>(val data: T)

@Serializable
data class User(val id: Int, val name: String, val email: String)

@Serializable
data class AuthResponse(val token: String, val user: User)

@Serializable
data class AppConfig(@SerialName("debug_menu") val debugMenu: Boolean = false)

@Serializable
data class Role(
    val id: Int,
    val name: String,
    val effect: String,
    val description: String,
    @SerialName("uses_per_theme") val usesPerTheme: Int? = null,
    @SerialName("uses_per_game") val usesPerGame: Int? = null,
    @SerialName("is_available") val isAvailable: Boolean,
)

@Serializable
data class Theme(val id: Int, val position: Int, val name: String, val color: String)

@Serializable
data class Choice(val index: Int, val text: String, val hidden: Boolean)

@Serializable
data class Question(
    val id: Int,
    val type: String, // normal | difficile | secours | cache
    val text: String,
    val choices: List<Choice>,
    val hint: String? = null,
)

@Serializable
data class RoleAction(val label: String, val remaining: Int, @SerialName("can_use") val canUse: Boolean)

@Serializable
data class Game(
    val id: Int,
    @SerialName("player_name") val playerName: String,
    val status: String,
    val role: Role? = null,
    @SerialName("current_theme") val currentTheme: Theme? = null,
    @SerialName("theme_completed") val themeCompleted: Boolean,
    @SerialName("question_number") val questionNumber: Int,
    @SerialName("questions_per_theme") val questionsPerTheme: Int = 20,
    @SerialName("is_boss") val isBoss: Boolean,
    @SerialName("theme_scores") val themeScores: List<Int>,
    @SerialName("total_score") val totalScore: Int,
    val question: Question? = null,
    @SerialName("role_action") val roleAction: RoleAction? = null,
    @SerialName("updated_at") val updatedAt: String? = null,
    @SerialName("finished_at") val finishedAt: String? = null,
) {
    val isFinished: Boolean get() = status == "finished"
}

@Serializable
data class AnswerResult(
    val correct: Boolean,
    @SerialName("correct_choice") val correctChoice: Int,
    @SerialName("chosen_choice") val chosenChoice: Int,
    val points: Int,
    @SerialName("question_id") val questionId: Int,
)

@Serializable
data class AnswerResponse(val result: AnswerResult, val game: Game)

@Serializable
data class ActionResponse(val message: String, val game: Game)

@Serializable
data class ThemeResult(
    val id: Int,
    val position: Int,
    val name: String,
    val color: String,
    val points: Int,
    val correct: Int,
)

@Serializable
data class ResultsResponse(val game: Game, val themes: List<ThemeResult>)

@Serializable
data class PodiumEntry(
    val rank: Int,
    @SerialName("game_id") val gameId: Int,
    @SerialName("player_name") val playerName: String,
    @SerialName("user_name") val userName: String,
    val role: String? = null,
    @SerialName("total_score") val totalScore: Int,
    @SerialName("finished_at") val finishedAt: String? = null,
)

@Serializable
data class ApiError(val message: String? = null, val errors: Map<String, List<String>>? = null)
