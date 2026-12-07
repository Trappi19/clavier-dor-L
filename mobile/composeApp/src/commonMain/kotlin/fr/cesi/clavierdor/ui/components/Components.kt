package fr.cesi.clavierdor.ui.components

import androidx.compose.animation.animateColorAsState
import androidx.compose.animation.core.animateFloatAsState
import androidx.compose.animation.core.tween
import androidx.compose.foundation.Canvas
import androidx.compose.foundation.background
import androidx.compose.foundation.border
import androidx.compose.foundation.clickable
import androidx.compose.foundation.interaction.MutableInteractionSource
import androidx.compose.foundation.interaction.collectIsPressedAsState
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.RowScope
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxHeight
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.heightIn
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.text.BasicTextField
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.getValue
import androidx.compose.runtime.remember
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.geometry.Offset
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.SolidColor
import androidx.compose.ui.graphics.StrokeCap
import androidx.compose.ui.graphics.graphicsLayer
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.text.input.VisualTransformation
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.Dp
import androidx.compose.ui.unit.dp
import fr.cesi.clavierdor.ui.theme.Palette
import fr.cesi.clavierdor.ui.theme.Type

/** Trait noir de 1px (horizontal). */
@Composable
fun Hairline(modifier: Modifier = Modifier) {
    Box(modifier.fillMaxWidth().height(1.dp).background(Palette.Black))
}

/** Trait noir de 1px (vertical). */
@Composable
fun VHairline(modifier: Modifier = Modifier) {
    Box(modifier.fillMaxHeight().width(1.dp).background(Palette.Black))
}

/** Flèche ↘ de la DA. */
@Composable
fun Arrow(size: Dp = 18.dp, color: Color = Palette.Black) {
    Canvas(Modifier.size(size)) {
        val w = this.size.width
        val stroke = 1.6.dp.toPx()
        drawLine(color, Offset(w * 0.2f, w * 0.2f), Offset(w * 0.8f, w * 0.8f), stroke, StrokeCap.Square)
        drawLine(color, Offset(w * 0.8f, w * 0.3f), Offset(w * 0.8f, w * 0.8f), stroke, StrokeCap.Square)
        drawLine(color, Offset(w * 0.3f, w * 0.8f), Offset(w * 0.8f, w * 0.8f), stroke, StrokeCap.Square)
    }
}

/** Croix ✕. */
@Composable
fun Cross(size: Dp = 18.dp, color: Color = Palette.Black) {
    Canvas(Modifier.size(size)) {
        val w = this.size.width
        val stroke = 1.6.dp.toPx()
        drawLine(color, Offset(w * 0.2f, w * 0.2f), Offset(w * 0.8f, w * 0.8f), stroke)
        drawLine(color, Offset(w * 0.8f, w * 0.2f), Offset(w * 0.2f, w * 0.8f), stroke)
    }
}

/** Bouton rectangulaire : texte à gauche, flèche à droite. */
@Composable
fun SquareButton(
    text: String,
    onClick: () -> Unit,
    modifier: Modifier = Modifier,
    primary: Boolean = false,
    enabled: Boolean = true,
    loading: Boolean = false,
    trailing: String? = null,
) {
    val interaction = remember { MutableInteractionSource() }
    val pressed by interaction.collectIsPressedAsState()
    // Principal : noir → bleu à l'appui. Secondaire : blanc → noir à l'appui.
    val (bg, fg) = when {
        !enabled -> (if (primary) Palette.Black.copy(alpha = 0.35f) else Palette.White) to
            (if (primary) Palette.White else Palette.Black.copy(alpha = 0.4f))
        primary && pressed -> Palette.Brand to Palette.Black
        primary -> Palette.Black to Palette.White
        pressed -> Palette.Black to Palette.White
        else -> Palette.White to Palette.Black
    }

    val scale by animateFloatAsState(if (pressed && enabled) 0.97f else 1f, tween(Motion.SHORT, easing = Motion.Easing))
    val animatedBg by animateColorAsState(bg, tween(Motion.SHORT))
    val animatedFg by animateColorAsState(fg, tween(Motion.SHORT))

    Row(
        modifier
            .graphicsLayer { scaleX = scale; scaleY = scale }
            .heightIn(min = 56.dp)
            .border(1.dp, if (enabled) Palette.Black else Palette.Black.copy(alpha = 0.35f))
            .background(animatedBg)
            .clickable(enabled = enabled && !loading, interactionSource = interaction, indication = null, onClick = onClick)
            .padding(horizontal = 20.dp),
        verticalAlignment = Alignment.CenterVertically,
        horizontalArrangement = Arrangement.SpaceBetween,
    ) {
        Text(text, style = Type.body(16, androidx.compose.ui.text.font.FontWeight.Medium, animatedFg))
        Spacer(Modifier.width(16.dp))
        when {
            loading -> CircularProgressIndicator(Modifier.size(18.dp), color = animatedFg, strokeWidth = 2.dp)
            trailing != null -> Text(trailing, style = Type.display(14).copy(color = animatedFg))
            else -> Arrow(color = animatedFg)
        }
    }
}

/** Petite étiquette encadrée (ex. "QUESTION 3/20"). */
@Composable
fun Tag(text: String, background: Color = Palette.White, color: Color = Palette.Black) {
    Text(
        text.uppercase(),
        style = Type.label().copy(color = color),
        modifier = Modifier.border(1.dp, Palette.Black).background(background).padding(horizontal = 8.dp, vertical = 4.dp),
    )
}

/** Libellé en capitales espacées. */
@Composable
fun Label(text: String, modifier: Modifier = Modifier) {
    Text(text.uppercase(), style = Type.label(), modifier = modifier)
}

/** Champ de saisie carré. */
@Composable
fun SquareField(
    label: String,
    value: String,
    onValueChange: (String) -> Unit,
    modifier: Modifier = Modifier,
    password: Boolean = false,
    keyboardType: KeyboardType = KeyboardType.Text,
) {
    Column(modifier) {
        Label(label)
        Spacer(Modifier.height(8.dp))
        BasicTextField(
            value = value,
            onValueChange = onValueChange,
            singleLine = true,
            textStyle = Type.body(16),
            cursorBrush = SolidColor(Palette.Black),
            visualTransformation = if (password) PasswordVisualTransformation() else VisualTransformation.None,
            keyboardOptions = KeyboardOptions(keyboardType = if (password) KeyboardType.Password else keyboardType),
            modifier = Modifier.fillMaxWidth(),
            decorationBox = { inner ->
                Box(
                    Modifier.fillMaxWidth().height(56.dp).border(1.dp, Palette.Black).background(Palette.White).padding(horizontal = 16.dp),
                    contentAlignment = Alignment.CenterStart,
                ) { inner() }
            },
        )
    }
}

/** Barre du haut : logo + actions éventuelles (chaque action est une cellule bordée). */
@Composable
fun TopBar(onLogo: (() -> Unit)? = null, actions: @Composable RowScope.() -> Unit = {}) {
    Column(Modifier.fillMaxWidth().background(Palette.White)) {
        Row(Modifier.fillMaxWidth().height(64.dp), verticalAlignment = Alignment.CenterVertically) {
            Row(
                Modifier.weight(1f).fillMaxHeight()
                    .then(if (onLogo != null) Modifier.clickable(onClick = onLogo) else Modifier)
                    .padding(horizontal = 16.dp),
                verticalAlignment = Alignment.CenterVertically,
            ) {
                Text("clavier d'or", style = Type.display(20))
                Text(".", style = Type.display(20).copy(color = Palette.Brand))
            }
            actions()
        }
        Hairline()
    }
}

/** Cellule d'action dans la barre du haut. */
@Composable
fun BarCell(text: String, onClick: () -> Unit, background: Color = Palette.White) {
    Row(Modifier.fillMaxHeight(), verticalAlignment = Alignment.CenterVertically) {
        VHairline()
        Box(
            Modifier.fillMaxHeight().background(background).clickable(onClick = onClick).padding(horizontal = 16.dp),
            contentAlignment = Alignment.Center,
        ) { Text(text, style = Type.body(14, androidx.compose.ui.text.font.FontWeight.Medium), maxLines = 1, overflow = TextOverflow.Ellipsis) }
    }
}

/** Bandeau de message (succès / erreur) façon site. */
@Composable
fun Banner(text: String, error: Boolean = false) {
    Appear(offset = 8.dp) {
    Column {
        Text(
            text,
            style = Type.body(14, androidx.compose.ui.text.font.FontWeight.Medium),
            modifier = Modifier.fillMaxWidth().background(if (error) Palette.Coral else Palette.Lime).padding(horizontal = 16.dp, vertical = 12.dp),
        )
        Hairline()
    }
    }
}

/** Indicateur de chargement plein écran. */
@Composable
fun Loading(modifier: Modifier = Modifier) {
    Box(modifier.fillMaxWidth().padding(48.dp), contentAlignment = Alignment.Center) {
        CircularProgressIndicator(color = Palette.Black, strokeWidth = 2.dp)
    }
}

/** En-tête de section (bandeau "EN COURS · 2"). */
@Composable
fun SectionHeader(text: String, background: Color = Palette.White) {
    Column {
        Label(text, Modifier.fillMaxWidth().background(background).padding(horizontal = 16.dp, vertical = 12.dp))
        Hairline()
    }
}
