package fr.cesi.clavierdor.ui.screens

import kotlin.math.roundToInt
import fr.cesi.clavierdor.ui.components.Motion
import fr.cesi.clavierdor.ui.components.Appear
import androidx.compose.animation.togetherWith
import androidx.compose.animation.slideOutHorizontally
import androidx.compose.animation.slideInHorizontally
import androidx.compose.animation.fadeOut
import androidx.compose.animation.fadeIn
import androidx.compose.animation.expandVertically
import androidx.compose.animation.core.tween
import androidx.compose.animation.core.animateIntAsState
import androidx.compose.animation.core.animateFloatAsState
import androidx.compose.animation.core.Animatable
import androidx.compose.animation.animateColorAsState
import androidx.compose.animation.AnimatedVisibility
import androidx.compose.animation.AnimatedContent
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

        val themeColor by animateColorAsState(
            current.currentTheme?.let { hexColor(it.color) } ?: Palette.Brand,
            tween(Motion.LONG),
        )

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

        // Instantané de l'étape affichée : la transition anime l'ancienne et la nouvelle
        // avec leurs propres données. La correction garde la même clé que sa question
        // (pas de transition, seules les couleurs changent).
        val stage = PlayStage(current, feedback, themeCorrect)
        AnimatedContent(
            targetState = stage,
            contentKey = { it.key },
            transitionSpec = {
                (slideInHorizontally(tween(Motion.MEDIUM, easing = Motion.Easing)) { it / 4 } + fadeIn(tween(Motion.MEDIUM))) togetherWith
                    (slideOutHorizontally(tween(Motion.MEDIUM, easing = Motion.Easing)) { -it / 8 } + fadeOut(tween(Motion.SHORT)))
            },
            modifier = Modifier.weight(1f),
            label = "question",
        ) { st ->
        Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState())) {
            val g = st.game
            val fb = st.feedback
            when {
                fb != null -> QuestionView(g, fb.question, themeColor, fb, busy = true, onAnswer = {}, onAction = {})
                g.themeCompleted -> ThemeEnd(g, themeColor, st.themeCorrect, busy) {
                    run {
                        message = null
                        apply(app.api.nextTheme(g.id))
                    }
                }
                g.question != null -> QuestionView(
                    game = g,
                    question = g.question,
                    color = themeColor,
                    feedback = null,
                    busy = busy,
                    onAnswer = { choice ->
                        run {
                            message = null
                            val response = app.api.answer(g.id, g.question.id, choice)
                            feedback = Feedback(g.question, response.result)
                            delay(1400)
                            feedback = null
                            apply(response.game)
                        }
                    },
                    onAction = {
                        run {
                            val response = app.api.useRole(g.id)
                            message = response.message
                            apply(response.game)
                        }
                    },
                )
            }
        }
        }
    }
}

/** Étape affichée par l'écran de jeu (clé = question ou fin de thème). */
private data class PlayStage(val game: Game, val feedback: Feedback?, val themeCorrect: Int?) {
    val key: String
        get() = if (game.themeCompleted && feedback == null) {
            "end-${game.currentTheme?.position}"
        } else {
            val q = feedback?.question ?: game.question
            "q-${game.currentTheme?.position}-${game.questionNumber}-${q?.id}-${q?.type}"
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
        val score by animateIntAsState(game.totalScore, tween(Motion.LONG, easing = Motion.Easing))
        Text(
            "$score ${if (kotlin.math.abs(score) > 1) "pts" else "pt"}",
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
    val animatedProgress by animateFloatAsState(progress / 100f, tween(Motion.LONG, easing = Motion.Easing))
    Box(Modifier.fillMaxWidth().height(6.dp).background(Palette.White)) {
        Box(Modifier.fillMaxWidth(animatedProgress).fillMaxHeight().background(Palette.Black))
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
        AnimatedContent(feedback, transitionSpec = { fadeIn(tween(Motion.MEDIUM)) togetherWith fadeOut(tween(Motion.SHORT)) }, label = "tags") { feedback ->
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
        }
        Spacer(Modifier.height(28.dp))
        Appear(index = 1, offset = 24.dp) { Text(question.text, style = Type.display(22)) }
        AnimatedVisibility(
            visible = question.hint != null && feedback == null,
            enter = expandVertically(tween(Motion.MEDIUM, easing = Motion.Easing)) + fadeIn(tween(Motion.MEDIUM)),
            exit = fadeOut(tween(Motion.SHORT)),
        ) {
            Column {
                Spacer(Modifier.height(16.dp))
                Text(
                    "Indice · ${question.hint}",
                    style = Type.body(14),
                    modifier = Modifier.fillMaxWidth().border(1.dp, Palette.Black).background(Palette.White).padding(12.dp),
                )
            }
        }
    }
    Hairline()

    // Réponses
    question.choices.forEachIndexed { i, choice ->
        val isAnswer = feedback != null && choice.index == feedback.result.correctChoice
        val isWrongPick = feedback != null && !feedback.result.correct && choice.index == feedback.result.chosenChoice
        val enabled = feedback == null && !choice.hidden && !busy
        val bg by animateColorAsState(
            when {
                isAnswer -> Palette.Lime
                isWrongPick -> Palette.Coral
                else -> Palette.White
            },
            tween(Motion.MEDIUM),
        )
        val faded = choice.hidden || (feedback != null && !isAnswer && !isWrongPick)
        val fg by animateColorAsState(if (faded) Palette.Black.copy(alpha = 0.3f) else Palette.Black, tween(Motion.MEDIUM))
        Appear(index = i + 2, offset = 12.dp) {
        Column {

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
        }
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
        Appear { Tag("Thème terminé") }
        Spacer(Modifier.height(24.dp))
        Appear(index = 1) { Text(game.currentTheme?.name ?: "", style = Type.display(32)) }
    }
    Hairline()
    Row(Modifier.fillMaxWidth().height(130.dp)) {
        Column(Modifier.weight(1f).padding(20.dp)) {
            Label("Points du thème")
            Spacer(Modifier.height(8.dp))
            val points = remember { Animatable(0f) }
            LaunchedEffect(Unit) {
                points.animateTo(game.themeScores.getOrElse(position - 1) { 0 }.toFloat(), tween(900, delayMillis = 200, easing = Motion.Easing))
            }
            Text("${points.value.roundToInt()}", style = Type.display(44))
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
