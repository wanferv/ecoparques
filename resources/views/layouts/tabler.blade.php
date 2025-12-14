<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Panel de Administración')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <meta name="theme-color" content="#2fb344">

    <link href="https://unpkg.com/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --nav-h: 70px;
            --primary-color: #2fb344;
            --primary-light: #e8f5e9;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        /* Navbar Styling */
        .navbar {
            min-height: var(--nav-h);
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            padding: 0.5rem 1rem;
        }

        .navbar-brand-text {
            font-weight: 700;
            font-size: 1.35rem;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        /* Top Menu Items */
        .navbar-nav .nav-link {
            color: var(--text-muted);
            font-weight: 500;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            margin: 0 4px;
            display: flex;
            align-items: center;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-color);
            background-color: var(--primary-light);
            transform: translateY(-1px);
        }

        .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
            background-color: var(--primary-light);
            font-weight: 600;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .menu-icon-big {
            font-size: 1.4rem;
            margin-right: 8px;
            stroke-width: 1.5;
        }

        /* Submenu Panel (Desktop) */
        #submenuPanel {
            position: fixed;
            left: 0;
            right: 0;
            top: var(--nav-h);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            display: none;
            z-index: 1030;
            padding-bottom: 1.5rem;
        }

        #submenuPanel .submenu-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
        }

        #submenuPanel .submenu-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid transparent;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            text-decoration: none;
            color: var(--text-main);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #submenuPanel .submenu-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-color);
            background: #ffffff;
        }

        #submenuPanel .submenu-item i {
            font-size: 1.6rem;
            color: #94a3b8;
            transition: color 0.2s;
            background: #f1f5f9;
            padding: 8px;
            border-radius: 8px;
        }

        #submenuPanel .submenu-item:hover i {
            color: #ffffff;
            background: var(--primary-color);
        }

        #submenuPanel .submenu-title {
            font-weight: 600;
            font-size: 0.95rem;
        }

        /* User Menu Dropdown Styling */
        .user-menu {
            position: relative;
        }

        .user-menu .dropdown-menu {
            position: absolute !important;
            top: 100% !important;
            right: 0 !important;
            left: auto !important;
            transform: none !important;
            
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            padding: 0.5rem;
            min-width: 220px;
            margin-top: 0.5rem !important;
            background: #ffffff;
            z-index: 1050;
        }
        
        .user-menu .dropdown-item {
            padding: 0.7rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            color: var(--text-main);
            display: flex;
            align-items: center;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .user-menu .dropdown-item i {
            font-size: 1.2rem;
            opacity: 0.7;
            margin-right: 10px;
        }

        .user-menu .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary-color);
            transform: translateX(3px);
        }
        
        .user-menu .dropdown-item.text-danger:hover {
            background-color: #fee2e2;
            color: #dc2626;
        }
        
        .user-menu .dropdown-divider {
            margin: 0.5rem 0;
            border-top: 1px solid var(--border-color);
        }

        /* Mobile Improvements */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #ffffff;
                padding: 1rem;
                border-top: 1px solid var(--border-color);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                max-height: calc(100vh - var(--nav-h));
                overflow-y: auto;
            }

            .dropdown-toggle::after {
                transition: transform 0.2s;
                margin-left: auto; /* Push caret to the right */
            }
            
            .dropdown-toggle[aria-expanded="true"]::after {
                transform: rotate(180deg);
            }

            #topMenus .nav-item {
                margin-bottom: 0.5rem;
            }

            #topMenus .nav-link {
                padding: 0.8rem 1rem;
                border: 1px solid transparent;
            }

            #topMenus .nav-link:hover {
                background-color: #f8fafc;
                border-color: var(--border-color);
            }

            .dropdown-menu {
                border: none;
                background: #f8fafc;
                border-radius: 12px;
                margin-top: 0.5rem;
                padding: 0.5rem;
                box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
            }

            .dropdown-item {
                padding: 0.8rem 1rem;
                border-radius: 8px;
                color: var(--text-muted);
                font-weight: 500;
            }

            .dropdown-item:hover, .dropdown-item:active {
                background-color: #ffffff;
                color: var(--primary-color);
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            }
            
            /* Hide desktop panel on mobile */
            #submenuPanel { display: none !important; }
        }

        /* Desktop specific */
        @media (min-width: 992px) {
            /* User Menu & Top Menu Hover Support */
            .user-menu:hover .dropdown-menu,
            #topMenus .nav-item.dropdown:hover .dropdown-menu {
                display: block;
                animation: fadeIn 0.2s ease-in-out;
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== ESTILOS DEL PANEL DE ACCESIBILIDAD ===== */
        .accessibility-panel {
            position: fixed;
            top: 0;
            right: -420px;
            width: 400px;
            height: 100%;
            background-color: #fff;
            box-shadow: -4px 0 20px rgba(0,0,0,0.15);
            z-index: 1050;
            transition: right 0.4s ease-in-out;
            display: flex;
            flex-direction: column;
        }

        .accessibility-panel.show {
            right: 0;
        }

        .accessibility-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .accessibility-panel-header h5 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .accessibility-panel-header i {
            font-size: 1.5rem;
        }

        .accessibility-panel-header .btn-close {
            filter: brightness(0) invert(1);
            opacity: 0.8;
        }

        .accessibility-panel-header .btn-close:hover {
            opacity: 1;
        }

        .accessibility-panel-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex-grow: 1;
            background-color: #f8f9fa;
        }

        .accessibility-section {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            width: 100%;
            box-sizing: border-box;
        }

        .accessibility-section-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .accessibility-section-title i {
            font-size: 1.5rem;
            color: #667eea;
            flex-shrink: 0;
        }

        .accessibility-section-description {
            font-size: 0.875rem;
            color: #718096;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .accessibility-control-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            width: 100%;
        }

        .accessibility-btn {
            background-color: white;
            border: 2px solid #667eea;
            color: #667eea;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s;
            flex: 1;
            min-width: 0;
            white-space: nowrap;
        }

        .accessibility-btn:hover {
            background-color: #667eea;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
        }

        .accessibility-btn:active {
            transform: translateY(0);
        }

        .accessibility-btn-primary {
            background-color: #667eea;
            color: white;
        }

        .accessibility-btn-primary:hover {
            background-color: #5568d3;
        }

        .font-size-indicator {
            font-size: 1.15rem;
            font-weight: 700;
            color: #667eea;
            min-width: 70px;
            text-align: center;
            flex-shrink: 0;
        }

        .accessibility-btn-reset {
            background-color: #667eea;
            border: 2px solid #667eea;
            color: white;
            padding: 0.7rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            transition: all 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        .accessibility-btn-reset:hover {
            background-color: #5568d3;
            border-color: #5568d3;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
        }

        .accessibility-btn-reset:active {
            transform: translateY(0);
        }

        .accessibility-btn-danger {
            background-color: white;
            border: 2px solid #e53e3e;
            color: #e53e3e;
        }

        .accessibility-btn-danger:hover {
            background-color: #e53e3e;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(229, 62, 62, 0.3);
        }

        .accessibility-btn-danger:active {
            transform: translateY(0);
        }

        .accessibility-toggle-switch {
            position: relative;
            display: inline-block;
            width: 56px;
            height: 32px;
            flex-shrink: 0;
        }

        .accessibility-toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .accessibility-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e0;
            transition: .3s;
            border-radius: 32px;
        }

        .accessibility-slider:before {
            position: absolute;
            content: "";
            height: 24px;
            width: 24px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .accessibility-toggle-switch input:checked + .accessibility-slider {
            background-color: #667eea;
        }

        .accessibility-toggle-switch input:focus + .accessibility-slider {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .accessibility-toggle-switch input:checked + .accessibility-slider:before {
            transform: translateX(24px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .accessibility-panel {
                width: 100%;
                right: -100%;
            }
            
            .accessibility-btn {
                font-size: 0.85rem;
                padding: 0.5rem 0.75rem;
            }
            
            .font-size-indicator {
                font-size: 1rem;
                min-width: 60px;
            }
            
            .accessibility-section {
                padding: 1rem;
            }
        }

        @media (max-width: 400px) {
            .accessibility-panel-body {
                padding: 1rem;
            }
            
            .accessibility-btn {
                font-size: 0.8rem;
                padding: 0.5rem 0.5rem;
                gap: 0.25rem;
            }
            
            .accessibility-btn i {
                font-size: 0.9rem;
            }
        }
        /* ===== FIN ESTILOS DEL PANEL DE ACCESIBILIDAD ===== */

        /* Top Menu Dropdown Styling */
        @media (min-width: 992px) {
            #topMenus .nav-item {
                position: relative;
            }

            #topMenus .dropdown-menu {
                position: absolute !important;
                top: 100% !important;
                left: 0 !important;
                transform: none !important;
                z-index: 1050;
                
                border: none;
                border-radius: 12px;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
                padding: 0.5rem;
                min-width: 220px;
                margin-top: 0;
                background: #ffffff;
            }
        }

        #topMenus .dropdown-item {
            padding: 0.7rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            color: var(--text-main);
            display: flex;
            align-items: center;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        #topMenus .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary-color);
            transform: translateX(3px);
        }

        #topMenus .dropdown-item i {
            font-size: 1.2rem;
            opacity: 0.7;
            margin-right: 10px;
        }

        /* User Menu Dropdown Styling */
        .profile-card-gradient { background: linear-gradient(135deg, #2fb344 0%, #1e7e34 100%); }
        .profile-avatar-lg { width: 112px; height: 112px; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 8px 32px rgba(0,0,0,0.18); object-fit: cover; margin-top: -64px; background: #fff; }
        .profile-badge { font-size: .78rem; padding: 5px 16px; border-radius: 9999px; font-weight: 600; letter-spacing: .05em; }
    </style>
</head>
@yield('scripts')
<body>
<div class="page">
    <header class="navbar navbar-expand-md d-print-none">
        <div class="container-xl">
            <a class="navbar-brand" href="/">
                <span class="navbar-brand-text">{{ env('APP_NAME') }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                    aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar-menu">
            <!-- Botón de cierre solo visible en móvil -->
            <button type="button" class="btn-close d-lg-none ms-auto mb-2" aria-label="Cerrar menú" id="btn-close-navbar-menu" style="position: absolute; right: 1rem; top: 1rem; z-index: 1051;"></button>
               {{--  <div class="navbar-nav ">
                    <a class="nav-link" href="#" onclick="abrirModalPerfil(event)">
                        <span class="nav-link-icon"><i class="ti ti-user-circle"></i></span>
                        <span class="nav-link-title">Perfil</span>
                    </a>
                </div> --}}
                <ul id="topMenus" class="navbar-nav ">
                    </ul>
            </div>
            {{-- ---------------------------------------------------- --}}
             <div class="navbar-nav flex-row order-md-last">
                <div class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-expanded="false">
                        @php
                            $user = Auth::user();
                            $defaultAvatar = 'https://api.dicebear.com/8.x/initials/svg?seed=' . urlencode($user ? $user->name : 'Invitado');
                            
                            if ($user && $user->avatar) {
                                if (str_starts_with($user->avatar, 'http://') || str_starts_with($user->avatar, 'https://')) {
                                    $avatarUrl = $user->avatar;
                                } else {
                                    $avatarPath = str_replace('/storage/', '', $user->avatar);
                                    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($avatarPath)) {
                                        $avatarUrl = asset($user->avatar);
                                    } else {
                                        $avatarUrl = $defaultAvatar;
                                    }
                                }
                            } else {
                                $avatarUrl = $defaultAvatar;
                            }
                            
                            $roles = $user ? $user->getRoleNames()->implode(', ') : 'Invitado';
                        @endphp
                        <span class="avatar avatar-sm" style="background-image: url('{{ $avatarUrl }}')"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div id="user-name" class="fw-semibold">{{ $user ? $user->name : 'Usuario' }}</div>
                            <div id="user-email" class="mt-1 small text-muted">{{ $roles }}</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="#" onclick="abrirModalPerfil(event)">
                            <i class="ti ti-user me-2"></i>
                            Mi Perfil
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="ti ti-settings me-2"></i>
                            Configuración
                        </a>
                        <a class="dropdown-item" href="#" onclick="toggleAccessibilityPanel(event)">
                            <i class="ti ti-accessible me-2"></i>
                            Accesibilidad
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); cerrarSesion();">
                            <i class="ti ti-logout me-2"></i>
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
            {{-- ---------------------------------------------------- --}}
        </div>
    </header>
    <div id="submenuPanel" role="region" aria-label="Submenú">
        <div class="submenu-inner" id="submenuInner"></div>
    </div>
    <main class="page-wrapper">
        <div class="container-xl mt-4">
            @yield('content')
        </div>
    </main>

    {{-- Panel de Accesibilidad --}}
    <div id="accessibility-panel" class="accessibility-panel">
        <div class="accessibility-panel-header">
            <h5><i class="ti ti-accessible"></i> Opciones de Accesibilidad</h5>
            <button onclick="toggleAccessibilityPanel()" class="btn-close" aria-label="Cerrar"></button>
        </div>
        <div class="accessibility-panel-body">
            
            <!-- Alto Contraste -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-contrast"></i>
                    <span>Alto Contraste</span>
                </div>
                <div class="accessibility-section-description">
                    Activa colores de alto contraste para mejorar la visibilidad del texto
                </div>
                <label class="accessibility-toggle-switch">
                    <input type="checkbox" id="high-contrast">
                    <span class="accessibility-slider"></span>
                </label>
            </div>

            <!-- Tamaño de Fuente -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-text-resize"></i>
                    <span>Tamaño de Fuente</span>
                </div>
                <div class="accessibility-section-description">
                    Ajusta el tamaño del texto para facilitar la lectura
                </div>
                <div class="accessibility-control-actions">
                    <button id="decrease-font" class="accessibility-btn">
                        <i class="ti ti-minus"></i> Reducir
                    </button>
                    <span id="font-size-indicator" class="font-size-indicator">100%</span>
                    <button id="increase-font" class="accessibility-btn">
                        <i class="ti ti-plus"></i> Aumentar
                    </button>
                </div>
                <button id="reset-font" class="accessibility-btn-reset mt-3">
                    <i class="ti ti-refresh"></i> Restablecer
                </button>
            </div>

            <!-- Lectura en Voz Alta -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-volume"></i>
                    <span>Lectura en Voz Alta</span>
                </div>
                <div class="accessibility-section-description">
                    Lee el contenido de la página en voz alta
                </div>
                <button id="start-speech" class="accessibility-btn-primary accessibility-btn">
                    <i class="ti ti-player-play"></i> Iniciar
                </button>
            </div>

            <!-- Voz a Texto -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-microphone"></i>
                    <span>Voz a Texto (STT)</span>
                </div>
                <div class="accessibility-section-description">
                    Usa tu voz para buscar y navegar por el sistema
                </div>
                <button id="activate-microphone" class="accessibility-btn-primary accessibility-btn">
                    <i class="ti ti-microphone"></i> Activar Micrófono
                </button>
            </div>

            <!-- Atajos de Teclado -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-keyboard"></i>
                    <span>Atajos de Teclado</span>
                </div>
                <div class="accessibility-section-description">
                    Accede rápidamente a funciones mediante el teclado
                </div>
                <button id="show-shortcuts" class="accessibility-btn-primary accessibility-btn">
                    <i class="ti ti-help"></i> Ver Lista de Atajos
                </button>
            </div>

            <!-- Escala de Grises -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-brightness-down"></i>
                    <span>Escala de Grises</span>
                </div>
                <div class="accessibility-section-description">
                    Convierte todos los colores a escala de grises
                </div>
                <label class="accessibility-toggle-switch">
                    <input type="checkbox" id="grayscale">
                    <span class="accessibility-slider"></span>
                </label>
            </div>

            <!-- Contraste Negativo -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-circle-half"></i>
                    <span>Contraste Negativo</span>
                </div>
                <div class="accessibility-section-description">
                    Invierte los colores de la pantalla
                </div>
                <label class="accessibility-toggle-switch">
                    <input type="checkbox" id="negative-contrast">
                    <span class="accessibility-slider"></span>
                </label>
            </div>

            <!-- Fondo Claro -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-sun"></i>
                    <span>Fondo Claro</span>
                </div>
                <div class="accessibility-section-description">
                    Activa un fondo claro para mejor lectura
                </div>
                <label class="accessibility-toggle-switch">
                    <input type="checkbox" id="light-background">
                    <span class="accessibility-slider"></span>
                </label>
            </div>

            <!-- Subrayar Enlaces -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-link"></i>
                    <span>Subrayar Enlaces</span>
                </div>
                <div class="accessibility-section-description">
                    Subraya todos los enlaces para identificarlos fácilmente
                </div>
                <label class="accessibility-toggle-switch">
                    <input type="checkbox" id="links-underline">
                    <span class="accessibility-slider"></span>
                </label>
            </div>

            <!-- Fuente Legible -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-typography"></i>
                    <span>Fuente Legible</span>
                </div>
                <div class="accessibility-section-description">
                    Cambia a una fuente más legible (Arial)
                </div>
                <label class="accessibility-toggle-switch">
                    <input type="checkbox" id="readable-font">
                    <span class="accessibility-slider"></span>
                </label>
            </div>

            <!-- Restablecer Configuración -->
            <div class="accessibility-section">
                <div class="accessibility-section-title">
                    <i class="ti ti-refresh"></i>
                    <span>Restablecer Configuración</span>
                </div>
                <div class="accessibility-section-description">
                    Volver a la configuración predeterminada
                </div>
                <button id="reset-accessibility" class="accessibility-btn-danger accessibility-btn">
                    <i class="ti ti-refresh"></i> Restablecer Todo
                </button>
            </div>

        </div>
    </div>

    <div class="modal fade" id="modalPerfil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:430px;">
            <div class="modal-content border-0 shadow-lg" id="perfilModalContent"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/@tabler/core@latest/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>


    // Prevenir navegación hacia atrás después del logout
    window.addEventListener('load', function() {
        if (performance.navigation.type === 2) { // 2 = navegación hacia atrás
            if (!getToken()) {
                window.location.href = '{{ route("login") }}';
            }
        }
    });

    // Cerrar menú móvil al hacer clic en la X
    $(document).on('click', '#btn-close-navbar-menu', function(){
        $('.navbar-collapse').collapse('hide');
    });   

    function getToken() {return localStorage.getItem('sanctum_token'); }
    
    // ===== MÓDULO DE ACCESIBILIDAD =====
    document.addEventListener('DOMContentLoaded', function() {
        const body = document.body;
        const accessibilitySettings = {
            fontSize: 1,
            grayscale: false,
            highContrast: false,
            negativeContrast: false,
            lightBackground: false,
            linksUnderline: false,
            readableFont: false
        };

        const controls = {
            increaseFont: document.getElementById('increase-font'),
            decreaseFont: document.getElementById('decrease-font'),
            resetFont: document.getElementById('reset-font'),
            fontIndicator: document.getElementById('font-size-indicator'),
            grayscale: document.getElementById('grayscale'),
            highContrast: document.getElementById('high-contrast'),
            negativeContrast: document.getElementById('negative-contrast'),
            lightBackground: document.getElementById('light-background'),
            linksUnderline: document.getElementById('links-underline'),
            readableFont: document.getElementById('readable-font'),
            reset: document.getElementById('reset-accessibility'),
            startSpeech: document.getElementById('start-speech'),
            activateMicrophone: document.getElementById('activate-microphone'),
            showShortcuts: document.getElementById('show-shortcuts')
        };

        function saveSettings() {
            localStorage.setItem('accessibilitySettings', JSON.stringify(accessibilitySettings));
        }

        function updateFontIndicator() {
            const percentage = Math.round(accessibilitySettings.fontSize * 100);
            controls.fontIndicator.textContent = `${percentage}%`;
        }

        function applySettings() {
            // Tamaño de fuente
            body.style.fontSize = `${accessibilitySettings.fontSize}rem`;
            updateFontIndicator();

            // Filtros de color
            let filter = '';
            if (accessibilitySettings.grayscale) filter += 'grayscale(100%) ';
            if (accessibilitySettings.highContrast) filter += 'contrast(175%) ';
            if (accessibilitySettings.negativeContrast) filter += 'invert(100%) ';
            body.style.filter = filter.trim();

            // Fondo claro
            body.style.backgroundColor = accessibilitySettings.lightBackground ? '#f8f9fa' : '';

            // Subrayar enlaces
            const links = document.querySelectorAll('a');
            links.forEach(link => {
                link.style.textDecoration = accessibilitySettings.linksUnderline ? 'underline' : '';
            });

            // Fuente legible
            body.style.fontFamily = accessibilitySettings.readableFont ? 'Arial, sans-serif' : '';
            
            updateControlsState();
        }

        function updateControlsState() {
            controls.grayscale.checked = accessibilitySettings.grayscale;
            controls.highContrast.checked = accessibilitySettings.highContrast;
            controls.negativeContrast.checked = accessibilitySettings.negativeContrast;
            controls.lightBackground.checked = accessibilitySettings.lightBackground;
            controls.linksUnderline.checked = accessibilitySettings.linksUnderline;
            controls.readableFont.checked = accessibilitySettings.readableFont;
        }

        function resetSettings() {
            Swal.fire({
                title: '¿Restablecer configuración?',
                text: 'Se restaurarán todos los ajustes de accesibilidad',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, restablecer',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#667eea'
            }).then((result) => {
                if (result.isConfirmed) {
                    const defaultSettings = {
                        fontSize: 1,
                        grayscale: false,
                        highContrast: false,
                        negativeContrast: false,
                        lightBackground: false,
                        linksUnderline: false,
                        readableFont: false
                    };
                    Object.assign(accessibilitySettings, defaultSettings);
                    applySettings();
                    saveSettings();
                    Swal.fire({
                        title: '¡Restablecido!',
                        text: 'La configuración ha sido restaurada',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }

        function loadSettings() {
            const savedSettings = JSON.parse(localStorage.getItem('accessibilitySettings'));
            if (savedSettings) {
                Object.assign(accessibilitySettings, savedSettings);
            }
            applySettings();
        }

        // Aumentar fuente
        controls.increaseFont.addEventListener('click', () => {
            accessibilitySettings.fontSize = Math.min(1.5, accessibilitySettings.fontSize + 0.1);
            applySettings();
            saveSettings();
        });

        // Disminuir fuente
        controls.decreaseFont.addEventListener('click', () => {
            accessibilitySettings.fontSize = Math.max(0.8, accessibilitySettings.fontSize - 0.1);
            applySettings();
            saveSettings();
        });

        // Restablecer solo fuente
        controls.resetFont.addEventListener('click', () => {
            accessibilitySettings.fontSize = 1;
            applySettings();
            saveSettings();
        });

        // Toggles
        ['grayscale', 'highContrast', 'negativeContrast', 'lightBackground', 'linksUnderline', 'readableFont'].forEach(key => {
            controls[key].addEventListener('change', (e) => {
                accessibilitySettings[key] = e.target.checked;
                applySettings();
                saveSettings();
            });
        });

        // Restablecer todo
        controls.reset.addEventListener('click', resetSettings);

        // Lectura en voz alta
        let isSpeaking = false;
        controls.startSpeech.addEventListener('click', () => {
            if ('speechSynthesis' in window) {
                if (isSpeaking) {
                    // Detener la lectura
                    window.speechSynthesis.cancel();
                    isSpeaking = false;
                    controls.startSpeech.innerHTML = '<i class="ti ti-player-play"></i> Iniciar';
                    Swal.fire({
                        title: 'Lectura detenida',
                        text: 'La lectura en voz alta ha sido detenida',
                        icon: 'info',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    // Iniciar la lectura
                    const text = document.body.innerText;
                    const utterance = new SpeechSynthesisUtterance(text);
                    utterance.lang = 'es-ES';
                    
                    // Evento cuando termina la lectura
                    utterance.onend = () => {
                        isSpeaking = false;
                        controls.startSpeech.innerHTML = '<i class="ti ti-player-play"></i> Iniciar';
                    };
                    
                    window.speechSynthesis.speak(utterance);
                    isSpeaking = true;
                    controls.startSpeech.innerHTML = '<i class="ti ti-player-stop"></i> Detener';
                    
                    Swal.fire({
                        title: 'Lectura iniciada',
                        text: 'El contenido se está leyendo en voz alta',
                        icon: 'info',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            } else {
                Swal.fire('No disponible', 'Tu navegador no soporta lectura en voz alta', 'error');
            }
        });

        // Voz a texto
        controls.activateMicrophone.addEventListener('click', () => {
            Swal.fire({
                title: 'Función en desarrollo',
                text: 'La función de voz a texto estará disponible próximamente',
                icon: 'info'
            });
        });

        // Atajos de teclado
        controls.showShortcuts.addEventListener('click', () => {
            Swal.fire({
                title: 'Atajos de Teclado',
                html: `
                    <div style="text-align: left; padding: 1rem;">
                        <p><strong>Alt + A:</strong> Abrir panel de accesibilidad</p>
                        <p><strong>Alt + +:</strong> Aumentar tamaño de texto</p>
                        <p><strong>Alt + -:</strong> Reducir tamaño de texto</p>
                        <p><strong>Alt + C:</strong> Alto contraste</p>
                        <p><strong>Esc:</strong> Cerrar panel de accesibilidad</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#667eea'
            });
        });

        // Atajos de teclado globales
        document.addEventListener('keydown', (e) => {
            if (e.altKey) {
                if (e.key === 'a' || e.key === 'A') {
                    e.preventDefault();
                    toggleAccessibilityPanel();
                } else if (e.key === '+') {
                    e.preventDefault();
                    controls.increaseFont.click();
                } else if (e.key === '-') {
                    e.preventDefault();
                    controls.decreaseFont.click();
                } else if (e.key === 'c' || e.key === 'C') {
                    e.preventDefault();
                    controls.highContrast.click();
                }
            } else if (e.key === 'Escape') {
                const panel = document.getElementById('accessibility-panel');
                if (panel.classList.contains('show')) {
                    toggleAccessibilityPanel();
                }
            }
        });

        loadSettings();
    });

    function toggleAccessibilityPanel(event) {
        if (event) event.preventDefault();
        document.getElementById('accessibility-panel').classList.toggle('show');
    }
    // ===== FIN MÓDULO DE ACCESIBILIDAD =====

    // Función mejorada para cerrar sesión
    function cerrarSesion() {
        Swal.fire({
            title: '¿Cerrar sesión?',
            text: 'Se cerrará completamente tu sesión en el sistema',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, cerrar sesión',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                // Limpiar almacenamiento local y sesión
                localStorage.clear();
                sessionStorage.clear();

                // Limpiar todas las cookies
                document.cookie.split(';').forEach(cookie => {
                    const name = cookie.split('=')[0].trim();
                    document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                });

                // Limpiar token de Sanctum si existe
                if (getToken()) {
                    // Hacer una llamada a la API para invalidar el token
                    $.ajax({
                        url: '{{ config("app.api_url") }}/logout',
                        method: 'POST',
                        headers: { 'Authorization': 'Bearer ' + getToken() },
                        complete: function() {
                            // Continuar con el proceso de logout independientemente de la respuesta
                            finalizarLogout();
                        }
                    });
                } else {
                    finalizarLogout();
                }
            }
        });
    }

    function finalizarLogout() {
        // Crear y enviar formulario de logout
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("logout") }}';
        
        // Agregar token CSRF
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Enviar formulario
        document.body.appendChild(form);
        form.submit();
    }
    
    


     // Mostrar avatar del usuario en el menú superior
      let user = JSON.parse(localStorage.getItem('user'));
      if(user && user.name){
          // Puedes usar una imagen o iniciales
          let avatarUrl = user.avatar || 'https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent(user.name);
          $('#user-avatar').html(`<img src="${avatarUrl}" alt="Avatar" style="width:32px;height:32px;border-radius:50%;">`);
          $('#user-name').text(user.name);
          $('#user-email').text(user.email);
      }


       $(document).on('click', '#logout-btn', function(e){
            e.preventDefault();
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = '/apilogin';
        });

        //_______________________________________________________________________



        /* ===== Menú dinámico + panel superpuesto ===== */
        const isDesktop = () => window.matchMedia('(min-width: 992px)').matches;
        const menuMap = new Map(); // key -> children

        // Toggle confiable en móvil
        document.addEventListener('click', (e)=>{
            const t = e.target.closest('#topMenus .dropdown-toggle');
            if(!t) return;
            if(!isDesktop()){
            e.preventDefault();
            const dd = bootstrap.Dropdown.getOrCreateInstance(t);
            dd.toggle();
            }
        });

        // Cerrar otros dropdowns al abrir uno (móvil)
        document.getElementById('topMenus')?.addEventListener('show.bs.dropdown', (ev)=>{
            if(isDesktop()) return;
            document.querySelectorAll('#topMenus .dropdown.show')
            .forEach(d => { if(d!==ev.target){ bootstrap.Dropdown.getOrCreateInstance(d.querySelector('.dropdown-toggle')).hide(); }});
        });


        function renderTopMenu(items){
        const currentPath = window.location.pathname;
        let idx = 0;

        const render = (arr)=>arr.map(item=>{
            const hasChildren = Array.isArray(item.children)&&item.children.length>0;
            const isActive = item.route && currentPath.startsWith(item.route);
            const hasActiveChild = hasChildren && item.children.some(c => c.route && currentPath.startsWith(c.route));

            if (hasChildren){
            const key = 'm'+(++idx);
            menuMap.set(key, { label:item.label, children:item.children });

            // Dropdown para móvil (Bootstrap), pero en desktop usamos panel
            const childs = item.children.map(c=>{
                const href=c.route||'#';
                return `<a class="dropdown-item" href="${href}">${c.icon?`<i class="${c.icon} me-2"></i>`:''}${c.label}</a>`;
            }).join('');

            return `
                <li class="nav-item dropdown" data-menukey="${key}">
                <a class="nav-link dropdown-toggle ${hasActiveChild?'active':''}"
                    href="#" ${/* dropdown solo útil en móvil */''}
                    data-bs-toggle="dropdown" role="button" aria-expanded="false" 
                    data-bs-auto-close="outside"
                    data-bs-display="static"
                    title="${item.label}">
                    ${item.icon?`<span class="nav-link-icon"><i class="${item.icon} menu-icon-big"></i></span>`:''}
                    <span class="nav-link-title">${item.label}</span>
                </a>
                <div class="dropdown-menu">${childs}</div>
                </li>`;
            } else {
            const href=item.route||'#';
            return `
                <li class="nav-item">
                <a class="nav-link ${isActive?'active':''}" href="${href}" title="${item.label}">
                    ${item.icon?`<span class="nav-link-icon"><i class="${item.icon} menu-icon-big"></i></span>`:''}
                    <span class="nav-link-title">${item.label}</span>
                </a>
                </li>`;
            }
        }).join('');

        return render(items||[]);
        }

        function cargarTopMenus(){
            const menus = @json($topMenuItems ?? null);
            // Solo usar la inyección del servidor si trae datos reales
            if(menus && Array.isArray(menus) && menus.length > 0){
                $('#topMenus').html(renderTopMenu(menus));
                // attachSubmenuPanelHandlers(); // Desactivado: Usamos dropdowns nativos
                return;
            }

            $.ajax({
                url:'/api/menus',
                headers:{ 'Authorization':'Bearer '+getToken() }
            }).done(menus=>{
                $('#topMenus').html(renderTopMenu(menus));

                // Eventos para panel superpuesto (solo desktop)
                // attachSubmenuPanelHandlers(); // Desactivado: Usamos dropdowns nativos
            }).fail(()=>{
                // Si falla la API y no hay menú, redirigir al login solo si es crítico
                // window.location.href = '/login';
                console.error("Error cargando menús");
            });
        }

        function buildPanelContent(key){
        const data = menuMap.get(key); if(!data) return '';
        return data.children.map(c=>{
            const href = c.route || '#';
            return `
            <a class="submenu-item" href="${href}">
                ${c.icon?`<i class="${c.icon}"></i>`:''}
                <span class="submenu-title">${c.label}</span>
            </a>`;
        }).join('');
        }

        let panelTimer=null;
        function showPanelFor(key){
        if(!isDesktop()) return; // en móvil no usamos panel
        clearTimeout(panelTimer);
        const html = buildPanelContent(key);
        if(!html){ hidePanel(); return; }
        $('#submenuInner').html(html);
        $('#submenuPanel').stop(true,true).fadeIn(100);
        }
        function hidePanel(withDelay=true){
        clearTimeout(panelTimer);
        const doHide = ()=> $('#submenuPanel').stop(true,true).fadeOut(120);
        if(withDelay) panelTimer = setTimeout(doHide, 150);
        else doHide();
        }

        function attachSubmenuPanelHandlers(){
        // Mostrar panel al pasar por encima del ítem con hijos
        $('#topMenus [data-menukey]').each(function(){
            const $li = $(this); const key = $li.data('menukey');

            // Desktop: hover/focus muestran panel
            $li.on('mouseenter focusin', ()=>{ if(isDesktop()) showPanelFor(key); });
            $li.on('mouseleave', ()=>{ if(isDesktop()) hidePanel(true); });

            // En desktop, evitar que el click abra dropdown nativo
            $li.find('> .nav-link').on('click', function(e){
            if(isDesktop()){ e.preventDefault(); showPanelFor(key); }
            // en móvil, no prevenimos: funciona dropdown nativo
            });
        });

        // Mantener abierto si el mouse entra al panel
        $('#submenuPanel').on('mouseenter', ()=> clearTimeout(panelTimer));
        $('#submenuPanel').on('mouseleave', ()=> hidePanel(true));

        // Ocultar al hacer scroll o click fuera
        document.addEventListener('scroll', ()=>{ if(isDesktop()) hidePanel(false); }, { passive:true });
        document.addEventListener('click', (e)=>{
            if(!isDesktop()) return;
            const insideNav = e.target.closest('#navbar-menu');
            const insidePanel = e.target.closest('#submenuPanel');
            if(!insideNav && !insidePanel) hidePanel(false);
        });

        // Al abrir el menú móvil (collapsible), ocultar panel si estuviera visible
        const navbarCollapse = document.getElementById('navbar-menu');
        navbarCollapse?.addEventListener('show.bs.collapse', ()=> hidePanel(false));
        navbarCollapse?.addEventListener('hide.bs.collapse', ()=> hidePanel(false));
        }

        $(function(){ 
            cargarTopMenus(); 

            $(document).on('click', '#btn-logout-icon', function(e){
            e.preventDefault();
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: 'Se cerrará tu sesión actual.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'Cancelar'
            }).then(r=>{
                if(r.isConfirmed){
                try{ localStorage.clear(); sessionStorage.clear(); }catch(e){}
                window.location.href = '/apilogin';
                }
            });
            });

        });


   
    //_______________________________________________________________________
    //     PERFIL
    //_______________________________________________________________________
            function abrirModalPerfil(e){
                    if(e) e.preventDefault();
                    $.ajax({
                        url:'/api/perfil',
                        headers:{ 'Authorization':'Bearer '+getToken() }
                    }).done(user=>{
                        const html = `
                        <div class="profile-card-gradient rounded-top-3 position-relative pb-0 pt-4 text-center">
                        <button onclick="cerrarSesion()" class="btn btn-link text-white position-absolute end-0 top-0 mt-2 me-3 px-1 py-0" style="font-size:1.2rem" title="Cerrar sesión">
                            <i class="ti ti-logout"></i>
                        </button>
                        <div class="d-flex flex-column align-items-center">
                            <img src="${user.avatar || 'https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent(user.name)}"
                                alt="Avatar" class="profile-avatar-lg shadow" onclick="abrirInputAvatar()" title="Cambiar foto de perfil" style="cursor:pointer;">
                            <input type="file" id="inputAvatar" class="d-none" accept="image/*">
                        </div>
                        <h3 class="mt-2 mb-1 text-white fw-bold">${user.name}</h3>
                        <div class="text-white mb-1">${user.email}</div>
                        <div class="text-white-50 small mb-2">Última conexión: <span class="fw-semibold">${user.last_login || '-'}</span></div>
                        <div class="mb-2">
                            <span class="profile-badge ${user.estado === 'activo' ? 'bg-green' : 'bg-danger'} text-white">${user.estado}</span>
                        </div>
                        </div>
                        <div class="bg-white rounded-bottom-3 py-4 px-4 text-center shadow-sm">
                        <div class="profile-stats d-flex justify-content-around mb-3">
                            <div class="stat"><div class="fs-3 fw-bold">${user.reservas ?? 0}</div><div class="text-muted small">Reservas</div></div>
                            <div class="stat"><div class="fs-3 fw-bold">${user.comentarios ?? 0}</div><div class="text-muted small">Comentarios</div></div>
                            <div class="stat"><div class="fs-3 fw-bold">${user.intentos_fallidos ?? 0}</div><div class="text-muted small">Fallos</div></div>
                        </div>
                        <button onclick="abrirEditarPerfil()" class="btn btn-primary rounded-pill px-4 mt-2">
                            <i class="ti ti-edit"></i> Editar perfil
                        </button>
                        </div>`;
                        $('#perfilModalContent').html(html);
                        new bootstrap.Modal(document.getElementById('modalPerfil')).show();
                    });
            }

            function abrirInputAvatar(){ $('#inputAvatar').click(); }

            $(document).on('change','#inputAvatar', function(){
                const file=this.files[0]; if(!file) return;
                const fd=new FormData(); fd.append('avatar', file);
                $.ajax({
                    url:'/api/perfil/avatar', method:'POST',
                    headers:{ 'Authorization':'Bearer '+getToken() },
                    processData:false, contentType:false, data:fd
                }).done(()=>{ Swal.fire('¡Foto actualizada!','', 'success'); abrirModalPerfil(); })
                    .fail(()=>{ Swal.fire('Error','No se pudo actualizar la foto.','error'); });
            });

            function abrirEditarPerfil(){
                    $.ajax({
                        url:'/api/perfil',
                        headers:{ 'Authorization':'Bearer '+getToken() }
                    }).done(user=>{
                        const html = `
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title"><i class="ti ti-user-edit"></i> Editar perfil</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="formEditarPerfil">
                            <div class="modal-body">
                            <div class="text-center mb-3">
                                <img src="${user.avatar || 'https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent(user.name)}" class="profile-avatar-lg mb-2">
                            </div>
                            <div class="mb-3"><label class="form-label">Nombre</label>
                                <input type="text" class="form-control" name="name" value="${user.name}" required></div>
                            <div class="mb-3"><label class="form-label">Correo</label>
                                <input type="email" class="form-control" name="email" value="${user.email}" required></div>
                            <hr>
                            <div class="mb-2 fw-bold">Cambiar contraseña <small class="text-muted fw-normal">(Opcional)</small></div>
                            <div class="mb-3"><label class="form-label">Nueva contraseña</label>
                                <input type="password" class="form-control" name="password" autocomplete="new-password" minlength="8"></div>
                            <div class="mb-3"><label class="form-label">Confirmar nueva contraseña</label>
                                <input type="password" class="form-control" name="password_confirmation" autocomplete="new-password" minlength="8"></div>
                            <div id="editarPerfilAlert" class="alert d-none"></div>
                            </div>
                            <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" onclick="abrirModalPerfil()">Cancelar</button>
                            <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i> Guardar cambios</button>
                            </div>
                        </form>`;
                        $('#perfilModalContent').html(html);
                    });
            }


            $(document).on('submit','#formEditarPerfil', function(e){
                e.preventDefault();
                const $f=$(this);
                const data={
                    name:$f.find('[name="name"]').val(),
                    email:$f.find('[name="email"]').val(),
                    password:$f.find('[name="password"]').val(),
                    password_confirmation:$f.find('[name="password_confirmation"]').val(),
                };
                let call;
                if(data.password && data.password.length>=8){
                    call=$.ajax({
                    url:'/api/perfil', method:'PUT', headers:{'Authorization':'Bearer '+getToken()},
                    contentType:'application/json', data:JSON.stringify({name:data.name,email:data.email})
                    }).then(()=>$.ajax({
                    url:'/api/perfil/password', method:'PUT', headers:{'Authorization':'Bearer '+getToken()},
                    contentType:'application/json', data:JSON.stringify({password:data.password,password_confirmation:data.password_confirmation})
                    }));
                }else{
                    call=$.ajax({
                    url:'/api/perfil', method:'PUT', headers:{'Authorization':'Bearer '+getToken()},
                    contentType:'application/json', data:JSON.stringify({name:data.name,email:data.email})
                    });
                }
                call.then(()=>{ Swal.fire('¡Perfil actualizado!','','success'); abrirModalPerfil(); })
                    .catch(xhr=>{ const msg=xhr.responseJSON?.message||'Error'; $('#editarPerfilAlert').removeClass('d-none').addClass('alert-danger').text(msg); });
            });

    //_______________________________________________________________________
    
             const API_URLXX = '{{ config("app.api_url") }}';
            function cargarEcoparques(selectorId,permisorequerido) {
                $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + getToken() },
                    url: `${API_URLXX}/get_ecoparque_relacion_user`,             
                    data: {
                            permisorequerido: permisorequerido
                        },
                    type: 'GET',
                    success: function(res) {
                        const $selector = $(selectorId);
                        $selector.empty();
                        if (res.length > 0) {
                            $selector.append('<option value="">Seleccione un Ecoparque</option>');
                            res.forEach(item => {
                                $selector.append(new Option(item.name, item.id));
                            });
                        } else {
                            $selector.append('<option value="">No tiene permisos</option>').prop('disabled', true);
                        }
                    }
                });
            }
    
    
    //_______________________________________________________________________




</script>

@yield('js')
</body>
</html>