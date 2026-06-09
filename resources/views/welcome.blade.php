<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Llegadas Tarde</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --negro: #0f0f0f;
            --gris-oscuro: #1e1e1e;
            --gris-medio: #3a3a3a;
            --gris-claro: #8a8a8a;
            --gris-linea: #d4d4d4;
            --blanco: #f9f9f9;
            --azul: #2e7fcf;
            --azul-claro: #4fa0e8;
            --azul-suave: #e8f2fb;
            --rojo: #e03a3a;
            --rojo-suave: #fceaea;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Barlow', sans-serif;
            background-color: var(--blanco);
            color: var(--negro);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── HEADER ── */
        header {
            background-color: var(--negro);
            border-bottom: 3px solid var(--azul);
            padding: 0;
        }

        .header-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 1.4rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: var(--azul);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-text h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.03em;
            line-height: 1.1;
        }

        .brand-text p {
            font-size: 0.78rem;
            color: var(--gris-claro);
            font-weight: 300;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .btn-admin {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--azul);
            color: #fff;
            font-family: 'Barlow', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            padding: 0.6rem 1.3rem;
            border-radius: 4px;
            text-decoration: none;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .btn-admin:hover { background: var(--azul-claro); }

        /* ── BREADCRUMB ── */
        .breadcrumb {
            background: #f0f0f0;
            border-bottom: 1px solid var(--gris-linea);
            padding: 0.55rem 2rem;
        }

        .breadcrumb-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            color: var(--gris-claro);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .breadcrumb-inner span { color: var(--azul); }

        /* ── HERO STRIP ── */
        .hero {
            background: var(--gris-oscuro);
            padding: 2.5rem 2rem;
        }

        .hero-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
        }

        .hero h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.02em;
            line-height: 1.1;
        }

        .hero h2 span { color: var(--azul-claro); }

        .hero-date {
            font-size: 0.8rem;
            color: var(--gris-claro);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            text-align: right;
            flex-shrink: 0;
        }

        /* ── MAIN ── */
        main {
            flex-grow: 1;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            padding: 2.5rem 2rem 3rem;
        }

        .section-label {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--gris-claro);
            margin-bottom: 1.5rem;
        }

        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--gris-linea);
        }

        /* ── STAT GRID ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--gris-linea);
            border: 1px solid var(--gris-linea);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: #ffffff;
            padding: 1.8rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            position: relative;
            transition: background 0.15s;
        }

        .stat-card:hover { background: #fafafa; }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon.blue  { background: var(--azul-suave); }
        .stat-icon.red   { background: var(--rojo-suave); }
        .stat-icon.gray  { background: #f0f0f0; }

        .stat-accent {
            width: 3px;
            height: 100%;
            position: absolute;
            left: 0;
            top: 0;
        }

        .stat-accent.blue  { background: var(--azul); }
        .stat-accent.red   { background: var(--rojo); }
        .stat-accent.gray  { background: var(--gris-claro); }

        .stat-value {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.01em;
        }

        .stat-value.blue  { color: var(--azul); }
        .stat-value.red   { color: var(--rojo); }
        .stat-value.gray  { color: var(--gris-medio); }

        .stat-label {
            font-size: 0.78rem;
            color: var(--gris-claro);
            font-weight: 400;
            letter-spacing: 0.03em;
            line-height: 1.3;
        }

        /* ── ROLES ── */
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--gris-linea);
            border: 1px solid var(--gris-linea);
            border-radius: 6px;
            overflow: hidden;
        }

        .role-card {
            background: #fff;
            padding: 1.2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .role-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .role-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--gris-claro);
        }

        .role-name {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--negro);
        }

        /* ── FOOTER ── */
        footer {
            background: var(--negro);
            border-top: 1px solid #2a2a2a;
            padding: 1.5rem 2rem;
        }

        .footer-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .footer-copy {
            font-size: 0.75rem;
            color: #555;
            letter-spacing: 0.04em;
        }

        .footer-copy span { color: var(--azul); font-weight: 500; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .stat-grid    { grid-template-columns: repeat(2, 1fr); }
            .roles-grid   { grid-template-columns: 1fr; }
            .hero-inner   { flex-direction: column; align-items: flex-start; }
            .hero-date    { text-align: left; }
            .footer-inner { flex-direction: column; align-items: flex-start; }
        }

        @media (max-width: 480px) {
            .stat-grid  { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="header-inner">
            <div class="header-brand">
                <div class="brand-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <h1>I.E. Felipe de Restrepo</h1>
                    <p>Control de Llegadas Tarde</p>
                </div>
            </div>
            <a href="{{ route('moonshine.login') }}" class="btn-admin">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                Panel Administrativo
            </a>
        </div>
    </header>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <div class="breadcrumb-inner">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            </svg>
            Inicio &nbsp;/&nbsp; <span>Resumen General</span>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-inner">
            <h2>Resumen de <span>Llegadas</span><br>Escolares</h2>
            <div class="hero-date">
                <div>Año lectivo {{ date('Y') }}</div>
                <div style="margin-top:4px; color:#555; font-size:0.7rem;">Actualizado en tiempo real</div>
            </div>
        </div>
    </div>

    <!-- MAIN -->
    <main>
        <div class="section-label">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <rect x="2" y="3" width="20" height="14" rx="2"/>
                <path d="M8 21h8M12 17v4"/>
            </svg>
            Indicadores Principales
        </div>

        <!-- STAT GRID -->
        <div class="stat-grid">

            <!-- Total estudiantes -->
            <div class="stat-card">
                <div class="stat-accent blue"></div>
                <div class="stat-top">
                    <div>
                        <div class="stat-value blue">{{ $stats['total_estudiantes'] }}</div>
                        <div class="stat-label">Estudiantes<br>Registrados</div>
                    </div>
                    <div class="stat-icon blue">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2e7fcf" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tardanzas hoy -->
            <div class="stat-card">
                <div class="stat-accent red"></div>
                <div class="stat-top">
                    <div>
                        <div class="stat-value red">{{ $stats['tardanzas_hoy'] }}</div>
                        <div class="stat-label">Tardanzas<br>Hoy</div>
                    </div>
                    <div class="stat-icon red">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#e03a3a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tardanzas este mes -->
            <div class="stat-card">
                <div class="stat-accent blue"></div>
                <div class="stat-top">
                    <div>
                        <div class="stat-value blue">{{ $stats['tardanzas_mes'] }}</div>
                        <div class="stat-label">Tardanzas<br>Este Mes</div>
                    </div>
                    <div class="stat-icon blue">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2e7fcf" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tardanzas año -->
            <div class="stat-card">
                <div class="stat-accent gray"></div>
                <div class="stat-top">
                    <div>
                        <div class="stat-value gray">{{ $stats['tardanzas_anio'] }}</div>
                        <div class="stat-label">Tardanzas<br>Año {{ date('Y') }}</div>
                    </div>
                    <div class="stat-icon gray">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3a3a3a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Con excusa -->
            <div class="stat-card">
                <div class="stat-accent blue"></div>
                <div class="stat-top">
                    <div>
                        <div class="stat-value blue">{{ $stats['con_excusa'] }}</div>
                        <div class="stat-label">Tardanzas<br>Con Excusa</div>
                    </div>
                    <div class="stat-icon blue">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2e7fcf" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Sin excusa -->
            <div class="stat-card">
                <div class="stat-accent red"></div>
                <div class="stat-top">
                    <div>
                        <div class="stat-value red">{{ $stats['sin_excusa'] }}</div>
                        <div class="stat-label">Tardanzas<br>Sin Excusa</div>
                    </div>
                    <div class="stat-icon red">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#e03a3a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        <!-- ROLES -->
        <div class="section-label">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            Acceso por Rol
        </div>

        <div class="roles-grid">

            <div class="role-card">
                <div class="role-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1e1e1e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div>
                    <div class="role-label">Rol</div>
                    <div class="role-name">Administrador</div>
                </div>
            </div>

            <div class="role-card">
                <div class="role-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1e1e1e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div>
                    <div class="role-label">Rol</div>
                    <div class="role-name">Coordinador</div>
                </div>
            </div>

            <div class="role-card">
                <div class="role-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1e1e1e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                </div>
                <div>
                    <div class="role-label">Rol</div>
                    <div class="role-name">Docente</div>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <div class="footer-copy">
                &copy; {{ date('Y') }} &nbsp;<span>I.E. Felipe de Restrepo</span> &nbsp;&mdash;&nbsp; Sistema de Control Escolar
            </div>
            <div style="font-size:0.7rem; color:#444; letter-spacing:0.05em;">
                Desarrollado con Laravel + MoonShine
            </div>
        </div>
    </footer>

</body>
</html>