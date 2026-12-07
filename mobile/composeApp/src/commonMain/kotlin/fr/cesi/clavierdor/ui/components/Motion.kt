package fr.cesi.clavierdor.ui.components

import androidx.compose.animation.core.Animatable
import androidx.compose.animation.core.CubicBezierEasing
import androidx.compose.animation.core.tween
import androidx.compose.foundation.layout.Box
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.remember
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.graphicsLayer
import androidx.compose.ui.platform.LocalDensity
import androidx.compose.ui.unit.Dp
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.delay

/** Réglages communs des animations (même rythme partout dans l'app). */
object Motion {
    /** Courbe "ease-out" franche, dans l'esprit carré et net de la DA. */
    val Easing = CubicBezierEasing(0.2f, 0f, 0f, 1f)
    const val SHORT = 180
    const val MEDIUM = 320
    const val LONG = 450

    /** Décalage entre deux éléments d'une liste qui apparaissent en cascade. */
    const val STAGGER = 55L
    private const val MAX_STAGGERED = 8

    fun delayFor(index: Int): Long = STAGGER * index.coerceIn(0, MAX_STAGGERED)
}

/**
 * Fait apparaître son contenu (fondu + glissement vers le haut) à son premier affichage.
 * [index] décale l'animation pour obtenir une cascade sur une liste.
 */
@Composable
fun Appear(
    modifier: Modifier = Modifier,
    index: Int = 0,
    offset: Dp = 18.dp,
    content: @Composable () -> Unit,
) {
    val progress = remember { Animatable(0f) }
    val offsetPx = with(LocalDensity.current) { offset.toPx() }

    LaunchedEffect(Unit) {
        delay(Motion.delayFor(index))
        progress.animateTo(1f, tween(Motion.LONG, easing = Motion.Easing))
    }

    Box(
        modifier.graphicsLayer {
            alpha = progress.value
            translationY = (1f - progress.value) * offsetPx
        },
    ) { content() }
}
