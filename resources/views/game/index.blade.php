<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Caldero del Dragón</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Cinzel+Decorative:wght@400;700&family=IM+Fell+English:ital@0;1&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:         #1A0E06;
            --gold:       #C9952A;
            --gold-lt:    #E8C060;
            --ember:      #D95A18;
            --parch:      #E8D5A3;
            --parch-dark: #D4BA7A;
            --parch-bg:   #F0E0B0;
            --parch-text: #5A3E1A;
            --parch-mute: #8A6A3A;
            --parch-bdr:  #C8A848;
            --panel-bdr:  #B89830;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            background-image:
                radial-gradient(ellipse 70% 50% at 50% 100%, rgba(120,50,5,0.35) 0%, transparent 65%),
                radial-gradient(ellipse 40% 30% at 15% 60%, rgba(100,40,5,0.2) 0%, transparent 55%),
                radial-gradient(ellipse 40% 30% at 85% 40%, rgba(90,35,5,0.15) 0%, transparent 55%);
            min-height: 100vh;
            font-family: 'IM Fell English', Georgia, serif;
            color: var(--parch);
            overflow-x: hidden;
            position: relative;
        }

        /* Dust particles */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .particle {
            position: absolute;
            border-radius: 50%;
            animation: floatUp linear infinite;
            opacity: 0;
        }
        @keyframes floatUp {
            0%   { transform: translateY(0) translateX(0); opacity: 0; }
            8%   { opacity: 1; }
            85%  { opacity: 0.4; }
            100% { transform: translateY(-90vh) translateX(var(--dx, 30px)); opacity: 0; }
        }

        /* Page layout */
        .page {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 2rem 3rem;
        }

        /* ── HEADER ── */
        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header-emblem {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 2px solid var(--gold);
            background: radial-gradient(circle at 40% 35%, #2A1A08, #0D0802);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
            box-shadow: 0 0 0 1px rgba(201,149,42,0.3), 0 0 30px rgba(180,80,10,0.3);
            animation: emblemFloat 5s ease-in-out infinite;
            font-size: 2rem;
        }
        @keyframes emblemFloat {
            0%, 100% { transform: translateY(0px); box-shadow: 0 0 0 1px rgba(201,149,42,0.3), 0 0 30px rgba(180,80,10,0.3); }
            50%       { transform: translateY(-5px); box-shadow: 0 0 0 1px rgba(201,149,42,0.5), 0 0 45px rgba(180,80,10,0.5); }
        }

        .header-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: clamp(2rem, 5vw, 3.4rem);
            font-weight: 700;
            letter-spacing: 0.06em;
            background: linear-gradient(180deg, #F0D060 0%, #C9952A 50%, #A87020 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.15;
            margin-bottom: 0.5rem;
        }

        .header-sub {
            font-style: italic;
            color: var(--parch-mute);
            font-size: 1rem;
            letter-spacing: 0.1em;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            max-width: 420px;
            margin: 1rem auto 0;
        }
        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            opacity: 0.6;
        }
        .divider-gem {
            width: 8px;
            height: 8px;
            background: var(--gold);
            transform: rotate(45deg);
            animation: gemShine 2.5s ease-in-out infinite;
        }
        @keyframes gemShine {
            0%, 100% { opacity: 0.7; box-shadow: 0 0 4px var(--gold); }
            50%       { opacity: 1;   box-shadow: 0 0 12px var(--gold-lt); }
        }

        /* ── STATS ── */
        .stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin: 1.8rem 0 2.2rem;
        }
        .stat {
            text-align: center;
        }
        .stat-orb {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: 2px solid var(--gold);
            background: radial-gradient(circle at 35% 30%, #2A1A08, #0D0802);
            box-shadow: 0 0 0 1px rgba(201,149,42,0.2), inset 0 0 15px rgba(150,80,10,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-size: 1.4rem;
            transition: box-shadow 0.3s, border-color 0.3s;
        }
        .stat:hover .stat-orb {
            border-color: var(--gold-lt);
            box-shadow: 0 0 0 1px rgba(201,149,42,0.4), 0 0 20px rgba(201,149,42,0.25);
        }
        .stat-num {
            font-family: 'Cinzel', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--gold-lt);
            line-height: 1;
            margin-bottom: 0.25rem;
        }
        .stat-lbl {
            font-size: 0.6rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--parch-mute);
        }

        /* ── MAIN LAYOUT ── */
        .main {
            display: flex;
            gap: 0;
            align-items: stretch;
            position: relative;
        }

        /* ── PANELS (parchment) ── */
        .panel {
            background: linear-gradient(160deg, #F5E8C0 0%, #EDD898 40%, #E0C878 100%);
            border: 1px solid var(--panel-bdr);
            border-radius: 6px;
            position: relative;
            box-shadow:
                inset 0 0 40px rgba(180,130,30,0.12),
                0 4px 32px rgba(0,0,0,0.6);
        }

        /* Worn texture overlay */
        .panel::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 6px;
            background-image:
                radial-gradient(ellipse 60% 40% at 20% 20%, rgba(255,255,255,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 40% 50% at 80% 80%, rgba(160,100,20,0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .panel-left  { flex: 0 0 340px; }
        .panel-right { flex: 1; min-height: 340px; }

        /* ── CENTRAL ORB ── */
        .central-orb-wrap {
            flex: 0 0 0;
            position: relative;
            width: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }
        .central-orb {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, #F0A040, #C05010 50%, #600800);
            box-shadow:
                0 0 0 2px rgba(200,80,20,0.4),
                0 0 20px rgba(200,80,20,0.7),
                0 0 50px rgba(150,40,5,0.4);
            animation: orbPulse 3s ease-in-out infinite;
        }
        @keyframes orbPulse {
            0%, 100% { box-shadow: 0 0 0 2px rgba(200,80,20,0.4), 0 0 20px rgba(200,80,20,0.7), 0 0 50px rgba(150,40,5,0.4); }
            50%       { box-shadow: 0 0 0 3px rgba(220,100,30,0.6), 0 0 30px rgba(220,100,30,0.9), 0 0 70px rgba(180,60,10,0.6); }
        }

        /* Side dashes flanking the orb */
        .central-orb-wrap::before,
        .central-orb-wrap::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 40px;
            background: linear-gradient(to bottom, transparent, rgba(200,80,20,0.5), transparent);
        }
        .central-orb-wrap::before { top: calc(50% - 80px); }
        .central-orb-wrap::after  { bottom: calc(50% - 80px); }

        /* ── PANEL HEADER ── */
        .panel-head {
            padding: 1.1rem 1.4rem 0.85rem;
            border-bottom: 1px solid rgba(180,140,40,0.4);
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .panel-head-icon {
            font-size: 1.1rem;
        }
        .panel-head-title {
            font-family: 'Cinzel', serif;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--parch-text);
        }
        .panel-head-badge {
            margin-left: auto;
            font-family: 'Cinzel', serif;
            font-size: 0.58rem;
            letter-spacing: 0.14em;
            color: var(--ember);
            background: rgba(217,90,24,0.12);
            border: 1px solid rgba(217,90,24,0.35);
            padding: 2px 8px;
            border-radius: 2px;
        }

        /* ── FORM ── */
        .panel-body { padding: 1.25rem 1.4rem; }

        .field { margin-bottom: 1rem; }
        .field-label {
            display: block;
            font-family: 'Cinzel', serif;
            font-size: 0.6rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--parch-mute);
            margin-bottom: 0.35rem;
        }

        .field-select,
        .field-input {
            width: 100%;
            background: rgba(255,255,255,0.5);
            border: 1px solid var(--parch-bdr);
            color: var(--parch-text);
            font-family: 'IM Fell English', serif;
            font-size: 0.9rem;
            padding: 0.45rem 0.8rem;
            border-radius: 3px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
        }
        .field-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%238A6A3A'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 10px;
            padding-right: 2rem;
        }
        .field-select:focus,
        .field-input:focus {
            border-color: var(--gold);
            background: rgba(255,255,255,0.65);
            box-shadow: 0 0 0 2px rgba(201,149,42,0.18);
        }
        .field-select option      { background: #F5E8C0; color: var(--parch-text); }
        .field-select optgroup    { color: var(--ember); font-style: normal; font-weight: bold; }

        /* Checkboxes */
        .checks { display: flex; flex-direction: column; gap: 0.35rem; }
        .check-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }
        .check-row input[type="checkbox"] {
            width: 14px; height: 14px;
            accent-color: var(--ember);
            cursor: pointer;
            flex-shrink: 0;
        }
        .check-row span { font-size: 0.85rem; color: var(--parch-text); }

        /* param blocks */
        .param-block          { display: none; }
        .param-block.visible  { display: block; }

        /* ── SUBMIT BUTTON ── */
        .btn-cast {
            width: 100%;
            background: linear-gradient(135deg, #C04010 0%, #E06020 45%, #D05018 100%);
            border: 1px solid #FF7030;
            color: #FFF8E8;
            font-family: 'Cinzel', serif;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            padding: 0.72rem 1rem;
            border-radius: 3px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform 0.15s, box-shadow 0.25s;
            margin-top: 0.25rem;
        }
        .btn-cast::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,220,160,0.18) 50%, transparent 100%);
            transform: translateX(-120%);
            transition: transform 0.45s ease;
        }
        .btn-cast:hover::after { transform: translateX(120%); }
        .btn-cast:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 20px rgba(220,80,20,0.55), 0 4px 16px rgba(0,0,0,0.3);
        }
        .btn-cast:active { transform: translateY(0); }

        /* ── RESULTS ── */
        .result-body {
            padding: 0;
            min-height: 300px;
        }

        .result-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3.5rem 2rem;
            text-align: center;
            gap: 0.9rem;
            min-height: 300px;
        }
        .result-empty-icon {
            font-size: 3rem;
            opacity: 0.4;
            animation: idleBreath 5s ease-in-out infinite;
        }
        @keyframes idleBreath {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50%       { opacity: 0.5; transform: scale(1.05); }
        }
        .result-empty-msg {
            font-style: italic;
            font-size: 0.95rem;
            color: var(--parch-mute);
            letter-spacing: 0.05em;
        }
        .result-empty-hint {
            font-size: 0.8rem;
            color: #A8906A;
            max-width: 380px;
            line-height: 1.7;
        }
        .result-empty-hint strong { color: var(--parch-text); font-weight: normal; }

        .result-rows { padding: 0.25rem 0; }
        .result-row {
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            padding: 0.6rem 1.4rem;
            border-bottom: 1px solid rgba(180,140,40,0.25);
            font-size: 0.88rem;
            line-height: 1.55;
            transition: background 0.15s;
        }
        .result-row:last-child { border-bottom: none; }
        .result-row:hover { background: rgba(180,130,30,0.1); }
        .result-row:nth-child(even) { background: rgba(0,0,0,0.04); }
        .result-row:nth-child(even):hover { background: rgba(180,130,30,0.1); }
        .result-bullet { color: var(--ember); font-size: 0.55rem; margin-top: 0.45rem; flex-shrink: 0; }
        .result-text   { color: var(--parch-text); font-family: 'IM Fell English', serif; }

        .result-error {
            margin: 1.25rem 1.4rem;
            padding: 0.8rem 1rem;
            background: rgba(180,30,10,0.1);
            border: 1px solid rgba(180,30,10,0.35);
            border-radius: 3px;
            color: #8B2510;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }
        .result-none {
            padding: 2.5rem 1.4rem;
            text-align: center;
            color: var(--parch-mute);
            font-style: italic;
            font-size: 0.9rem;
        }
        .result-none code {
            background: rgba(0,0,0,0.08);
            padding: 1px 5px;
            border-radius: 2px;
            font-style: normal;
            color: var(--parch-text);
        }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            margin-top: 2.5rem;
            font-size: 0.7rem;
            color: rgba(200,150,40,0.35);
            letter-spacing: 0.18em;
        }

        /* Scrollbar inside result panel */
        .panel-right ::-webkit-scrollbar { width: 4px; }
        .panel-right ::-webkit-scrollbar-track { background: rgba(180,140,40,0.1); }
        .panel-right ::-webkit-scrollbar-thumb { background: var(--parch-bdr); border-radius: 2px; }
    </style>
</head>
<body>

<!-- Floating dust particles -->
<div class="particles" id="particles"></div>

<div class="page">

    <!-- HEADER -->
    <header class="header">
        <div class="header-emblem">🐉</div>
        <h1 class="header-title">El Caldero del Dragón</h1>
        <p class="header-sub">Consulta los registros arcanos del reino</p>
        <div class="divider">
            <div class="divider-line"></div>
            <div class="divider-gem"></div>
            <div class="divider-line"></div>
        </div>
    </header>

    <!-- STATS -->
    <div class="stats">
        <div class="stat">
            <div class="stat-orb">🧙</div>
            <div class="stat-num">{{ count($characters) }}</div>
            <div class="stat-lbl">Personajes</div>
        </div>
        <div class="stat">
            <div class="stat-orb">📜</div>
            <div class="stat-num">{{ count($missions) }}</div>
            <div class="stat-lbl">Misiones</div>
        </div>
        <div class="stat">
            <div class="stat-orb">💀</div>
            <div class="stat-num">{{ count($enemies) }}</div>
            <div class="stat-lbl">Enemigos</div>
        </div>
    </div>

    <!-- MAIN PANELS -->
    <div class="main">

        <!-- LEFT: FORM -->
        <div class="panel panel-left">
            <div class="panel-head">
                <span class="panel-head-icon">📋</span>
                <h2 class="panel-head-title">Conjurar una Consulta</h2>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('game.query') }}">
                    @csrf

                    <div class="field">
                        <label class="field-label" for="queryType">Tipo de consulta</label>
                        <select name="query_type" id="queryType" class="field-select" onchange="syncParams()">
                            <option value="">— Selecciona —</option>
                            <optgroup label="Listados">
                                <option value="list_characters" @selected(($type??'')==='list_characters')>Listar personajes</option>
                                <option value="list_missions"   @selected(($type??'')==='list_missions')>Listar misiones</option>
                                <option value="list_enemies"    @selected(($type??'')==='list_enemies')>Listar enemigos</option>
                                <option value="same_level"      @selected(($type??'')==='same_level')>Mismo nivel</option>
                            </optgroup>
                            <optgroup label="Misiones">
                                <option value="can_accept"             @selected(($type??'')==='can_accept')>¿Puede aceptar misión?</option>
                                <option value="has_requirement"        @selected(($type??'')==='has_requirement')>¿Tiene objeto requerido?</option>
                                <option value="meets_all_requirements" @selected(($type??'')==='meets_all_requirements')>¿Cumple todos los req.?</option>
                                <option value="available_missions"     @selected(($type??'')==='available_missions')>Misiones disponibles</option>
                                <option value="generate_report"        @selected(($type??'')==='generate_report')>Reporte narrativo</option>
                            </optgroup>
                            <optgroup label="Combate">
                                <option value="individual_attack" @selected(($type??'')==='individual_attack')>Ataque individual</option>
                                <option value="group_attack"      @selected(($type??'')==='group_attack')>Ataque grupal</option>
                            </optgroup>
                            <optgroup label="Estadísticas">
                                <option value="xp_accumulated" @selected(($type??'')==='xp_accumulated')>XP acumulada</option>
                                <option value="total_damage"    @selected(($type??'')==='total_damage')>Daño total del personaje</option>
                                <option value="is_expert"       @selected(($type??'')==='is_expert')>¿Es experto?</option>
                                <option value="merge_team"      @selected(($type??'')==='merge_team')>Fusionar equipos</option>
                            </optgroup>
                        </select>
                    </div>

                    {{-- Personaje único --}}
                    <div id="p-character" class="param-block field">
                        <label class="field-label">Personaje</label>
                        <select name="character" class="field-select">
                            @foreach($characters as $c)
                                <option value="{{ $c }}" @selected(request('character')===$c)>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Personaje 1 --}}
                    <div id="p-character1" class="param-block field">
                        <label class="field-label">Personaje 1</label>
                        <select name="character1" class="field-select">
                            @foreach($characters as $c)
                                <option value="{{ $c }}" @selected(request('character1')===$c)>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Personaje 2 --}}
                    <div id="p-character2" class="param-block field">
                        <label class="field-label">Personaje 2</label>
                        <select name="character2" class="field-select">
                            @foreach($characters as $c)
                                <option value="{{ $c }}" @selected(request('character2')===$c)>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Múltiples personajes --}}
                    <div id="p-characters" class="param-block field">
                        <label class="field-label">Personajes (elige 1 o más)</label>
                        <div class="checks">
                            @foreach($characters as $c)
                                <label class="check-row">
                                    <input type="checkbox" name="characters[]" value="{{ $c }}"
                                           @checked(in_array($c, request('characters', [])))>
                                    <span>{{ $c }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Misión --}}
                    <div id="p-mission" class="param-block field">
                        <label class="field-label">Misión</label>
                        <select name="mission" class="field-select">
                            @foreach($missions as $m)
                                <option value="{{ $m }}" @selected(request('mission')===$m)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Enemigo --}}
                    <div id="p-enemy" class="param-block field">
                        <label class="field-label">Enemigo</label>
                        <select name="enemy" class="field-select">
                            @foreach($enemies as $e)
                                <option value="{{ $e }}" @selected(request('enemy')===$e)>{{ $e }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Objeto --}}
                    <div id="p-item" class="param-block field">
                        <label class="field-label">Objeto</label>
                        <select name="item" class="field-select">
                            @foreach($items as $i)
                                <option value="{{ $i }}" @selected(request('item')===$i)>{{ $i }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Número de misiones --}}
                    <div id="p-count" class="param-block field">
                        <label class="field-label">Número de misiones</label>
                        <input type="number" name="missions_count" class="field-input"
                               min="0" max="30" value="{{ request('missions_count', 5) }}">
                    </div>

                    <button type="submit" class="btn-cast">🔥 &nbsp;Registrar Jugada</button>
                </form>
            </div>
        </div>

        <!-- Central glowing orb -->
        <div class="central-orb-wrap">
            <div class="central-orb"></div>
        </div>

        <!-- RIGHT: RESULTS -->
        <div class="panel panel-right">
            <div class="panel-head">
                <span class="panel-head-icon">📖</span>
                <h2 class="panel-head-title">Visión del Oráculo</h2>
                @isset($type)
                    <span class="panel-head-badge">{{ $type }}</span>
                @endisset
            </div>
            <div class="result-body">
                @if(isset($error))
                    <div class="result-error">⚠ {{ $error }}</div>

                @elseif(isset($results))
                    @if(empty($results))
                        <div class="result-none">
                            Sin resultados. Verifica que <code>swipl</code> esté en el PATH y los parámetros sean correctos.
                        </div>
                    @else
                        <div class="result-rows">
                            @foreach($results as $line)
                                <div class="result-row">
                                    <span class="result-bullet">◆</span>
                                    <span class="result-text">{{ $line }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                @else
                    <div class="result-empty">
                        <div class="result-empty-icon">🐉</div>
                        <p class="result-empty-msg">El caldero aguarda tu primera jugada.</p>
                        <p class="result-empty-hint">Elige un tipo de consulta a la izquierda y pulsa <strong>"Registrar Jugada"</strong> para invocar una respuesta.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <footer class="footer">✦ Forjado con SWI-Prolog &amp; Laravel ✦</footer>
</div>

<script>
    const PARAM_MAP = {
        'can_accept':             ['p-character', 'p-mission'],
        'has_requirement':        ['p-character', 'p-item'],
        'meets_all_requirements': ['p-character', 'p-mission'],
        'available_missions':     ['p-character'],
        'generate_report':        ['p-characters', 'p-mission'],
        'individual_attack':      ['p-character', 'p-enemy'],
        'group_attack':           ['p-characters', 'p-enemy'],
        'xp_accumulated':         ['p-count'],
        'total_damage':           ['p-character'],
        'is_expert':              ['p-character'],
        'merge_team':             ['p-character1', 'p-character2'],
    };

    function syncParams() {
        document.querySelectorAll('.param-block').forEach(el => el.classList.remove('visible'));
        const needed = PARAM_MAP[document.getElementById('queryType').value] || [];
        needed.forEach(id => document.getElementById(id)?.classList.add('visible'));
    }

    document.addEventListener('DOMContentLoaded', function() {
        syncParams();

        // Spawn floating dust particles
        var field = document.getElementById('particles');
        for (var i = 0; i < 24; i++) {
            var p = document.createElement('div');
            p.className = 'particle';
            var size = 1.5 + Math.random() * 2.5;
            var colors = ['rgba(220,160,40,0.7)', 'rgba(200,100,20,0.6)', 'rgba(240,200,80,0.5)'];
            var color = colors[Math.floor(Math.random() * colors.length)];
            p.style.cssText = [
                'left:' + (Math.random() * 100) + '%',
                'bottom:' + (Math.random() * 30) + '%',
                'width:' + size + 'px',
                'height:' + size + 'px',
                'background:' + color,
                'animation-duration:' + (8 + Math.random() * 14) + 's',
                'animation-delay:-' + (Math.random() * 15) + 's',
                '--dx:' + ((Math.random() - 0.5) * 80) + 'px'
            ].join(';');
            field.appendChild(p);
        }
    });
</script>
</body>
</html>