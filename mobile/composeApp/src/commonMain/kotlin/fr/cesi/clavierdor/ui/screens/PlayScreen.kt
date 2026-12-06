package fr.cesi.clavierdor.ui.screens

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.FlowRow
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxHeight
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.heightIn
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.material3.DropdownMenu
import androidx.compose.material3.DropdownMenuItem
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
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.RectangleShape
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextDecoration
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.AppContext
import fr.cesi.clavierdor.Screen
import fr.cesi.clavierdor.data.AnswerResult
import fr.cesi.clavierdor.data.Game
import fr.cesi.clavierdor.data.Question
import fr.cesi.clavierdor.ui.components.Banner
import fr.cesi.clavierdor.ui.components.Cross
import fr.cesi.clavierdor.ui.components.Hairline
import fr.cesi.clavierdor.ui.components.Label
import fr.cesi.clavierdor.ui.components.Loading
import fr.cesi.clavierdor.ui.components.SquareButton
import fr.cesi.clavierdor.ui.components.Tag
import fr.cesi.clavierdor.ui.components.VHairline
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type
import fr.cesi.clavierdor.ui.theme.hexColor
import kotlinx.coroutines.delay
import kotlinx.coroutines.launch

/** Retour affiché après une réponse, avant de passer à la suite. */
private data class Feedback(val question: Question, val result: AnswerResult)

@Composable
fun PlayScreen(app: AppContext, gameId: Int) {
    val scope = rememberCoroutineScope()
    var game by remember { mutableStateOf<Game?>(null) }
    var feedback by remember { mutableStateOf<Feedback?>(null) }
    var busy by remember { mutableStateOf(false) }
    var message by remember { mutableStateOf<String?>(null) }
    var error by remember { mutableStateOf<String?>(null) }
    var themeCorrect by remember { mutableStateOf<Int?>(null) }

    /** Met à jour l'état ; redirige vers les résultats si la partie est finie. */
    suspend fun apply(next: Game) {
        if (next.isFinished) {
            app.replace(Screen.Results(next.id))
            return
        }
        game = next
        themeCorrect = if (next.themeCompleted) {
            runCatching { app.api.results(next.id).themes[(next.currentTheme?.position ?: 1) - 1].correct }.getOrNull()
        } else {
            null
        }
    }

    fun run(block: suspend () -> Unit) {
        if (busy) return
        scope.launch {
            busy = true
            error = null
            try {
                block()
            } catch (e: Exception) {
                error = app.errorMessage(e)
            } finally {
                busy = false
            }
        }
    }

    LaunchedEffect(gameId) {
        runCatching { app.api.game(gameId) }
            .onSuccess { apply(it) }
            .onFailure { error = app.errorMessage(it) }
    }

    val current = game
    Column(Modifier.fillMaxSize()) {
        if (current == null) {
            error?.let { Banner(it, error = true) } ?: Loading()
            return@Column
        }

        val themeColor = current.currentTheme?.let { hexColor(it.color) } ?: Palette.Brand

        GameBar(
            game = current,
            color = themeColor,
            debugMenu = app.debugMenu,
            onQuit = { app.back() },
            onDebug = { action ->
                run {
                    message = "[Debug] $action"
                    apply(app.api.debug(current.id, action))
                }
            },
        )
        error?.let { Banner(it, error = true) }
        message?.let { Banner(it) }

        Column(Modifier.weight(1f).verticalScroll(rememberScrollState())) {
            val fb = feedback
            when {
                fb != null -> QuestionView(current, fb.question, themeColor, fb, busy = true, onAnswer = {}, onAction = {})
                current.themeCompleted -> ThemeEnd(current, themeColor, themeCorrect, busy) {
                    run {
                        message = null
                        apply(app.api.nextTheme(current.id))
                    }
                }
                current.question != null -> QuestionView(
                    game = current,
                    question = current.question,
                    color = themeColor,
                    feedback = null,
                    busy = busy,
                    onAnswer = { choice ->
                        run {
                            message = null
                            val response = app.api.answer(current.id, current.question.id, choice)
                            feedback = Feedback(current.question, response.result)
                            delay(1400)
                            feedback = null
                            apply(response.game)
                        }
                    },
                    onAction = {
                        run {
                            val response = app.api.useRole(current.id)
                            message = response.message
                            apply(response.game)
                        }
                    },
                )
            }
        }
    }
}

/** Barre du thème : position, nom, score, sauvegarder et quitter. */
@Composable
private fun GameBar(game: Game, color: Color, debugMenu: Boolean, onQuit: () -> Unit, onDebug: (String) -> Unit) {
    var debugOpen by remember { mutableStateOf(false) }
    Row(Modifier.fillMaxWidth().height(56.dp).background(color), verticalAlignment = Alignment.CenterVertically) {
        Row(Modifier.weight(1f).padding(horizontal = 16.dp), verticalAlignment = Alignment.CenterVertically) {
            Text("${game.currentTheme?.position ?: 1}/5", style = Type.display(15))
            Spacer(Modifier.width(8.dp))
            Text(game.currentTheme?.name ?: "", style = Type.body(15, FontWeight.Medium), maxLines = 1, overflow = TextOverflow.Ellipsis)
        }
        VHairline()
        Text(
            "${game.totalScore} ${if (kotlin.math.abs(game.totalScore) > 1) "pts" else "pt"}",
            style = Type.display(15),
            modifier = Modifier.padding(horizontal = 14.dp),
        )
        if (debugMenu) {
            VHairline()
            Box {
                Box(
                    Modifier.fillMaxHeight().background(Palette.Sun).clickable { debugOpen = true }.padding(horizontal = 12.dp),
                    contentAlignment = Alignment.Center,
                ) { Text("DEBUG", style = Type.label()) }
                DropdownMenu(
                    debugOpen,
                    onDismissRequest = { debugOpen = false },
                    shape = RectangleShape,
                    containerColor = Palette.White,
                    tonalElevation = 0.dp,
                    shadowElevation = 0.dp,
                    border = BorderStroke(1.dp, Palette.Black),
                ) {
                    listOf(
                        "correct" to "Bonne réponse",
                        "skip" to "Passer la question (0 pt)",
                        "theme-correct" to "Finir le thème (tout juste)",
                        "theme-skip" to "Finir le thème (0 pt)",
                        "game-correct" to "Finir la partie (tout juste)",
                        "game-skip" to "Finir la partie (0 pt)",
                    ).forEach { (action, label) ->
                        DropdownMenuItem(
                            text = { Text(label, style = Type.body(14)) },
                            onClick = { debugOpen = false; onDebug(action) },
                        )
                    }
                }
            }
        }
        VHairline()
        Box(Modifier.fillMaxHeight().clickable(onClick = onQuit).padding(horizontal = 16.dp), contentAlignment = Alignment.Center) {
            Cross()
        }
    }
    Hairline()
    // Progression sur toute la partie (100 questions)
    val progress = ((game.currentTheme?.position ?: 1) - 1) * 20 + if (game.themeCompleted) 20 else game.questionNumber - 1
    Box(Modifier.fillMaxWidth().height(6.dp).background(Palette.White)) {
        Box(Modifier.fillMaxWidth(progress / 100f).fillMaxHeight().background(Palette.Black))
    }
    Hairline()
}

@Composable
private fun QuestionView(
    game: Game,
    question: Question,
    color: Color,
    feedback: Feedback?,
    busy: Boolean,
    onAnswer: (Int) -> Unit,
    onAction: () -> Unit,
) {
    // Question
    Column(Modifier.fillMaxWidth().heightIn(min = 220.dp).background(color).padding(20.dp), verticalArrangement = Arrangement.SpaceBetween) {
        FlowRow(horizontalArrangement = Arrangement.spacedBy(6.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
            if (feedback != null) {
                val r = feedback.result
                val pts = if (r.points != 0) " · ${if (r.points > 0) "+" else ""}${r.points} pt${if (kotlin.math.abs(r.points) > 1) "s" else ""}" else ""
                Tag((if (r.correct) "Bonne réponse" else "Mauvaise réponse") + pts, if (r.correct) Palette.Lime else Palette.Coral)
            } else {
                Tag("Question ${game.questionNumber}/${game.questionsPerTheme}")
                if (game.isBoss) Tag("Boss · x2", Palette.Black, Palette.White)
                when (question.type) {
                    "difficile" -> Tag("DevOps · +3 / −1")
                    "secours" -> Tag("Multi Langage")
                    "cache" -> Tag("Cache · +1")
                }
            }
        }
        Spacer(Modifier.height(28.dp))
        Text(question.text, style = Type.display(22))
        question.hint?.takeIf { feedback == null }?.let { hint ->
            Spacer(Modifier.height(16.dp))
            Text(
                "Indice · $hint",
                style = Type.body(14),
                modifier = Modifier.fillMaxWidth().border(1.dp, Palette.Black).background(Palette.White).padding(12.dp),
            )
        }
    }
    Hairline()

    // Réponses
    question.choices.forEach { choice ->
        val isAnswer = feedback != null && choice.index == feedback.result.correctChoice
        val isWrongPick = feedback != null && !feedback.result.correct && choice.index == feedback.result.chosenChoice
        val enabled = feedback == null && !choice.hidden && !busy
        val bg = when {
            isAnswer -> Palette.Lime
            isWrongPick -> Palette.Coral
            else -> Palette.White
        }
        val faded = choice.hidden || (feedback != null && !isAnswer && !isWrongPick)
        val fg = if (faded) Palette.Black.copy(alpha = 0.3f) else Palette.Black

        Row(
            Modifier.fillMaxWidth().heightIn(min = 72.dp).background(bg)
                .clickable(enabled = enabled) { onAnswer(choice.index) }
                .padding(horizontal = 20.dp, vertical = 14.dp),
            verticalAlignment = Alignment.CenterVertically,
        ) {
            Box(Modifier.size(34.dp).border(1.dp, fg), contentAlignment = Alignment.Center) {
                Text(('A' + choice.index - 1).toString(), style = Type.display(13).copy(color = fg))
            }
            Spacer(Modifier.width(16.dp))
            Text(
                choice.text,
                style = Type.body(17, color = fg).copy(textDecoration = if (choice.hidden) TextDecoration.LineThrough else null),
            )
        }
        Hairline()
    }

    // Rôle
    Column(Modifier.fillMaxWidth().padding(20.dp)) {
        Label("Rôle")
        Spacer(Modifier.height(6.dp))
        Text(game.role?.name ?: "Aucun", style = Type.display(20))
        game.role?.let {
            Spacer(Modifier.height(4.dp))
            Text(it.description, style = Type.body(13, color = Palette.Muted))
        }
        game.roleAction?.let { action ->
            Spacer(Modifier.height(16.dp))
            SquareButton(
                action.label,
                onClick = onAction,
                primary = true,
                enabled = action.canUse && feedback == null && !busy,
                trailing = "x${action.remaining}",
                modifier = Modifier.fillMaxWidth(),
            )
        }
    }
}

@Composable
private fun ThemeEnd(game: Game, color: Color, correct: Int?, busy: Boolean, onNext: () -> Unit) {
    val position = game.currentTheme?.position ?: 1
    Column(Modifier.fillMaxWidth().background(color).padding(20.dp)) {
        Tag("Thème terminé")
        Spacer(Modifier.height(24.dp))
        Text(game.currentTheme?.name ?: "", style = Type.display(32))
    }
    Hairline()
    Row(Modifier.fillMaxWidth().height(130.dp)) {
        Column(Modifier.weight(1f).padding(20.dp)) {
            Label("Points du thème")
            Spacer(Modifier.height(8.dp))
            Text("${game.themeScores.getOrElse(position - 1) { 0 }}", style = Type.display(44))
        }
        VHairline()
        Column(Modifier.weight(1f).padding(20.dp)) {
            Label("Bonnes réponses")
            Spacer(Modifier.height(8.dp))
            Text(correct?.let { "$it/20" } ?: "—", style = Type.display(44))
        }
    }
    Hairline()
    Column(Modifier.padding(20.dp)) {
        SquareButton(
            if (position < 5) "Thème suivant" else "Voir les résultats",
            onClick = onNext,
            primary = true,
            loading = busy,
            modifier = Modifier.fillMaxWidth(),
        )
    }
}
