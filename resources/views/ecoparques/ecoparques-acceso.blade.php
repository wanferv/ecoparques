{{-- @extends('layouts.public') --}}
@extends('layouts.tabler')

@section('title', 'Control de Acceso')

@section('content')
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f2f5 0%, #d8e3ec 100%);
        }
        .qr-scanner-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }
        .scanner-box {
            width: 100%;
            max-width: 400px;
            aspect-ratio: 1 / 1;
            border: 2px solid #ccc;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        #qr-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10;
        }
        .scanner-frame {
            width: 75%;
            height: 75%;
            border: 2px solid #007bff;
            box-shadow: 0 0 0 1000px rgba(0, 0, 0, 0.5);
        }
        h1 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 20px;
            text-align: center;
        }
        .controls {
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }
        .status-message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            display: block;
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        .status-message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-message.info {
            background-color: #cce5ff;
            color: #004085;
            border: 1px solid #b8daff;
        }
    </style>

    <div class="qr-scanner-container">
        <h1>Lector de Código QR</h1>
        <div id="status-message" class="status-message">estado</div>
        <div class="scanner-box">            
            <div id="qr-reader" style="width:100%"></div>
        </div>

        <div class="type-selection mt-4">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="accessType" id="ingresoRadio" value="ingreso" checked>
                <label class="form-check-label" for="ingresoRadio">
                    <i class="ti ti-login"></i> Ingreso
                </label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="accessType" id="salidaRadio" value="salida">
                <label class="form-check-label" for="salidaRadio">
                    <i class="ti ti-logout"></i> Salida
                </label>
            </div>
        </div>
        
        <div class="controls mt-4">
            <button id="start-scan-btn" class="btn btn-primary">
                <i class="ti ti-qrcode"></i> Iniciar Lectura
            </button>
            <button id="stop-scan-btn" class="btn btn-danger" disabled>
                <i class="ti ti-hand-stop"></i> Detener Lectura
            </button>
        </div>
        

        <audio id="successSound" src="{{ asset('audio/success.mp3') }}" preload="auto"></audio>
        <audio id="errorSound" src="{{ asset('audio/error.mp3') }}" preload="auto"></audio>
    </div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // URL base de tu API
            const API = '{{ config("app.api_url") }}';
            const token = () => localStorage.getItem('sanctum_token');

            // Variables de estado
            let isScanning = false;
            let isProcessing = false;
            let html5QrCode = null;

            // Elementos del DOM
            // 💡 Ahora estas variables se asignarán después de que el DOM esté listo
            const startScanBtn = document.getElementById('start-scan-btn');
            const stopScanBtn = document.getElementById('stop-scan-btn');
            const statusMessage = document.getElementById('status-message');

            // Elementos de audio
            const successSound = document.getElementById('successSound');
            const errorSound = document.getElementById('errorSound');

            // Manejador de éxito al escanear
            function onScanSuccess(decodedText, decodedResult) {
                if (!isProcessing) {
                    isProcessing = true;
                    statusMessage.textContent = 'Código detectado, procesando...';
                    statusMessage.className = 'status-message info';
                    statusMessage.style.display = 'block';
                    
                    registrarAcceso(decodedText);
                    
                    setTimeout(() => {
                        isProcessing = false;
                        statusMessage.style.display = 'none';
                    }, 3000); 
                }
            }

            // Manejador de errores
            const onScanError = (errorMessage) => {
                if (errorMessage === 'QR code parse error, error = D: No MultiFormat Readers were able to detect the code.') {
                    return;
                }
                
                if (errorMessage.includes("NotAllowedError") || errorMessage.includes("Permission denied")) {
                    statusMessage.textContent = 'Error: Permiso de cámara denegado. Por favor, permite el acceso a la cámara en la configuración de tu navegador.';
                    statusMessage.className = 'status-message error';
                    statusMessage.style.display = 'block';
                    isScanning = false;
                    startScanBtn.disabled = false;
                    stopScanBtn.disabled = true;
                }
            };
            
            // 💡 AHORA LOS EVENT LISTENERS SOLO SE AGREGARÁN SI LOS ELEMENTOS EXISTEN
            if (startScanBtn) {
                startScanBtn.addEventListener('click', () => {
                    if (!isScanning) {
                        isScanning = true;
                        startScanBtn.disabled = true;
                        stopScanBtn.disabled = false;
                        
                        html5QrCode = new Html5QrcodeScanner(
                            "qr-reader",
                            { 
                                fps: 10, 
                                qrbox: { width: 250, height: 250 },
                                disablePound: true
                            },
                            false
                        );

                        html5QrCode.render(onScanSuccess, onScanError);
                        statusMessage.style.display = 'none';
                    }
                });
            } else {
                console.error("No se encontró el botón de 'start-scan-btn'.");
            }
            
            if (stopScanBtn) {
                stopScanBtn.addEventListener('click', () => {
                    if (isScanning) {
                        isScanning = false;
                        startScanBtn.disabled = false;
                        stopScanBtn.disabled = true;
                        
                        html5QrCode.clear().catch(err => {
                            console.error("Error al detener el escáner:", err);
                        });
                        statusMessage.style.display = 'none';
                    }
                });
            } else {
                 console.error("No se encontró el botón de 'stop-scan-btn'.");
            }

            // Servicio para registrar acceso
            function registrarAcceso(codigo) {
                const accessType = document.querySelector('input[name="accessType"]:checked').value;

                $.ajax({
                    url: `${API}/ecoparques/registrar-acceso`,
                    method: 'POST',
                    contentType: 'application/json',
                    headers: { 'Authorization': 'Bearer ' + token()  },
                    data: JSON.stringify({ 
                        codigo_unico_reserva: codigo,
                        tipo_acceso: accessType
                    }),
                    success: function(response) {
                        successSound.play();
                        statusMessage.textContent = response.message;
                        statusMessage.className = 'status-message success';
                        statusMessage.style.display = 'block';
                    },
                    error: function(xhr) {
                        errorSound.play();
                        const errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error inesperado.';
                        statusMessage.textContent = errorMessage;
                        statusMessage.className = 'status-message error';
                        statusMessage.style.display = 'block';
                    },
                    complete: function() {
                        setTimeout(() => {
                            statusMessage.style.display = 'none';
                        }, 4000);
                    }
                });
            }
        });
    </script>
@endsection