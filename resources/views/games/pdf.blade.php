<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Clavier d'Or · {{ $game->player_name }}</title>
    <style>
        @page { margin: 28px 32px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #000; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #000; padding: 8px 10px; vertical-align: top; text-align: left; }
        th { font-size: 8px; font-weight: normal; text-transform: uppercase; letter-spacing: 1.5px; background: #f4f4f0; }
        .brand { background: #3b72f0; padding: 22px 20px; border: 1px solid #000; }
        .brand .logo { font-size: 22px; font-weight: bold; }
        .brand .sub { margin-top: 4px; font-size: 11px; }
        .label { font-size: 8px; text-transform: uppercase; letter-spacing: 1.5px; }
        .value { font-size: 13px; font-weight: bold; margin-top: 4px; }
        .total { background: #ffd23f; text-align: center; }
        .total .value { font-size: 40px; margin-top: 2px; }
        .num { text-align: right; white-space: nowrap; }
        .swatch { display: inline-block; width: 10px; height: 10px; border: 1px solid #000; margin-right: 6px; }
        .section { margin-top: 22px; font-size: 8px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: bold;
                   border: 1px solid #000; border-bottom: none; padding: 8px 10px; }
        .ok { background: #a3e05f; }
        .ko { background: #ff6b6b; }
        .skip { background: #f4f4f0; }
        .muted { color: #555; }
        .footer { margin-top: 18px; font-size: 8px; color: #555; }
        .page-break { page-break-before: always; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
    <div class="brand">
        <div class="logo">clavier d'or.</div>
        <div class="sub">Résultats de la partie</div>
    </div>

    <table>
        <tr>
            <td style="width: 26%"><div class="label">Joueur</div><div class="value">{{ $game->player_name }}</div></td>
            <td style="width: 26%"><div class="label">Rôle</div><div class="value">{{ $game->role?->name ?? 'Aucun' }}</div></td>
            <td style="width: 26%"><div class="label">Terminée le</div><div class="value">{{ $game->finished_at->format('d/m/Y à H:i') }}</div></td>
            <td class="total" rowspan="2"><div class="label">Score total</div><div class="value">{{ $game->total_score }}</div><div class="label">points</div></td>
        </tr>
        <tr>
            <td colspan="3" class="muted">
                Compte : {{ $game->user->name }} · 5 thèmes de 20 questions · bonne réponse +1, boss +2 · 100 points de base hors bonus et malus de rôle.
            </td>
        </tr>
    </table>

    <div class="section">Score par thème</div>
    <table>
        <thead>
            <tr><th>Thème</th><th class="num">Bonnes réponses</th><th class="num">Boss réussis</th><th class="num">Actions de rôle</th><th class="num">Points</th></tr>
        </thead>
        <tbody>
            @foreach ($themes as $theme)
                @php($rows = $answers->get($theme->position, collect()))
                <tr>
                    <td><span class="swatch" style="background: {{ $theme->color() }}"></span>{{ $theme->name }}</td>
                    <td class="num">{{ $rows->where('is_correct', true)->count() }}/20</td>
                    <td class="num">{{ $rows->where('is_boss', true)->where('is_correct', true)->count() }}/3</td>
                    <td class="num">{{ $rows->where('action', 'skip')->count() + $rows->whereIn('question_type', ['difficile', 'secours', 'cache'])->count() }}</td>
                    <td class="num"><strong>{{ $game->theme_scores[$theme->position - 1] }}</strong></td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4"><strong>Total</strong></td>
                <td class="num"><strong>{{ $game->total_score }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p class="footer">Le détail des réponses figure dans les pages suivantes.</p>

    @foreach ($themes as $theme)
        @php($rows = $answers->get($theme->position, collect()))
        <div @class(['section', 'page-break' => $loop->first]) style="background: {{ $theme->color() }}">
            {{ $theme->position }}/5 · {{ $theme->name }} · {{ $game->theme_scores[$theme->position - 1] }} points
        </div>
        <table>
            <thead>
                <tr><th style="width: 5%">N°</th><th>Question</th><th style="width: 22%">Réponse donnée</th><th style="width: 22%">Bonne réponse</th><th class="num" style="width: 7%">Pts</th></tr>
            </thead>
            <tbody>
                @foreach ($rows as $answer)
                    @php($q = $answer->question)
                    <tr>
                        <td>{{ $answer->question_number }}@if ($answer->is_boss)<br><span class="muted">boss</span>@endif</td>
                        <td>
                            {{ $q->text }}
                            @if ($answer->question_type !== 'normal')
                                <br><span class="muted">{{ ['difficile' => 'Question DevOps', 'secours' => 'Multi Langage', 'cache' => 'Question rejouée (Cache)'][$answer->question_type] }}</span>
                            @endif
                        </td>
                        @if ($answer->action === 'skip')
                            <td class="skip">Question passée (rôle)</td>
                        @elseif ($answer->action === 'debug')
                            <td class="skip">Passée (debug)</td>
                        @else
                            <td @class(['ok' => $answer->is_correct, 'ko' => ! $answer->is_correct])>{{ $q->choices()[$answer->chosen_choice] ?? '—' }}</td>
                        @endif
                        <td>{{ $q->choices()[$q->correct_choice] }}</td>
                        <td class="num">{{ $answer->points > 0 ? '+' : '' }}{{ $answer->points }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>
