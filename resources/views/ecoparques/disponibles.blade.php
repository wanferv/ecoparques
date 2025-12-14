@extends('layouts.public')

@section('title', 'Ecoparques Disponibles')

@section('content')
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #a1d4ff 0%, #0066cc 80%, #004080 100%);

        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 0px;
        }

        .login-box {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
            width: 100%;
            display: flex;
            overflow: hidden;
        }

        .login-left {
            background-size: cover;
            flex: 1;
            padding: 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .login-left h1 {
            font-size: 2.0rem;
            font-weight: bold;
            margin-bottom: 20px;
            color: #fff;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            background-color: rgba(0, 0, 0, 0.2);
            display: inline;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .login-left p {
            font-size: 1.2rem;
            background-color: rgba(0, 0, 0, 0.2);
            display: inline;
            padding: 3px 8px;
            border-radius: 5px;
        }

        .login-right {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right img {
            width: 180px;
            margin-bottom: 40px;
        }

        .swiper-gallery-container {
            position: relative;
            padding-bottom: 100px;
        }

        .thumbsSwiper {
            width: 100%;
            height: 80px;
            box-sizing: border-box;
            padding: 10px 0;
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(5px);
            border-radius: 10px;
        }

        .thumbsSwiper .swiper-slide {
            width: 120px;
            height: 60px;
            opacity: 0.4;
            transition: opacity 0.3s ease;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
        }

        .thumbsSwiper .swiper-slide-thumb-active {
            opacity: 1;
            border: 2px solid #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .thumbsSwiper .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-card-gradient {
            background: linear-gradient(135deg, #a1d4ff 0%, #0066cc 80%, #004080 100%);

        }

        @media (max-width: 768px) {
            .login-box {
                flex-direction: column;
            }

            .login-left, .login-right {
                width: 100%;
                padding: 30px;
            }

            .login-left {
                height: 300px;
                background-position: center;
            }

            .login-right {
                padding: 20px;
            }
        }
    
        .fc-day-past-or-no-service {
            background-color: #f0f0f0 !important;
            cursor: not-allowed !important;
            color: #ccc;
        }

        .fc-day-past-or-no-service .fc-daygrid-day-number {
            color: #ccc;
        }

        .fc-day-full {
            cursor: not-allowed !important;
        }

        .fc-day-available {
            cursor: pointer;
        }

        .remaining-slots {
            display: block;
            font-size: 0.65rem;
            color: #868686;
            font-weight: normal;
        }

           /*  CSS personalizado para forzar el tamaño de las celdas del calendario */
            .fc-daygrid-day-frame {
                height: 45px !important; /* Ajusta este valor para controlar la altura */
            }

            /* Oculta las líneas para que no se vean tan apretadas */
            .fc-daygrid-day-bottom {
                display: none;
            }


             /* Estilos para el contenedor que simula un tiquete */
        .ticket-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            border: 1px solid #e0e0e0;
        }

        .ticket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        /* Efecto de línea perforada con pseudo-elementos */
        .ticket-card::before,
        .ticket-card::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #f4f4f4; /* Mismo color que el fondo del cuerpo */
            z-index: 10;
        }

        .ticket-card::before {
            top: 50%;
            left: -10px;
            transform: translateY(-50%);
        }

        .ticket-card::after {
            top: 50%;
            right: -10px;
            transform: translateY(-50%);
        }

        /* Estilos de la línea punteada interna */
        .ticket-card .dashed-line {
            border-top: 2px dashed #e0e0e0;
            margin: 15px 0;
        }

        /* Estilos para el contenido del tiquete */
        .ticket-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ticket-info span {
            font-size: 16px;
            font-weight: 500;
            color: #333;
        }

        .ticket-info .icon-download {
            font-size: 20px;
            color: #007bff;
            transition: color 0.3s;
        }

        .ticket-info:hover .icon-download {
            color: #0056b3;
        }

        .ticket-header {
            font-size: 20px;
            font-weight: bold;
            color: #17a2b8; /* Un color que combine con el azul del fondo */
            margin-bottom: 10px;
        }
    </style>
    {{-- FIN NUEVOS ESTILOS --}}

    <div class="container-xl">
        <div class="swiper-gallery-container mt-4 mb-4">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper" id="swiper-slides-container"></div>
            </div>
            <div class="swiper thumbsSwiper">
                <div class="swiper-wrapper" id="swiper-thumbs-container"></div>
            </div>
        </div>

        <div id="loading-spinner" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
        </div>

        <div id="no-data-message" class="text-center py-5 d-none">
            <h3 class="text-muted">No hay ecoparques disponibles en este momento.</h3>
        </div>
    </div>

    {{-- MODAL botones de opciones --}}
    <div class="modal modal-blur fade " id="opcionesReservaModal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header profile-card-gradient">
                    <h3 class="mb-3 text-white" id="dynamicEcoparqueName"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#calendarioReservaModal">
                            <i class="ti ti-calendar-event me-2"></i> Reservar Ingreso
                        </button>
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" 
                           data-bs-target="#recuperarTicketModal" >
                            <i class="ti ti-ticket me-2"></i> Recuperar Ticket
                        </button>
                        <button class="btn btn-outline-danger mt-3" data-bs-toggle="modal" 
                          data-bs-target="#cancelarReservaModal">
                            <i class="ti ti-circle-x me-2"></i> Cancelar Reserva
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL MUESTRA EL CALENDARIO --}}
    <div class="modal modal-blur fade" id="calendarioReservaModal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="calendarioModalTitle">Calendario de Reservas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id='calendar'></div>
                    <p class="mt-3 text-center">
                        <span class="badge bg-green text-white me-2">Día Disponible</span>
                        <span class="badge bg-red text-white me-2">Aforo Completo</span>
                        <span class="badge bg-secondary text-white ">Sin Servicio</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL CONFIRMACION DE RESERVA --}}
    <div class="modal modal-blur fade" id="confirmacionModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmacionModalTitle">Confirmar Reserva</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="confirmacionInfo"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="confirmarReservaBtn">Proceder</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DE RECOMENDACIONES --}}
    <div class="modal modal-blur fade" id="modalRecomendaciones" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header profile-card-gradient " style="color: white">
                    <h5 class="modal-title" id="modalReservaLabel">Recomendaciones <span id="fechaSeleccionada_text"></span></h5>
                    <input type="hidden" id="fechaSeleccionada_hide">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" style="background-color: #ffffff; color: black;">
                    <div id="imageContainer" class="d-flex justify-content-center align-items-center" >
                        <img id="recomendacion-img" src="" alt="Recomendaciones2" style="width: 100%; height: auto;">
                    </div>
                </div>
                <div class="modal-footer profile-card-gradient " style=" white; padding: 5px; text-align: center; flex-direction: column; display: flex;">
                    <p style="font-size: 10px; line-height: 1.6; margin-bottom: 5px; color: #000000;">
                        De conformidad con lo dispuesto en la Ley 1581 de 2012 y sus decretos reglamentarios, manifiesto que he sido informado(a) y autorizo de manera libre, previa, expresa, informada y explícita para recolectar, almacenar, usar, circular, transmitir y/o transferir mis datos personales, de acuerdo con las finalidades establecidas en la política de tratamiento de datos personales de la entidad.
                    </p>
                    
                    <div style="margin-bottom: 5px;">
                        <input type="checkbox" id="accept-terms" style="margin-right: 8px;">
                        <label for="accept-terms" style="color: #f1f1f1; font-size: 14px;">He leído y acepto los términos y condiciones</label>
                    </div>
                    
                    <a href="javascript:void(0);" id="continue-btn" style="display: none;">
                        <img src="{{ asset('images/btrojo.png') }}" alt="Inscríbete Aquí" class="btn-inscribete" style="max-width: 150px;">
                    </a>
                </div>
            </div>
        </div>
    </div>


    {{-- MODAL REGISTRO DE RESERVA 1--}}
    <div class="modal fade" id="reservaPublicaModal" tabindex="-1" aria-labelledby="reservaModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reservaModalLabel">Realizar Reserva</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="reservaEcoparqueId" name="id_ecoparque">
                    <input type="hidden" id="reservaFechaHidden" name="fecha">
                    <ul class="timeline">
                        <li class="timeline-event">
                            <div class="timeline-event-icon bg-primary-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                    <path d="M12 7v5l3 3"/>
                                </svg>
                            </div>
                            <div class="card timeline-event-card">
                                <div class="card-body">
                                    <h4>1. Selecciona un Horario</h4>
                                    <div id="step-horario" class="step-content">
                                        <div class="mb-3">
                                            <select class="form-select" id="reservaHorario" name="id_horario" required></select>
                                            <small class="form-text text-muted" id="cupos-disponibles-msg"></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-event d-none" id="timeline2">
                            <div class="timeline-event-icon bg-success-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/>
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                                </svg>
                            </div>
                            <div class="card timeline-event-card">
                                <div class="card-body">
                                    {{-- FORMULARIO  --}}
                                    <form id="registroPersonaForm">
                                        <div class="d-flex align-items-center mb-2">
                                            <h4 class="mb-0 me-2">2. Datos del Ciudadano</h4>
                                            <button type="button" id="btn-excel-carga-masiva" class="btn btn-success btn-sm" title="Carga Masiva por Excel" style="display:flex;align-items:center;gap:4px;">
                                                <i class="ti ti-file-spreadsheet"></i> Excel
                                            </button>
                                        </div>
                                        <div id="step-usuario" class="step-content ">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                                                    <select class="form-control" id="tipo_documento" name="tipo_documento_id" >
                                                    </select>
                                                 <!-- Opción Carga Masiva agregada dinámicamente por JS, pero para fallback la dejamos aquí -->
                                                <input type="file" id="input-carga-masiva" accept=".xlsx,.xls,.csv" style="display:none;margin-top:10px;" class="form-control mt-2" />
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Número de documento</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="numero_identificacion" name="numero_identificacion" placeholder="Número de documento" required>
                                                        <button class="btn btn-outline-secondary search-person-btn" id="btn-buscar-usuario" type="button">Buscar</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="my-4">
                                            <div class="mt-3">
                                                <h5 id="conteo-personas-reserva">Personas en tu reserva: 0</h5>
                                            </div>

                                            {{-- formulario de registro --}}
                                            <div id="nuevo-usuario-fields" class="d-none">
                                                <div class="card profile-card-gradient ">
                                                <div class="card-body">
                                                    
                                                        <h5 >Registrar Nuevo Usuario</h5>
                                                        
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label">Nombre*</label>
                                                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label">Fecha de Nacimiento*</label>
                                                                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label for="genero_id" class="form-label">Género*</label>
                                                                <select class="form-control" id="genero_id" name="genero_id" required></select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label for="pais_residencia_id" class="form-label">País de Residencia*</label>
                                                                <select class="form-control" id="pais_residencia_id" name="pais_residencia_id" required></select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label for="id_ciudad_reside" class="form-label">Ciudad de Residencia*</label>
                                                                <select class="form-control" id="id_ciudad_reside" name="id_ciudad_reside" required></select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label for="ocupacion_id" class="form-label">Ocupación*</label>
                                                                <select class="form-control" id="ocupacion_id" name="ocupacion_id" required></select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label">Número de Contacto*</label>
                                                                <input type="text" class="form-control" id="numero_contacto" name="numero_contacto" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label">Email*</label>
                                                                <input type="email" class="form-control" id="email" name="email" required>
                                                            </div>
                                                            
                                                            <button type="button" class="btn btn-outline-white text-black mt-3" id="registrarPersonaBtn">Agregar persona</button>

                                                        </div>
                                                        

                                                </div>
                                            </div>
                                            </div>



                                            <div id="agregar-usuario-btn-container" class="d-none mt-3">
                                                <h5 id="usuario-encontrado-nombre"></h5>
                                                <p>Usuario encontrado, ¿deseas agregarlo a tu reserva?</p>
                                                <button type="button" class="btn btn-success" id="btn-agregar-a-reserva">
                                                    <i class="ti ti-user-plus"></i> Agregar a Lista de reserva
                                                </button>
                                            </div>


                                        </div>
                                    </form>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-event d-none" id="timeline3">
                            <div class="timeline-event-icon bg-info-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/>
                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                                    <path d="M16 3.125a4 4 0 1 1 0 7.75"/>
                                    <path d="M21 21v-2a4.03 4.03 0 0 0 -4 -4h-1"/>
                                </svg>
                            </div>
                            <div class="card timeline-event-card">
                                <div class="card-body">
                                    <h4>3. Personas a Reservar</h4>
                                    <div id="lista-personas" class="step-content ">
                                        <h5 class="mb-2">(<span id="cupos-restantes"></span> restantes)</h5>
                                        <ul id="lista-personas-ul" class="list-group"></ul>
                                        <div class="d-flex justify-content-end mt-3">
                                            <button type="button" class="btn btn-warning me-2" id="btn-confirmar-reserva" >
                                                <i class="ti ti-plus"></i> Confirmar Reserva
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-event d-none" id="timeline4">
                            <div class="timeline-event-icon bg-danger-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 17a2 2 0 0 1 2 -2h3a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-3a2 2 0 0 1 -2 -2z"/>
                                    <path d="M15 17a2 2 0 0 1 2 -2h3a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-3a2 2 0 0 1 -2 -2z"/>
                                    <path d="M4 7a2 2 0 0 1 2 -2h3a2 2 0 0 1 2 2v3a2 2 0 0 1 -2 2h-3a2 2 0 0 1 -2 -2z"/>
                                    <path d="M9 11v-4a2 2 0 0 1 2 -2"/>
                                    <path d="M11 15h2"/>
                                    <path d="M15 11h2"/>
                                </svg>
                            </div>
                            <div class="card timeline-event-card">
                                <div class="card-body">
                                    <h4>4. ¡Reserva Confirmada! Descarga tus Tickets</h4>
                                    <p class="text-secondary">Aquí puedes descargar los tickets de entrada para cada persona de tu reserva.</p>
                                    {{--  NUEVO: Contenedor para los tickets generados dinámicamente --}}
                                    <div id="tickets-container" class="mt-4 d-grid gap-2">
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <form id="reservaForm" class="d-none">
                    </form>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                {{--  <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btn-confirmar-reserva" disabled>
                        Confirmar Reserva (<span id="total-reservas">0</span>)
                    </button> --}}
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DE RECUPERAR TIQUETE --}}
    <div class="modal modal-blur fade" id="recuperarTicketModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="recuperarTicketModalLabel">Recuperar Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Ingresa tus datos para encontrar tu última reserva confirmada.</p>
                    <form id="recuperarTicketForm">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="cedulaInput" placeholder="Número de Identificación">
                        <label for="cedulaInput">Número de Identificación</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" class="form-control" id="fechaNacimientoInput" placeholder="Fecha de Nacimiento">
                        <label for="fechaNacimientoInput">Fecha de Nacimiento</label>
                    </div>
                    </form>
                    <div id="tickets_container_recuper" class="mt-4 d-grid gap-2">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btn-buscar-ticket">Buscar Ticket</button>
                </div>
                </div>
            </div>
        </div>
    </div>
      

    {{-- MODAL DE CANCELAR RESERVA --}}
      <div class="modal modal-blur fade" id="cancelarReservaModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cancelarReservaModalLabel">Cancelar Reserva</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Ingresa el código único de tu reserva para cancelarla.</p>
                    <form id="cancelarReservaForm">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="codigoReservaInput" placeholder="Código de Reserva">
                            <label for="codigoReservaInput">Código de Reserva</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-danger" id="btn-cancelar-reserva-final">Confirmar Cancelación</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        // Botón Excel: abrir input file de carga masiva
        $(document).on('click', '#btn-excel-carga-masiva', function(e) {
            e.preventDefault();
            $('#tipo_documento').val('carga_masiva').trigger('change');
            $('#input-carga-masiva').click();
        });
        // --- CARGA MASIVA DE PERSONAS ---
        // 1. Agregar opción al select de tipo de documento
       /*  function agregarOpcionCargaMasiva() {
            const $select = $('#tipo_documento');
            if ($select.find('option[value="carga_masiva"]').length === 0) {
                $select.append('<option value="carga_masiva">Carga Masiva (Excel)</option>');
            }
        } */

        // 2. Mostrar/ocultar input de archivo según selección
        $('#tipo_documento').on('change', function() {
            if ($(this).val() === 'carga_masiva') {
                $('#input-carga-masiva').show();
                $('#numero_identificacion').prop('disabled', true);
                $('#btn-buscar-usuario').prop('disabled', true);
            } else {
                $('#input-carga-masiva').hide();
                $('#numero_identificacion').prop('disabled', false);
                $('#btn-buscar-usuario').prop('disabled', false);
            }
        });

        // 3. Procesar archivo Excel/csv al seleccionar
        $('#input-carga-masiva').on('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            Swal.fire({
                title: '¿Deseas realizar la carga masiva?',
                text: 'Se procesará el archivo seleccionado y se intentará registrar todas las personas. ¿Continuar?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, cargar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (!result.isConfirmed) {
                    // Limpiar input si cancela
                    $('#input-carga-masiva').val('');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    let data = e.target.result;
                    let workbook;
                    if (file.name.endsWith('.csv')) {
                        // CSV: convertir a workbook
                        workbook = XLSX.read(data, {type: 'binary', codepage: 65001, FS: ';'});
                    } else {
                        workbook = XLSX.read(data, {type: 'binary'});
                    }
                    const sheet = workbook.Sheets[workbook.SheetNames[0]];
                    const rows = XLSX.utils.sheet_to_json(sheet, {header:1, defval: ''});
                    if (rows.length < 2) {
                        Swal.fire('Error', 'El archivo no contiene datos.', 'error');
                        return;
                    }
                    // Mapear encabezados
                    const headers = rows[0].map(h => h.toString().trim().toLowerCase());
                    let personasArchivo = [];
                    for (let i = 1; i < rows.length; i++) {
                        const row = rows[i];
                        if (row.length === 0 || !row[0]) continue; // Saltar vacíos
                        const persona = {};
                        // Mapear campos por nombre de columna
                        headers.forEach((h, idx) => {
                            let val = (row[idx] || '').toString().trim();
                            if (h.includes('tipo_documento')) {
                                persona.tipo_identificacion_id = extraerId(val);
                            } else if (h.includes('genero')) {
                                persona.genero_id = extraerId(val);
                            } else if (h.includes('pais')) {
                                persona.pais_residencia_id = extraerId(val);
                            } else if (h.includes('ciudad')) {
                                persona.id_ciudad_reside = extraerId(val);
                            } else if (h.includes('ocupacion')) {
                                persona.ocupacion_id = extraerId(val);
                            } else if (h.includes('nombre')) {
                                persona.nombre = val;
                            } else if (h.includes('numero_documento')) {
                                persona.numero_identificacion = val;
                            } else if (h.includes('correo')) {
                                persona.email = val;
                            } else if (h.includes('telefono')) {
                                persona.numero_contacto = val;
                            } else if (h.includes('fecha_nacimiento')) {
                                persona.fecha_nacimiento = normalizarFecha(val);
                            }
                        });
                        // Validar campos mínimos
                        if (persona.nombre && persona.numero_identificacion && persona.tipo_identificacion_id) {
                            personasArchivo.push(persona);
                        }
                    }

                    // Validar cupo disponible antes de agregar
                    const cuposRestantes = maxPersonas - personasTemporales.length;
                    if (personasArchivo.length > cuposRestantes) {
                        Swal.fire({
                            title: 'Cupo insuficiente',
                            html: `El cupo disponible es de <b>${cuposRestantes}</b> personas, pero el archivo contiene <b>${personasArchivo.length}</b>. ¿Desea continuar y agregar solo las primeras <b>${cuposRestantes}</b>?`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, agregar hasta el cupo',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (!result.isConfirmed) {
                                $('#input-carga-masiva').val('');
                                return;
                            }
                            // Solo agregar hasta el cupo disponible
                            personasArchivo = personasArchivo.slice(0, cuposRestantes);
                            agregarPersonasTemporales(personasArchivo);
                        });
                    } else {
                        agregarPersonasTemporales(personasArchivo);
                    }

                    function agregarPersonasTemporales(personasAAgregar) {
                        if (personasAAgregar.length > 0) {
                            personasTemporales = personasTemporales.concat(personasAAgregar);
                            Swal.fire({
                                title: 'Registrando personas...',
                                html: 'Por favor espera mientras se procesan los registros.',
                                allowOutsideClick: false,
                                didOpen: () => { Swal.showLoading(); }
                            });
                            fetch(`${API_URL_w}/personas`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                                body: JSON.stringify({ personas: personasAAgregar })
                            })
                            .then(async resp => {
                                const data = await resp.json();
                                if (resp.ok) {
                                    renderizarListaPersonas();
                                    actualizarConteoPersonas();
                                    $('#timeline3').removeClass('d-none');
                                    Swal.fire('Carga Masiva', 'Personas registradas y agregadas a la reserva.', 'success');
                                } else {
                                    let msg = 'Ocurrió un error al registrar las personas.';
                                    if (data && data.messages) {
                                        msg = Object.values(data.messages).join('<br>');
                                    } else if (data && data.message) {
                                        msg = data.message;
                                    }
                                    Swal.fire('Error', msg, 'error');
                                }
                            })
                            .catch(err => {
                                Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
                            })
                            .finally(() => {
                                $('#input-carga-masiva').val('');
                            });
                        } else {
                            Swal.fire('Carga Masiva', 'No se agregaron personas válidas.', 'warning');
                            $('#input-carga-masiva').val('');
                        }
                    }
                };
                reader.readAsBinaryString(file);
            });
        });

        // 4. Función para extraer el ID antes del guion
        function extraerId(str) {
            if (!str) return '';
            // Extrae la parte antes del primer guion (puede haber espacios)
            // Ejemplo: "1 - Cédula de Ciudadanía" => "1"
            const match = str.match(/^\s*(\d+)\s*-/);
            if (match) return match[1];
            // Si no hay guion, intenta solo el número al inicio
            const match2 = str.match(/^(\d+)/);
            return match2 ? match2[1] : str;
        }

        // 5. Normalizar fecha (acepta dd/mm/yyyy o yyyy-mm-dd)
        function normalizarFecha(val) {
            if (!val) return '';
            // Si es un número (Excel serial date)
            if (/^\d+$/.test(val)) {
                // Excel serial date: días desde 1899-12-31 (pero Excel empieza en 1900-01-01)
                const excelEpoch = new Date(Date.UTC(1899, 11, 30));
                const days = parseInt(val, 10);
                if (!isNaN(days)) {
                    // Excel bug: 1900 is considered leap year, pero para fechas > 60 no afecta
                    const date = new Date(excelEpoch.getTime() + days * 86400000);
                    // yyyy-mm-dd
                    return date.toISOString().slice(0, 10);
                }
            }
            if (/\d{2}\/\d{2}\/\d{4}/.test(val)) {
                // dd/mm/yyyy -> yyyy-mm-dd
                const [d,m,y] = val.split('/');
                return `${y}-${m.padStart(2,'0')}-${d.padStart(2,'0')}`;
            }
            if (/\d{4}-\d{2}-\d{2}/.test(val)) {
                return val;
            }
            return '';
        }

        // 6. Inicializar al cargar selects
       /*  $(document).ready(function() {
            agregarOpcionCargaMasiva();
        }); */
        // --- FIN CARGA MASIVA ---
        const API_URL_w = 'http://127.0.0.1:8001/api/v1/opendata';
        let cuposSeleccionados = 0;
        let ecoparqueId_GLOBAL = 0;
        let fecha_GLOBAL = "";
        let ecoparqueName_GLOBAL = '';
        
        document.addEventListener('DOMContentLoaded', function() {
            const API_URL = 'http://127.0.0.1:8001/api/v1/opendata';
            const swiperSlidesContainer = document.getElementById('swiper-slides-container');
            const swiperThumbsContainer = document.getElementById('swiper-thumbs-container');
            const loadingSpinner = document.getElementById('loading-spinner');
            const noDataMessage = document.getElementById('no-data-message');

            let ecoparquesData = [];


            function createEcoparqueSlide(ecoparque) {
                const slide = document.createElement('div');
                slide.classList.add('swiper-slide');
                
                const alcaldiaLogoUrl = "{{ asset('images/logoalcaldia.png') }}";
                const imgUrl = ecoparque.imagenes.portada || 'https://via.placeholder.com/1200x600.png?text=Ecoparque+sin+foto';

                slide.innerHTML = `
                    <div class="login-container">
                        <div class="login-box">
                            <div class="login-left" style="background: url('${imgUrl}') center center;">
                                <h1>Bienvenido al Ecoparque ${ecoparque.name}</h1>
                                <p>${ecoparque.descripcion || 'Descubre la naturaleza y reserva tu ingreso de manera fácil y rápida.'}</p>
                            </div>
                            <div class="login-right">
                                <div class="d-flex justify-content-center">
                                    <img src="${alcaldiaLogoUrl}" alt="Ecoparques">
                                </div>
                                <div class="d-flex justify-content-center mb-2">
                                    <span class="badge ${ecoparque.activo ? 'bg-success-lt text-success' : 'bg-danger-lt text-danger'}">
                                        <i class="ti ti-circle-filled me-1"></i>
                                        ${ecoparque.activo ? 'Abierto' : 'Cerrado temporalmente'}
                                    </span>
                                </div>
                                <p class="d-flex justify-content-center text-muted">${ecoparque.telefono || ''}</p>
                                <div class="d-flex justify-content-center gap-2 mt-3">
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=${ecoparque.latitude},${ecoparque.longitude}&travelmode=driving" target="_blank" class="btn btn-outline-secondary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 50%;">
                                        <i class="ti ti-map-pin fs-4"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary d-flex align-items-center justify-content-center flex-grow-1 py-3" style="border-radius: 30px;"
                                        data-bs-toggle="modal" data-bs-target="#opcionesReservaModal"
                                        data-ecoparque-name="Ecoparque ${ecoparque.name}" data-ecoparque-id="${ecoparque.id}">
                                        <i class="ti ti-calendar-event me-2"></i> Ver mas
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                return slide;
            }

            const opcionesReservaModal = document.getElementById('opcionesReservaModal');
            opcionesReservaModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget;
                const ecoparqueName = button.getAttribute('data-ecoparque-name');
                const ecoparqueId = button.getAttribute('data-ecoparque-id');
                ecoparqueId_GLOBAL=ecoparqueId;
                ecoparqueName_GLOBAL=ecoparqueName;
                
                const modalTitle = opcionesReservaModal.querySelector('#dynamicEcoparqueName');
                modalTitle.textContent = ecoparqueName;

                const reservarIngresoBtn = opcionesReservaModal.querySelector('.btn-outline-primary[data-bs-target="#calendarioReservaModal"]');
                if (reservarIngresoBtn) {
                    reservarIngresoBtn.setAttribute('data-ecoparque-id', ecoparqueId);
                    reservarIngresoBtn.setAttribute('data-ecoparque-name', ecoparqueName);
                }
            });

            function createEcoparqueThumb(ecoparque) {
                const thumbSlide = document.createElement('div');
                thumbSlide.classList.add('swiper-slide');
                const imgUrl = ecoparque.imagenes.portada || 'https://via.placeholder.com/1200x600.png?text=Ecoparque';
                thumbSlide.innerHTML = `<img src="${imgUrl}" alt="Thumbnail de ${ecoparque.name}">`;
                return thumbSlide;
            }

            function fetchEcoparques() {
                fetch(`${API_URL}/ecoparques-activos`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        loadingSpinner.classList.add('d-none');
                        ecoparquesData = Array.isArray(data) ? data : data.data;

                        if (ecoparquesData && ecoparquesData.length > 0) {
                            ecoparquesData.forEach(ecoparque => {
                                const slide = createEcoparqueSlide(ecoparque);
                                swiperSlidesContainer.appendChild(slide);

                                const thumb = createEcoparqueThumb(ecoparque);
                                swiperThumbsContainer.appendChild(thumb);
                            });
                            
                            const thumbsSwiper = new Swiper(".thumbsSwiper", {
                                spaceBetween: 10,
                                slidesPerView: 5,
                                freeMode: true,
                                watchSlidesProgress: true,
                                breakpoints: {
                                    768: {
                                        slidesPerView: 6,
                                    },
                                    992: {
                                        slidesPerView: 8,
                                    }
                                }
                            });

                            const swiper = new Swiper(".mySwiper", {
                                effect: "coverflow",
                                grabCursor: true,
                                centeredSlides: true,
                                slidesPerView: "auto",
                                speed: 1500,
                                coverflowEffect: {
                                    rotate: 50,
                                    stretch: 0,
                                    depth: 100,
                                    modifier: 1,
                                    slideShadows: true,
                                },
                                autoplay: {
                                    delay: 3000,
                                    disableOnInteraction: false,
                                },
                                thumbs: {
                                    swiper: thumbsSwiper,
                                },
                            });
                            
                            noDataMessage.classList.add('d-none');
                        } else {
                            noDataMessage.classList.remove('d-none');
                        }
                    })
                    .catch(error => {
                        console.error('Error al cargar ecoparques:', error);
                        loadingSpinner.classList.add('d-none');
                        noDataMessage.textContent = 'Error al cargar la información. Por favor, inténtelo de nuevo más tarde.';
                        noDataMessage.classList.remove('d-dnone');
                    });
            }
         
            fetchEcoparques();

            /* _________________________________________________________________ */
            // RESERVAS
            /* _________________________________________________________________ */
                const API_RESERVAS_URL = 'http://127.0.0.1:8001/api/v1/reservas';
                const API_URL_PUBLICO = '{{ config("app.api_url_publico") }}'; 
                let calendarInstance;
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                const calendarioReservaModal = document.getElementById('calendarioReservaModal');
                const recomendacionesModal = document.getElementById('modalRecomendaciones');
                const registroModal = document.getElementById('reservaPublicaModal');
                
                const bsCalendarioModal = new bootstrap.Modal(calendarioReservaModal);
                const bsRecomendacionesModal = new bootstrap.Modal(recomendacionesModal);
                const bsRegistroModal = new bootstrap.Modal(registroModal);

                calendarioReservaModal.addEventListener('shown.bs.modal', async event => {
                    
                    const button = event.relatedTarget;
                    const ecoparqueId = button.getAttribute('data-ecoparque-id');
                    const ecoparqueName = button.getAttribute('data-ecoparque-name');
                     ecoparqueName_GLOBAL = ecoparqueName;
                    
                    const modalTitle = calendarioReservaModal.querySelector('#calendarioModalTitle');
                    modalTitle.textContent = `Calendario para: ${ecoparqueName}`;
                    
                    const calendarEl = document.getElementById('calendar');

                    if (calendarInstance) {
                        calendarInstance.destroy();
                    }

                    
                    calendarInstance = new FullCalendar.Calendar(calendarEl, {
                        locale: 'es',
                        initialView: 'dayGridMonth',
                        height: 'auto', 
                        contentHeight: 'auto',
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth'
                        },
                        dateClick: function(info) {
                            if (info.dayEl.classList.contains('fc-day-past-or-no-service') || info.dayEl.classList.contains('fc-day-full')) {
                                return;
                            }

                            if (info.dayEl.classList.contains('fc-day-available')) {
                                bsCalendarioModal.hide();

                                  // 1. **Capturar la fecha y asignarla a la variable global**
                                fecha_GLOBAL = info.dateStr;
                                //console.log('Fecha capturada y almacenada:', fecha_GLOBAL);

                                const selectedEcoparqueId = document.querySelector('[data-bs-target="#calendarioReservaModal"]').getAttribute('data-ecoparque-id');
                                const selectedEcoparque = ecoparquesData.find(e => e.id == selectedEcoparqueId);

                                document.getElementById('fechaSeleccionada_text').textContent = `para la fecha: ${info.dateStr}`;
                                document.getElementById('fechaSeleccionada_hide').value = info.dateStr;
                                
                                //  Lógica corregida para la URL de la imagen
                            
                                if (selectedEcoparque && selectedEcoparque.imagenes.recomendacion) {
                                    // Construimos la URL pública de la imagen usando la ruta del campo
                                        const imageUrl = selectedEcoparque.imagenes.recomendacion;
                                //   const imageUrl = `{{ asset('storage/ecoparques/') }}/${selectedEcoparque.imagen_recomendacion}`;
                                    document.getElementById('recomendacion-img').src = imageUrl;
                                } else {
                                    // Usa una imagen por defecto si no hay una cargada
                                    document.getElementById('recomendacion-img').src = 'https://via.placeholder.com/600x400.png?text=Sin+Recomendaciones';
                                }
                                
                                bsRecomendacionesModal.show();
                            }
                        },
                        datesSet: async function(info) {
                            const year = info.view.currentStart.getFullYear();
                            const month = info.view.currentStart.getMonth() + 1;
                            const fecha = info.view.currentStart.toISOString().split('T')[0];
                            
                            const today = new Date();
                            today.setHours(0, 0, 0, 0);

                            try {
                                const [noServiceResponse, aforoResponse] = await Promise.all([
                                    fetch(`${API_URL_PUBLICO}/dias-sin-servicio-publico/${ecoparqueId}/mes/${year}/${month}`),
                                    fetch(`${API_URL_PUBLICO}/aforo-por-mes-publico/${ecoparqueId}?fecha=${fecha}`)
                                ]);
                                
                                const noServiceDays = await noServiceResponse.json();
                                const aforoData = await aforoResponse.json();
                                
                                const noServiceDates = new Set(noServiceDays.map(d => d.fecha));
                                const aforoMap = new Map(aforoData.map(d => [d.fecha, d]));

                                const allDayEls = document.querySelectorAll('.fc-daygrid-day');
                                allDayEls.forEach(dayEl => {
                                    dayEl.classList.remove('fc-day-past-or-no-service', 'fc-day-no-service', 'fc-day-full', 'fc-day-available');
                                    const remainingSlotsEl = dayEl.querySelector('.remaining-slots');
                                    if (remainingSlotsEl) {
                                        remainingSlotsEl.remove();
                                    }
                                    
                                    const dateStr = dayEl.getAttribute('data-date');
                                    if (!dateStr) return;
                                    
                                    const dayDate = new Date(`${dateStr}T00:00:00`); 
                                    // 💡 LOGS DE DIAGNÓSTICO
                                    
                                                                     


                                    //if (dayDate < today || noServiceDates.has(dateStr)) {
                                    if (dayDate.getTime() < today.getTime() || noServiceDates.has(dateStr)) {
                                        dayEl.classList.add('fc-day-past-or-no-service');
                                        // console.log(`❌ ENTRAMOS AQUI 13`);
                                        return;
                                    }

                                    const aforo = aforoMap.get(dateStr);
                                    if (aforo) {
                                        //console.log(`❌ ENTRAMOS AQUI 1`);
                                        if (aforo.total_reservas >= aforo.cupo_diario) {
                                            //console.log(`❌ DÍA DESHABILITADO: Aforo completo (${aforo.total_reservas}/${aforo.cupo_diario}).`);

                                            dayEl.classList.add('fc-day-full');
                                        } else {
                                            dayEl.classList.add('fc-day-available');
                                            const remainingSlots = aforo.cupo_diario - aforo.total_reservas;
                                            const dayNumberEl = dayEl.querySelector('.fc-daygrid-day-number');
                                            //console.log(`❌ ENTRAMOS AQUI 2`);

                                            if (dayNumberEl) {
                                                const remainingText = document.createElement('span');
                                                remainingText.classList.add('remaining-slots');
                                                remainingText.textContent = `Cupos: ${remainingSlots}`;
                                                dayNumberEl.appendChild(remainingText);
                                            }
                                        }
                                    } else {
                                        //  Marca el día como no disponible si no hay datos de aforo.
                                        //console.log(`❌ DÍA DESHABILITADO: No se encontraron datos de aforo para esta fecha.`);
                                        dayEl.classList.add('fc-day-past-or-no-service');
                                    }
                                });
                            } catch (error) {
                                console.error('Error al cargar datos del calendario:', error);
                                Swal.fire('Error', 'No se pudo cargar la información de disponibilidad.', 'error');
                            }
                        }
                    });
                    
                    calendarInstance.render();
                });

                const acceptTermsCheckbox = document.getElementById('accept-terms');
                const continueBtn = document.getElementById('continue-btn');
                
                acceptTermsCheckbox.addEventListener('change', function() {
                    continueBtn.style.display = this.checked ? 'block' : 'none';
                });
                
                

                continueBtn.addEventListener('click', async function() {
                    bsRecomendacionesModal.hide();

                    // Obtener los datos del ecoparque y la fecha seleccionados previamente
                    const selectedEcoparqueId = document.querySelector('[data-bs-target="#calendarioReservaModal"]').getAttribute('data-ecoparque-id');
                    const selectedDate = document.getElementById('fechaSeleccionada_hide').value;

                    // Asignar los valores a los campos ocultos del modal de reserva
                    document.getElementById('reservaEcoparqueId').value = selectedEcoparqueId;
                    document.getElementById('reservaFechaHidden').value = selectedDate;

                    // Llamar a las funciones para cargar los horarios y el límite de personas
                    await cargarHorariosYPersonas(selectedEcoparqueId, selectedDate);
                    
                    bsRegistroModal.show();
                });
                
                const modals = [calendarioReservaModal, recomendacionesModal, registroModal, opcionesReservaModal];
                modals.forEach(modal => {
                    modal.addEventListener('hidden.bs.modal', function() {
                        const modalBackdrops = document.querySelectorAll('.modal-backdrop');
                        modalBackdrops.forEach(backdrop => {
                            backdrop.remove();
                        });
                    });
                });

                //MODAL  CUANDO SE ABRE DE REGISTRO DE RESERVA FINAL
                registroModal.addEventListener('show.bs.modal', () => {
                    const titulo = document.getElementById('reservaModalLabel');
                    const fechaISO = document.getElementById('reservaFechaHidden').value || fecha_GLOBAL;
                    const fechaLarga = formatFechaLarga(fechaISO);
                    titulo.textContent = `Realizar Reserva — ${ecoparqueName_GLOBAL} · ${fechaLarga}`;
                });

                //CUANDO SE CIERRA  EL MODAL DE RESERVA
                reservaPublicaModal.addEventListener('hidden.bs.modal', function () {
                    location.reload();
                });

                //CUANDO SE CIERRA  CALENDARIO
                  calendarioReservaModal.addEventListener('hidden.bs.modal', function () {
                      document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

                        //Aseguramos que el body no quede bloqueado
                        document.body.classList.remove('modal-open');
                        document.body.style.removeProperty('padding-right');
                });


                $(document).on('hidden.bs.modal', function() {
                    if ($('.modal.show').length === 0) {
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open');
                    }
                });





            });

        /* _______________________________________________________________________ */



        
        /* ------------------------------------------------------------------------ */
        //          RESERVA
        /* ------------------------------------------------------------------------ */
            // Carga de Ecoparques al abrir el modal
         
               $('#reservaHorario').on('change', function() {
                   $('#timeline2').removeClass('d-none');   
                   
                     // 3. Obtener el elemento <option> que fue seleccionado
                     const selectedOption = $(this).find('option:selected');

                     // 4. Leer el valor del atributo 'data-cupos'
                     const cupos = selectedOption.data('cupos');
                      // 5. Asignar el valor a la variable global
                    cuposSeleccionados = parseInt(cupos) || 0;
                     $(this).prop('disabled', true);
                     
                     //console.log('Cupos disponibles para este horario:', cuposSeleccionados);


                });


            /* ------------------------------------------------------------------------ */
            //      BOTON DE REGSITRAR PERSONA
            /* ------------------------------------------------------------------------ */
                    // Obtiene el botón por su ID
                        const registrarPersonaBtn = document.getElementById('registrarPersonaBtn');

                        // Agrega un "listener" para el evento 'click'
                        registrarPersonaBtn.addEventListener('click', async function() {
                            
                            // 1. Recolectar datos del formulario
                            const formData = {
                                nombre: $('#nombre').val(),
                                tipo_identificacion_id: $('#tipo_documento').val(),
                                numero_identificacion: $('#numero_identificacion').val(),
                                fecha_nacimiento: $('#fecha_nacimiento').val(),
                                genero_id: $('#genero_id').val(),
                                pais_residencia_id: $('#pais_residencia_id').val(),
                                id_ciudad_reside: $('#id_ciudad_reside').val(),
                                ocupacion_id: $('#ocupacion_id').val(),
                                numero_contacto: $('#numero_contacto').val(),
                                email: $('#email').val(),
                            };
                            
                          
                            // 3. Enviar los datos a la API
                            try {
                                const response = await fetch(`${API_URL_w}/personas`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify(formData)
                                });

                                const result = await response.json();

                                if (response.ok) {
                                    Swal.fire({
                                        title: '¡Éxito!',
                                        text: 'Persona registrada. Buscando para agregarla a la reserva...',
                                        icon: 'success'
                                    });

                                        
                                        $('.search-person-btn').trigger('click');
                                    
                                       
                                        // Limpiar el formulario de registro y ocultar
                                        $('#nuevo-usuario-fields').addClass('d-none');
                                        $('#timeline3').removeClass('d-none');
                                        
                                        renderizarListaPersonas();
  
                                         Swal.fire('Agregada', ` ha sido agregada a tu lista de reserva!`, 'success');
                                                                    


                                } else {
                                    let errorMessage = 'Ocurrió un error al registrar la persona.';
                                    if (result.messages) {
                                        errorMessage = Object.values(result.messages).join('<br>');
                                    }
                                    Swal.fire({
                                        title: 'Error de Registro',
                                        html: errorMessage,
                                        icon: 'error'
                                    });
                                }

                            } catch (error) {
                                console.error('Error al enviar el formulario:', error);
                                Swal.fire({
                                    title: 'Error de Conexión',
                                    text: 'No se pudo conectar con el servidor.',
                                    icon: 'error'
                                });
                            }
                        });

                        

            /* ------------------------------------------------------------------------ */
      
           
        

            let personasTemporales = [];
            let maxPersonas = 0;
            let personaEncontrada = null; // Para guardar la persona que se encontró al buscar

            // Lógica para buscar persona
            /* $(document).on('click', '.search-person-btn', function() {
                  const tipoId = document.getElementById('tipo_documento').value;
                  const numId = document.getElementById('numero_identificacion').value;
                
                if (tipoId || numId) {
                   $.get(`${API_URL_w}/buscar`, { tipo_identificacion_id: tipoId, numero_identificacion: numId })
                    .done(function(data) {

                         // Guarda los datos de la persona en la variable global
                        personaEncontrada = data
                        Swal.fire('Encontrado', 'Se encontró la persona en nuestra base de datos.', 'success');                      
                        document.getElementById('usuario-encontrado-nombre').textContent = data.nombre;
                        document.getElementById('agregar-usuario-btn-container').classList.remove('d-none');
                        document.getElementById('nuevo-usuario-fields').classList.add('d-none');
                   
                  
                  
                    })
                    .fail(function(xhr) {
                    if (xhr.status === 404) {
                        Swal.fire('No encontrado', 'La persona no existe. Por favor, complete los datos.', 'info');
                     
                        document.getElementById('nuevo-usuario-fields').classList.remove('d-none');
                        document.getElementById('agregar-usuario-btn-container').classList.add('d-none');
                    


                    } else {
                        Swal.fire('Error', 'Ocurrió un error al buscar la persona.', 'error');
                    }
                    });
                } else {
                Swal.fire('Atención', 'Por favor, ingrese el tipo y número de documento.', 'warning');
                }
            });
             */
                
            $(document).on('click', '.search-person-btn', function() {
                const tipoId = document.getElementById('tipo_documento').value;
                const numId = document.getElementById('numero_identificacion').value;
                
                // Validar que ambos campos estén llenos
                if (!tipoId || !numId) { // ✅ Corregido: Usar !tipoId y !numId para una validación más estricta
                    Swal.fire('Atención', 'Por favor, ingrese el tipo y número de documento.', 'warning');
                    return; // Detiene la ejecución si falta algún campo
                }
                
                $.get(`${API_URL_w}/buscar`, { tipo_identificacion_id: tipoId, numero_identificacion: numId })
                    .done(function(data) {
                        // Guarda los datos de la persona en la variable global
                        personaEncontrada = data;
                        Swal.fire('Encontrado', 'Se encontró la persona en nuestra base de datos.', 'success');
                        
                        // Actualizar la interfaz de usuario
                        document.getElementById('usuario-encontrado-nombre').textContent = data.nombre;
                        document.getElementById('agregar-usuario-btn-container').classList.remove('d-none');
                        document.getElementById('nuevo-usuario-fields').classList.add('d-none');
                    })
                    .fail(function(xhr) {
                        // ✅ MANEJO DE ERRORES MEJORADO
                        if (xhr.status === 404) {
                            Swal.fire('No encontrado', 'La persona no existe. Por favor, complete los datos para un nuevo registro.', 'info');
                            document.getElementById('nuevo-usuario-fields').classList.remove('d-none');
                            document.getElementById('agregar-usuario-btn-container').classList.add('d-none');
                        } else if (xhr.status === 422) {
                            // Error de validación de Laravel
                            const errors = xhr.responseJSON.errors;
                            let errorMessage = 'Por favor, corrija los siguientes errores:<br>';
                            for (const key in errors) {
                                errorMessage += `- ${errors[key][0]}<br>`;
                            }
                            Swal.fire('Error de Validación', errorMessage, 'warning');
                        } else {
                            // Otros errores del servidor
                            const errorMessage = xhr.responseJSON.message || 'Ocurrió un error inesperado al buscar la persona.';
                            Swal.fire('Error en la Búsqueda', errorMessage, 'error');
                        }
                    });
            });

            // Lógica para enviar el formulario de reserva
            $('#reservaPublicaForm').on('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    id_ecoparque: $('#reservaEcoparque').val(),
                    fecha: $('#reservaFecha').val(),
                    id_horario: $('#reservaHorario').val(),
                    personas: []
                };
        
           
                // Recolectar datos de las personas
            $('.persona-form').each(function() {
                const personaData = {
                    tipo_identificacion_id: $(this).find('input[name*="tipo_identificacion_id"]').val(),
                    numero_identificacion: $(this).find('input[name*="numero_identificacion"]').val(),
                    nombre: $(this).find('input[name*="nombre"]').val(),
                    email: $(this).find('input[name*="email"]').val()
                };
                formData.personas.push(personaData);
            });

            // Enviar la reserva
            $.ajax({
            url: `${API_URL_w}/reservas`,
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function(response) {
                Swal.fire('Reserva Confirmada', response.message + '. Código: ' + response.codigo_unico_reserva, 'success');
                $('#reservaPublicaModal').modal('hide');
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.messages;
                let errorMsg = '<ul>';
                for (const key in errors) {
                errorMsg += `<li>${errors[key][0]}</li>`;
                }
                errorMsg += '</ul>';
                Swal.fire('Error', errorMsg, 'error');
            }
            });
        });

            // Nueva función que encapsula la lógica de carga de horarios y límite de personas
            async function cargarHorariosYPersonas(ecoparqueId, fecha) {
                try {
                    // Cargar horarios disponibles
                    const response  = await fetch(`${API_URL_w}/horarios-aforo-disponibles?ecoparque_id=${ecoparqueId}&fecha=${fecha}`);
                    const data = await response.json();
                    

                   //console.log(data);

                   

                    // Funciones auxiliares para poblar los selects
                    function poblarSelect_dispo($select, items, placeholder = 'Seleccione...') {
                        $select.empty().append(`<option value="">${placeholder}</option>`);
                        if (items) {
                            items.forEach(item => {
                                    $select.append(
                                        $('<option>')
                                            .val(item.horario_id)
                                            .text(`${item.horario} (${item.cupos_disponibles} cupos)`)
                                            .attr('data-cupos', item.cupos_disponibles)
                                    );
                            });
                        }
                    }

                     function poblarSelect($select, items, placeholder = 'Seleccione...') {
                        $select.empty().append(`<option value="">${placeholder}</option>`);
                        if (items) {
                            items.forEach(item => {
                                $select.append(new Option(item.nombre, item.id));
                            });
                        }
                     }


                      function poblarSelect_3($select, items, placeholder = 'Seleccione...') {
                            $select.empty().append(`<option value="">${placeholder}</option>`);
                            if (items) {
                                items.forEach(item => {
                                    $select.append(new Option(item.nombre_ciudad, item.id_ciudad));
                                });
                            }
                      }


                      // Poblar todos los selects
                        poblarSelect_dispo($('#reservaHorario'), data.disponibilidad, 'Seleccione un Horario');
                        poblarSelect($('#tipo_documento'), data.tipos_identificacion, 'Seleccione un tipo de documento');
                        poblarSelect($('#genero_id'), data.generos, 'Seleccione un género');
                        poblarSelect($('#pais_residencia_id'), data.paises, 'Seleccione un país');
                        poblarSelect($('#ocupacion_id'), data.ocupaciones, 'Seleccione una ocupación');

                        // Lógica para cargar las ciudades dinámicamente
                        $('#pais_residencia_id').on('change', async function() {
                            const paisId = $(this).val();
                            const $selectCiudades = $('#id_ciudad_reside');
                            $selectCiudades.empty().append('<option value="">Cargando ciudades...</option>');

                            if (paisId) {
                                try {
                                    const ciudadesResponse = await fetch(`${API_URL_w}/paises/${paisId}/ciudades`);
                                    const ciudadesData = await ciudadesResponse.json();
                                    poblarSelect_3($selectCiudades, ciudadesData, 'Seleccione una ciudad');
                                } catch (error) {
                                    console.error('Error al cargar ciudades:', error);
                                    $selectCiudades.empty().append('<option value="">Error al cargar ciudades</option>');
                                }
                            } else {
                                $selectCiudades.empty().append('<option value="">Seleccione un país primero</option>');
                            }
                        });

                  

                    // Cargar la cantidad máxima de personas por reserva
                    const personasResponse = await fetch(`${API_URL_w}/${ecoparqueId}/reserva-x-usuario`);
                    const personasData = await personasResponse.json();
                    //const maxPersonas = personasData.limite_reservas_por_usuario;
                    maxPersonas = personasData.limite_reservas_por_usuario; 
          //  console.log("   Max personas por reserva:", maxPersonas);
                   
                    let personaCount = 0;
                    
                                 

                } catch (error) {
                    console.error('Error al cargar datos de la reserva:', error);
                    Swal.fire('Error', 'No se pudo cargar la información para la reserva.', 'error');
                }
            }


            // Evento para el botón "Agregar a mi reserva"
            $('#btn-agregar-a-reserva').on('click', () => {

                // 1. Obtener la cantidad de personas ya agregadas a la lista
                const personasEnLista = personasTemporales.length;

                 // 2. Obtener los cupos restantes disponibles del horario seleccionado
                const cuposRestantes =cuposSeleccionados;


                 // 3. Comparar y validar
                if (personasEnLista >= cuposRestantes) {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Aforo Completo!',
                        text: 'No puedes agregar más personas. Has alcanzado el máximo de cupos disponibles para este horario.',
                        confirmButtonText: 'Aceptar'
                    });
                    return; // Detener la ejecución de la función
                }


                // 1. Validar el límite de personas
                if (personasTemporales.length >= maxPersonas) {
                    Swal.fire({
                        title: 'Límite alcanzado',
                        text: `No puedes agregar más de ${maxPersonas} personas a la reserva.`,
                        icon: 'warning'
                    });
                    return; // Detiene la ejecución
                }

                // 2. Validar que haya una persona para agregar
                if (!personaEncontrada) {
                    Swal.fire({
                        title: 'Error',
                        text: 'No se ha seleccionado ninguna persona para agregar.',
                        icon: 'error'
                    });
                    return;
                }

                //console.log(personasTemporales);

                // 3. Validar que la persona no esté ya en la lista
                const yaExiste = personasTemporales.some(p => 
                    p.numero_identificacion === personaEncontrada.numero_identificacion
                );
                if (yaExiste) {
                    Swal.fire({
                        title: 'Atención',
                        text: 'Esta persona ya ha sido agregada a tu reserva.',
                        icon: 'info'
                    });
                    return;
                }

                // 4. Agregar la persona al array temporal
                personasTemporales.push(personaEncontrada);

                //console.log('Personas agregadas:', personasTemporales);

                // 5. Actualizar la interfaz de usuario
                Swal.fire('Agregada', `¡${personaEncontrada.nombre} ha sido agregada a tu reserva!`, 'success');
                
                // Opcional: limpiar los campos de búsqueda y ocultar los contenedores
                //$('#tipo_documento').val('');
                $('#numero_identificacion').val('');
                $('#agregar-usuario-btn-container').addClass('d-none');
                

                  $('#timeline3').removeClass('d-none');

                // Llama a una función para actualizar el conteo de personas en el UI
                actualizarConteoPersonas(); 

                 renderizarListaPersonas();
            });


            // Función para actualizar el conteo en la interfaz (ejemplo)
            function actualizarConteoPersonas() {
                const conteo = personasTemporales.length;
                //actualizar un elemento HTML con el conteo
                 $('#conteo-personas-reserva').text(`Personas en tu reserva: ${conteo}`);
            }


            function renderizarListaPersonas() {
                    const listaUl = $('#lista-personas-ul');
                    listaUl.empty(); // Limpia la lista actual para volver a dibujarla

                    //console.log('Personas agregadas:', personasTemporales);

                    // Dibuja cada persona en la lista
                    personasTemporales.forEach(persona => {
                        //console.log(persona)
                        const li = `
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>${persona.nombre} (${persona.numero_identificacion})</span>
                                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarPersona('${persona.numero_identificacion}')">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </li>
                        `;
                        listaUl.append(li);
                    });

                    // Actualiza los cupos restantes
                    const cuposRestantes = maxPersonas - personasTemporales.length;
                    $('#cupos-restantes').text(cuposRestantes);

                  /*   // Habilita o deshabilita el botón "Agregar otra persona"
                    if (personasTemporales.length >= maxPersonas) {
                        $('#btn-agregar-mas-personas').prop('disabled', true);
                    } else {
                        $('#btn-agregar-mas-personas').prop('disabled', false);
                    } */
            }

            // Función para eliminar una persona de la lista temporal
            function eliminarPersona(numeroId) {
                // Filtra el array, creando uno nuevo sin la persona a eliminar
                personasTemporales = personasTemporales.filter(persona => 
                    persona.numero_identificacion !== numeroId
                );

                // Vuelve a dibujar la lista para que refleje el cambio
                renderizarListaPersonas();
                Swal.fire('Eliminada', 'La persona ha sido removida de la reserva.', 'success');
            }

            // Formatea "viernes, 05 de septiembre de 2025"
          //  Función corregida para evitar el problema de zona horaria
            function formatFechaLarga(fechaISO) {
                if (!fechaISO) return '';

                // 1. Convertir la cadena 'YYYY-MM-DD' en un array de componentes [año, mes, día]
                const partes = fechaISO.split('-');
                
                // 2. Crear un nuevo objeto Date usando los componentes.
                //    Esto evita que JavaScript la interprete como UTC.
                //    (El mes es `partes[1] - 1` porque los meses en JavaScript van de 0 a 11).
                const dt = new Date(partes[0], partes[1] - 1, partes[2]);
                
                // 3. Formatear la fecha en español
                const s = dt.toLocaleDateString('es-CO', {
                    weekday: 'long', 
                    day: '2-digit', 
                    month: 'long', 
                    year: 'numeric'
                });

                // 4. Devolver la cadena con la primera letra en mayúscula
                return s.charAt(0).toUpperCase() + s.slice(1);
            }


         //BOTON PARA CONFIRMAR RESERVA
        $('#btn-confirmar-reserva').on('click', function(event) {
            event.preventDefault(); 

            // 1. Deshabilitar el botón para evitar múltiples clics
            const $btn = $(this);
            $btn.prop('disabled', true).text('Confirmando...');

            // 2. Recopilar todos los datos del formulario
            const ecoparqueId = ecoparqueId_GLOBAL;
            const fecha = fecha_GLOBAL;
            const horarioId = $('#reservaHorario').val();
            const personas = personasTemporales;

            // 3. Validar que la información esté completa

            if (!ecoparqueId || !fecha || !horarioId || personas.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos Incompletos',
                    text: 'Por favor, asegúrate de seleccionar un ecoparque, fecha, horario y agregar al menos una persona.',
                    confirmButtonText: 'Aceptar'
                });
                $btn.prop('disabled', false).text('Confirmar Reserva');
                return;
            }

            // 4. Crear el objeto de datos a enviar
            const data = {
                id_ecoparque: ecoparqueId,
                fecha: fecha,
                id_horario: horarioId,
                personas: personas 
            };

            // 5. Enviar la solicitud POST usando AJAX
            $.ajax({

                url: `${API_URL_w}/reservas2`,
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reserva Confirmada',
                        html: `Tu reserva ha sido creada exitosamente. <br> Ahora puedes descargar tus tickets.`,
                        confirmButtonText: 'Aceptar'
                    });

                    const ticketsContainer = document.getElementById('tickets-container');
                    ticketsContainer.innerHTML = ''; 
                   // console.log(response);

                    response.reservas.forEach(reserva => {
                        const ticketUrl = `${API_URL_w}/tickets/pdf/${reserva.codigo_unico_reserva}`;
                        const ticketHtml = `
                            <a href="${ticketUrl}" class="btn btn-outline-success d-flex align-items-center justify-content-between mb-2" target="_blank" download>
                                <span>
                                    <i class="ti ti-ticket me-2"></i>
                                    Ticket para ${reserva.persona.nombre}
                                </span>
                                <i class="ti ti-download"></i>
                            </a>
                        `;
                        ticketsContainer.innerHTML += ticketHtml;
                    });
                    
                    $('#reservaPublicaModal .timeline-event').addClass('d-none');
                    $('#timeline4').removeClass('d-none');

                    personasTemporales = [];
                    actualizarConteoPersonas();
                },
                error: function(xhr, status, error) {
                    $btn.prop('disabled', false).text('Confirmar Reserva');

                    /* console.log(xhr);
                    console.log(xhr.responseJSON.responseText);
                    console.log(xhr.responseJSON.message); */
                 

                    let title = 'Error en la Reserva';
                    let text = xhr.responseJSON.message;
                   

                    Swal.fire({
                        icon: 'error',
                        title: title,
                        html: text,
                        confirmButtonText: 'Cerrar'
                    });
                },
                complete: function() {
                    // Se ha movido la restauración del botón al manejador de errores
                }
            });
        });


        /* ------------------------------------------------------------------------ */
        // Lógica para recuperar un solo ticket usando un modal de Bootstrap
        // ------------------------------------------------------------------------
    
          
            // Evento para buscar el ticket dentro del modal
            $('#btn-buscar-ticket').on('click', function() {
                const $btn = $(this);
                const cedula = $('#cedulaInput').val().trim();
                const fechaNacimiento = $('#fechaNacimientoInput').val();
                
                // 1. Validar que los campos no estén vacíos
                if (!cedula || !fechaNacimiento) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Datos Incompletos',
                        text: 'Por favor, asegúrate de llenar ambos campos.',
                        confirmButtonText: 'Aceptar'
                    });
                    return;
                }

                // 2. Deshabilitar el botón para evitar múltiples clics
                $btn.prop('disabled', true).text('Buscando...');
                
                const data = {
                    id_ecoparque: ecoparqueId_GLOBAL,
                    cedula: cedula,
                    fecha_nacimiento: fechaNacimiento
                };
                
                // 3. Enviar la solicitud POST usando AJAX
                $.ajax({
                    url: `${API_URL_w}/tickets/recuperar`,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(data),
                    success: function(response) {

                        // Ocultar el modal de Bootstrap
                      //  recuperarTicketModal.hide();
                       // $('#recuperarTicketModal').modal('hide');

                        Swal.fire({
                            icon: 'success',
                            title: 'Ticket Encontrado',
                            html: `¡Tu ticket ha sido encontrado exitosamente! <br> Ahora puedes descargarlo.`,
                            confirmButtonText: 'Aceptar'
                        });

                        // 4. Mostrar el link de descarga
                        const ticketsContainer = document.getElementById('tickets_container_recuper');
                        ticketsContainer.innerHTML = ''; // Limpiar el contenedor anterior

                        const ticketUrl = `${API_URL_w}/tickets/pdf/${response.codigo_unico_reserva}`;
                        const ticketHtml = `
                           
                                <div class="ticket-card">
                                    <div class="ticket-header">
                                        Ticket de Entrada
                                    </div>
                                    <div class="ticket-info">
                                        <span>
                                            <i class="ti ti-ticket me-2"></i>
                                            ${response.persona.nombre}
                                        </span>
                                    </div>
                                    <div class="dashed-line"></div>
                                    <a href="${ticketUrl}" class="btn btn-outline-success d-flex align-items-center justify-content-between" target="_blank" download>
                                        <span>Descargar PDF</span>
                                        <i class="ti ti-download"></i>
                                    </a>
                                </div>
                            
                        `;
                        ticketsContainer.innerHTML += ticketHtml;

                        // Mostrar el contenedor de tickets si es necesario
                        //$('#timeline4').removeClass('d-none');
                    },
                    error: function(xhr, status, error) {
                        // Ocultar el modal de Bootstrap
                        // recuperarTicketModal.hide();
                        
                        let errorMessage = 'Ocurrió un error inesperado al buscar tu ticket.';
                        let title = 'Error en la Búsqueda';

                        // ✅ Manejo de errores específicos
                        if (xhr.status === 404) {
                            title = 'Ticket No Encontrado';
                            errorMessage = 'No se encontró un ticket para los datos proporcionados. Por favor, verifica que la información sea correcta.';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: title,
                            text: errorMessage,
                            confirmButtonText: 'Cerrar'
                        });
                    },
                    complete: function() {
                        // Restaurar el botón en cualquier caso
                        $btn.prop('disabled', false).text('Buscar Ticket');
                    }
                });
            });


             //CUANDO SE CIERRA  EL MODAL DE RESERVA
                recuperarTicketModal.addEventListener('hidden.bs.modal', function () {
                    location.reload();
                });

            recuperarTicketModal.addEventListener('show.bs.modal', function () {
                
                const recuperarTicketModalLabel = document.getElementById('recuperarTicketModalLabel');
                recuperarTicketModalLabel.innerHTML = "Recuperar Ticket : "+ecoparqueName_GLOBAL;
            });

           

             /* ------------------------------------------------------------------------ */
            // Lógica para Cancelar Reserva - Flujo de 2 pasos
            // ------------------------------------------------------------------------
            //$(document).ready(function() {
                // 💡 SOLUCIÓN AL ERROR: Declara la instancia del modal aquí
                //const cancelarReservaModal = new bootstrap.Modal(document.getElementById('cancelarReservaModal'));
                let codigoReservaGlobal = null; // Variable para almacenar el código de reserva temporalmente

                // Evento al hacer clic en el botón dentro del modal
                $('#btn-cancelar-reserva-final').on('click', function() {
                    const $btn = $(this);
                    const codigoReserva = $('#codigoReservaInput').val().trim();

                    if (!codigoReserva) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Campo Requerido',
                            text: 'Por favor, ingresa el código de reserva.',
                            confirmButtonText: 'Aceptar'
                        });
                        return;
                    }

                    $btn.prop('disabled', true).text('Buscando reserva...');

                    // ✅ Primer paso: Buscar la reserva y obtener sus detalles
                    $.ajax({
                        url: `${API_URL_w}/reservas/buscar/${codigoReserva}`,
                        method: 'GET',
                        success: function(reserva) {
                            // Almacena el código para el siguiente paso
                            codigoReservaGlobal = reserva.codigo_unico_reserva;

                            // 💡 Oculta el modal de Bootstrap antes de mostrar el de SweetAlert
                           // cancelarReservaModal.hide();
                           // $('#cancelarReservaModal').hide();

                            // ✅ Segundo paso: Confirmación del usuario con SweetAlert
                            Swal.fire({
                                title: '¿Estás seguro?',
                                icon: 'warning',
                                html: `
                                    <p>Se cancelará la siguiente reserva:</p>
                                    <ul style="list-style-type: none; padding: 0;">
                                        <li><strong>Código:</strong> ${reserva.codigo_unico_reserva}</li>
                                        <li><strong>Ecoparque:</strong> ${reserva.ecoparque.name}</li>
                                        <li><strong>Fecha:</strong> ${reserva.fecha}</li>
                                        <li><strong>Horario:</strong> ${reserva.horario.horario}</li>
                                    </ul>
                                `,
                                showCancelButton: true,
                                confirmButtonColor: '#d33',
                                cancelButtonColor: '#6c757d',
                                confirmButtonText: 'Sí, cancelar',
                                cancelButtonText: 'No, cerrar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // ✅ Tercer paso: Si el usuario confirma, proceder a la cancelación
                                    ejecutarCancelacion();
                                    $('#codigoReservaInput').val('');
                                } else {
                                    // Si el usuario cancela, restaurar el botón y el campo
                                    $btn.prop('disabled', false).text('Confirmar Cancelación');
                                    $('#codigoReservaInput').val('');
                                }
                            });
                        },
                        error: function(xhr) {
                            //cancelarReservaModal.hide(); // Oculta el modal si hay un error

                            let title = 'Error en la Búsqueda';
                            let errorMessage = 'Ocurrió un error inesperado al buscar la reserva.';

                            if (xhr.status === 404) {
                                title = 'Reserva No Encontrada';
                                errorMessage = 'El código de reserva no es válido o no existe.';
                            } else if (xhr.status === 400) {
                                title = 'No se puede cancelar';
                                errorMessage = xhr.responseJSON.message || 'La reserva ya fue cancelada o no es cancelable.';
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: title,
                                text: errorMessage,
                                confirmButtonText: 'Cerrar'
                            });
                        },
                        complete: function() {
                            // Se restaura el botón solo si el flujo de SweetAlert ha terminado
                            // Esto se maneja en el `.then()` del Swal.fire
                        }
                    });
                });

                // Función para ejecutar la llamada final de cancelación
                function ejecutarCancelacion() {
                    $.ajax({
                        url: `${API_URL_w}/reservas/cancelar`,
                        method: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({ codigo_unico_reserva: codigoReservaGlobal }),
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Reserva Cancelada!',
                                text: response.message,
                                confirmButtonText: 'Aceptar'
                            }).then(() => {
                               // window.location.reload();
                            });
                        },
                        error: function(xhr) {
                            let title = 'Error en la Cancelación';
                            let errorMessage = 'Ocurrió un error inesperado. Por favor, intenta de nuevo.';

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: title,
                                text: errorMessage,
                                confirmButtonText: 'Cerrar'
                            });
                        },
                        complete: function() {
                            // Restablece el botón después de la ejecución
                            $('#btn-cancelar-reserva-final').prop('disabled', false).text('Confirmar Cancelación');
                        }
                    });
                }
           // });

           $('#cancelarReservaModal').on('hidden.bs.modal', function() {
                // Limpia el valor del campo de entrada
                location.reload();
            });

           $('#cancelarReservaModal').on('show.bs.modal', function() {
                 const cancelarReservaModalLabel = document.getElementById('cancelarReservaModalLabel');
                 cancelarReservaModalLabel.innerHTML = 'Cancelar Reseva : '+ecoparqueName_GLOBAL;
            });


          



        /* ------------------------------------------------------------------------ */
    </script>
@endsection