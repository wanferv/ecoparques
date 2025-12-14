@extends('layouts.tabler')

@section('title', 'Dashboard')



@section('content')
<div class="container-xl">
    <div class="row row-deck">
        <div class="col-lg-4 mb-3">
            <div class="card text-white" style="background-color: #14288c">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="row mb-2" >
                                <div class="col-12 mb-3">
                                    <h2 class="mb-1" id="user-name2">Bienvenido, </h2>
                                </div>
                            </div>

                            <div class="row mb-2" >
                                <div class="col-6 mb-3 text-justify">
                                    <p class="text-white mb-2 text-justify">
                                        Bienvenido al Sistema de Ecoparques, una plataforma para gestionar reservas, pagos y servicios de forma ágil y segura.
                                    </p>
                                </div>
                                 <div class="col-6 mb-3">

                                     <div class="ms-auto">
                                        <img src="{{ asset('images/personaje.png') }}" alt="Personaje" height="640">
                                    </div>
                                   
                                </div>
                             </div>
                              <div class="d-flex align-items-center mb-2">
                                        <img src="{{ asset('images/fondo1.png') }}" alt="Tiempo" height="50" width="50">
                                    </div>
                            <p class="text-white small">
                                Abiertos    de lunes a viernes de 8:00 a.m. a 5:00 p.m.<br>
                                Sábados, domingos y festivos de 8:00 a.m. a 4:00 p.m.<br>
                                <strong>Teléfono:</strong> 1234567890<br>
                                <strong>Correo electrónico:</strong> contacto@ecoparques    <br>  
                            </p>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <p class="h3 mb-2 ">INGRESASTE AL MÓDULO:</p>
                    <div class="my-3">
                        <img src="{{ asset('images/ecoparques.png') }}" alt="Plan de Desarrollo" height="80">
                    </div>
                    <p class="text-muted small">
                        Aquí encontrarás:<br>
                        Gestiona reservas, pagos y servicios de manera eficiente y segura en los ecoparques.
                    </p>
                </div>
            </div>
        </div>
  
            <div class="col-lg-3 mb-3">
                {{-- Bloque: ocupación actual por ecoparque (renderizado server-side para mostrar datos iniciales) --}}
                    @php
                        // Obtener datos iniciales desde el servicio (puede ajustarse si prefieres inyectar el servicio desde el controlador)
                        try {
                            $reservaService = new \App\Services\Ecoparques\ReservaService();
                            $ocupaciones = $reservaService->ocupacionActualPorEcoparque();
                        } catch (\Exception $e) {
                            $ocupaciones = [];
                        }
                    @endphp
                    <div class="col-12 mb-3">
                        <div class="card">
                            <div class="card-header bg-light    "><h3 class="card-title " title="Ocupación actual por Ecoparque">Ocupación actual</h3></div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($ocupaciones as $o)
                                        <div class="col-12 text-center mb-3">
                                            <div class="font-weight-medium">{{ $o['name'] ?? 'Ecoparque' }}</div>
                                            {{-- Indicador SVG circular con texto centrado --}}
                                            <div class="ocupacion-indicator" style="display:inline-block">
                                                <svg data-ecoparque-id="{{ $o['id'] }}" width="5rem" height="5rem" viewBox="0 0 100 100" role="img" aria-label="Ocupación {{ $o['name'] }}">
                                                    <circle cx="50" cy="50" r="45" stroke="#e9ecef" stroke-width="5" fill="none"></circle>
                                                    <circle class="ocupacion-ring" cx="50" cy="50" r="45" stroke="#206bc4" stroke-width="5" fill="none" stroke-dasharray="282.74" stroke-dashoffset="282.74" style="transform: rotate(-90deg); transform-origin: 50% 50%; transition: stroke-dashoffset 0.7s ease;"></circle>
                                                    <text class="ocupacion-text" x="50%" y="55%" dominant-baseline="middle" text-anchor="middle" font-size="16px" fill="#206bc4">{{ $o['count'] ?? 0 }}</text>
                                                </svg>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                {{-- ----------------- --}}
            </div>  
    </div>

    {{-- tablas  de reservas --}}
    <div class="row row-deck">
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header bg-light"><h3 class="card-title">Comparativo de Ecoparques</h3></div>
                <div class="card-body p-2">
                    
                    <div class="text-center mb-4">
                        <h4 class="text-muted">Estadísticas del Año <span id="anio-actual"></span></h4>
                    </div>


                    <div class="row row-deck">
                        <div id="bloque-dashboard" style="display:none;">
                            <div class="row mb-4">
                                <!-- Reservas realizadas -->
                                <div class="col-md-6">
                                    <div class="card mb-3">
                                        <div class="card-header bg-light"><b>Comparativo de Reservas Realizadas</b></div>
                                        <div class="card-body">
                                            <div class="ratio ratio-16x9">
                                                <canvas id="chart-comparativo"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Asistencias (Ingresos) -->
                                <div class="col-md-6">
                                    <div class="card mb-3">
                                        <div class="card-header bg-light"><b>Comparativo de Asistencias</b></div>
                                        <div class="card-body">
                                            <div class="ratio ratio-16x9">
                                                <canvas id="chart-ingresos"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                {{-- fin  grafica --}}
                        </div>
                </div>
            </div>
        </div>
                
    </div>




</div>
@endsection

@section('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/countup.js@2.0.7/dist/countUp.umd.js"></script>
        <script>

              // Llenar select de años (últimos 5 años)
                var anioActual = new Date().getFullYear();
                for(var y = anioActual; y >= anioActual-5; y--) {
                    $('#anio').append('<option value="'+y+'">'+y+'</option>');
                }

                
        (function () {
            // Configuración
            const API_URL = '/api/v1/reportes/ocupacion-actual';
            const POLL_INTERVAL_MS = 7000; // intervalo de sondeo
            // Si necesitas pasar un token desde el servidor, expónlo en window.ECOPARQUES_SANCTUM_TOKEN
            window.ECOPARQUES_SANCTUM_TOKEN = window.ECOPARQUES_SANCTUM_TOKEN || null;

            const toInt = v => { const n = parseInt(v, 10); return Number.isFinite(n) ? n : 0; };

            // Máxima capacidad para representar el anillo (si no hay dato real)
            const MAX_CAPACITY = 100; // ajustar si conoces la capacidad real de ecoparques

            function collectTargets() {
                const nodes = document.querySelectorAll('svg[data-ecoparque-id]');
                const map = new Map();
                nodes.forEach(node => {
                    const id = node.getAttribute('data-ecoparque-id');
                    if (!id) return;
                    map.set(String(id), node);
                });
                return map;
            }

             

            function animateTo(svgNode, newVal) {
                // svgNode es el <svg> que contiene <text class="ocupacion-text"> y circle.ocupacion-ring
                const textNode = svgNode.querySelector('.ocupacion-text');
                const ring = svgNode.querySelector('.ocupacion-ring');
                const start = toInt(textNode ? (textNode.textContent || textNode.innerText) : 0);
                const end = toInt(newVal);

                // Actualizar texto (CountUp.js si está disponible)
                if (window.CountUp && typeof window.CountUp === 'function' && textNode) {
                    try {
                        if (textNode._countupInstance && textNode._countupInstance.update) {
                            textNode._countupInstance.update(end);
                        } else {
                            const opts = { duration: 1.0, useEasing: true, separator: ',' };
                            const cu = new CountUp(textNode, end, opts);
                            if (!cu.error) { cu.start(); textNode._countupInstance = cu; }
                            else { textNode.textContent = String(end); }
                        }
                    } catch (e) {
                        textNode.textContent = String(end);
                    }
                } else if (textNode) {
                    // Fallback simple por frames
                    if (start === end) {
                        textNode.textContent = String(end);
                    } else {
                        const duration = 700;
                        const steps = Math.max(6, Math.round(duration / 40));
                        const stepVal = (end - start) / steps;
                        let i = 0;
                        function step() {
                            i++;
                            const cur = Math.round(start + stepVal * i);
                            textNode.textContent = cur.toLocaleString();
                            if (i < steps) requestAnimationFrame(step);
                            else textNode.textContent = end.toLocaleString();
                        }
                        requestAnimationFrame(step);
                    }
                }

                // Actualizar anillo (stroke-dashoffset)
                if (ring) {
                    const circumference = 2 * Math.PI * 45; // r=45
                    const ratio = Math.max(0, Math.min(1, end / MAX_CAPACITY));
                    const offset = circumference * (1 - ratio);
                    ring.style.strokeDashoffset = String(offset.toFixed(2));
                }
            }

            // Función para obtener el token del localStorage
            function getToken() {
                return localStorage.getItem('sanctum_token');
            }

            async function fetchOccupancy() {
                const targets = collectTargets();
                if (targets.size === 0) return;

                const token = getToken();
                if (!token) {
                    console.warn('No hay token de autenticación disponible');
                    return;
                }

                const headers = { 
                    'Accept': 'application/json', 
                    'Authorization': 'Bearer ' + token 
                };

                try {
                    const res = await fetch(API_URL, { headers, credentials: window.ECOPARQUES_SANCTUM_TOKEN ? 'same-origin' : 'include' });
                    if (!res.ok) {
                        console.warn('ocupacion-actual: respuesta', res.status);
                        return;
                    }
                    const json = await res.json();
                    const items = json.data || json || [];
                    const counts = new Map();
                    items.forEach(it => {
                        const id = String(it.id ?? it.ecoparque_id ?? (it.ecoparque && it.ecoparque.id) ?? '');
                        if (!id) return;
                        const count = toInt(it.ocupacion_actual ?? it.count ?? it.cantidad ?? 0);
                        counts.set(id, count);
                    });

                    targets.forEach((node, id) => {
                        const newVal = counts.has(id) ? counts.get(id) : 0;
                        animateTo(node, newVal);
                    });
                } catch (err) {
                    console.error('ocupacion-actual: error fetch', err);
                }
            }

            function startPolling() {
                fetchOccupancy();
                setInterval(fetchOccupancy, POLL_INTERVAL_MS);
            }

            window.EcoparquesOccupancy = {
                start: startPolling,
                fetchNow: fetchOccupancy,
                setToken: function (token) { window.ECOPARQUES_SANCTUM_TOKEN = token; }
            };

            // Iniciar solo si hay un token disponible
            function init() {
                if (!getToken()) {
                    console.warn('No hay token de autenticación. La ocupación no se actualizará.');
                    return;
                }
                startPolling();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();

        // Scripts para las gráficas comparativas
        $(function() {
            let chartComparativo, chartIngresos;
            const anioActual = new Date().getFullYear();
            
            // Mostrar el año actual en el título
            $('#anio-actual').text(anioActual);
            
            // Mostrar el dashboard
            $('#bloque-dashboard').show();
            
            function renderTable(selector, data) {
                if(!data || !data.length || !window._meses) {
                    $(selector).html('<tr><td colspan="99" class="text-center text-muted">Sin datos disponibles</td></tr>');
                    return;
                }
                const meses = window._meses;
                let html = '<thead><tr><th>Ecoparque</th>';
                meses.forEach(m => html += '<th>' + m + '</th>');
                html += '<th class="bg-light fw-bold">Total</th></tr></thead><tbody>';
                
                data.forEach(row => {
                    html += '<tr>';
                    html += '<td class="fw-bold">' + (row.Ecoparque || '') + '</td>';
                    meses.forEach(m => html += '<td class="text-end">' + (row[m] || 0).toLocaleString() + '</td>');
                    html += '<td class="text-end bg-light fw-bold">' + (row.Total || 0).toLocaleString() + '</td>';
                    html += '</tr>';
                });
                html += '</tbody>';
                $(selector).html(html);
            }

            // Configuración común para los gráficos
            const chartConfig = {
                type: 'line',
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(255,255,255,0.95)',
                            titleColor: '#1e293b',
                            bodyColor: '#1e293b',
                            borderColor: '#e2e8f0',
                            borderWidth: 1,
                            padding: 10,
                            boxPadding: 5
                        }
                    },
                    scales: {
                        x: { 
                            grid: { display: false },
                            title: { display: true, text: 'Mes' }
                        },
                        y: { 
                            beginAtZero: true,
                            grid: { borderDash: [2,2] },
                            title: { display: true, text: 'Cantidad' }
                        }
                    }
                }
            };

            // Cargar datos del año actual
            function cargarDatosComparativos() {
                const params = 'anio=' + anioActual;

                // Cargar datos de reservas
                const ajaxReservas = $.ajax({
                    url: '/api/v1/reportes/comparativo-ecoparques?' + params,
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    success: function(data) {
                        $('#bloque-dashboard').fadeIn();
                        if(chartComparativo) chartComparativo.destroy();
                        if(data.labels && data.datasets) {
                            chartComparativo = new Chart(
                                document.getElementById('chart-comparativo'),
                                { ...chartConfig, data: data }
                            );
                        }
                    }
                });

                // Cargar datos de ingresos
                const ajaxIngresos = $.ajax({
                    url: '/api/v1/reportes/comparativo-ingresos?' + params,
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    success: function(data) {
                        if(chartIngresos) chartIngresos.destroy();
                        if(data.labels && data.datasets) {
                            chartIngresos = new Chart(
                                document.getElementById('chart-ingresos'),
                                { ...chartConfig, data: data }
                            );
                        }
                    }
                });

                // Cuando ambas llamadas terminen
                $.when(ajaxReservas, ajaxIngresos).always(function() {
                    console.log('Datos cargados correctamente');
                });
            }

            // Cargar datos al iniciar
            cargarDatosComparativos();
        });
        </script>
@endsection


