package fr.cesi.clavierdor.ui.theme

import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.lightColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.runtime.staticCompositionLocalOf
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.TextStyle
import androidx.compose.ui.text.font.FontFamily
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.sp
import fr.cesi.clavierdor.resources.Res
import fr.cesi.clavierdor.resources.inter_medium
import fr.cesi.clavierdor.resources.inter_regular
import fr.cesi.clavierdor.resources.inter_semibold
import fr.cesi.clavierdor.resources.unbounded_medium
import fr.cesi.clavierdor.resources.unbounded_semibold
import org.jetbrains.compose.resources.Font

/** Palette de la DA du site : noir / blanc + aplats de couleur. */
object Palette {
    val Black = Color(0xFF000000)
    val White = Color(0xFFFFFFFF)
    val Brand = Color(0xFF3B72F0)
    val Lime = Color(0xFFA3E05F)
    val Coral = Color(0xFFFF6B6B)
    val Sky = Color(0xFF5CC8F5)
    val Sun = Color(0xFFFFD23F)
    val Paper = Color(0xFFF4F4F0)
    val Silver = Color(0xFFD9D9D4)
    val Muted = Color(0x99000000)
}

/** "#3B72F0" → Color */
fun hexColor(hex: String): Color {
    val value = hex.removePrefix("#").toLong(16)
    return Color(0xFF000000 or value)
}

class AppFonts(val display: FontFamily, val body: FontFamily)

val LocalFonts = staticCompositionLocalOf<AppFonts> { error("Polices non chargées") }

object Type {
    @Composable
    fun display(size: Int) = TextStyle(
        fontFamily = LocalFonts.current.display,
        fontWeight = FontWeight.Medium,
        fontSize = size.sp,
        lineHeight = (size * 1.15).sp,
        color = Palette.Black,
    )

    @Composable
    fun body(size: Int = 16, weight: FontWeight = FontWeight.Normal, color: Color = Palette.Black) = TextStyle(
        fontFamily = LocalFonts.current.body,
        fontWeight = weight,
        fontSize = size.sp,
        lineHeight = (size * 1.4).sp,
        color = color,
    )

    @Composable
    fun label() = TextStyle(
        fontFamily = LocalFonts.current.body,
        fontWeight = FontWeight.Medium,
        fontSize = 11.sp,
        letterSpacing = 1.6.sp,
        color = Palette.Black,
    )
}

@Composable
fun ClavierTheme(content: @Composable () -> Unit) {
    val fonts = AppFonts(
        display = FontFamily(
            Font(Res.font.unbounded_medium, FontWeight.Medium),
            Font(Res.font.unbounded_semibold, FontWeight.SemiBold),
        ),
        body = FontFamily(
            Font(Res.font.inter_regular, FontWeight.Normal),
            Font(Res.font.inter_medium, FontWeight.Medium),
            Font(Res.font.inter_semibold, FontWeight.SemiBold),
        ),
    )

    androidx.compose.runtime.CompositionLocalProvider(LocalFonts provides fonts) {
        MaterialTheme(
            colorScheme = lightColorScheme(
                primary = Palette.Black,
                onPrimary = Palette.White,
                background = Palette.White,
                surface = Palette.White,
                onSurface = Palette.Black,
            ),
            content = content,
        )
    }
}
