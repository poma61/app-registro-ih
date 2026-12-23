<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Credencial | Innovación Humana</title>
    <style>
        :root {
            --primary-color: #d980f9;
            --success-color: #00b894; /* Ajustado a un verde más distintivo */
            --danger-color: #d63031;  /* Color para "Inválido" */
            --background-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --spacing-grid: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: var(--background-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .verification-card {
            background-color: var(--card-bg);
            width: 100%;
            max-width: 480px; /* Un poco más ancho para la info grid */
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            text-align: center;
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            padding: 25px 20px;
        }

        .header-danger {
            background-color: var(--danger-color);
        }

        .card-header h1 {
            font-size: 1.6rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .card-header p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 18px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 1rem;
            margin: 20px 0;
            letter-spacing: 0.5px;
        }

        .status-valid {
            background-color: #e8f8f5;
            color: var(--success-color);
            border: 1px solid #a3e4d7;
        }

        .status-invalid {
            background-color: #fadbd8;
            color: var(--danger-color);
            border: 1px solid #f5b7b1;
        }

        .status-badge svg {
            width: 22px;
            height: 22px;
            margin-right: 8px;
            fill: currentColor;
        }

        .user-profile {
            padding: 20px 25px;
            margin-top: 10px;
        }

        .profile-img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--card-bg);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            margin-top: -45px;
            background-color: #fff;
        }

        .user-name {
            font-size: 1.5rem;
            color: var(--text-main);
            margin: 15px 0 20px;
        }

        /* Secciones de Información */
        .info-section {
            border-top: 1px solid #f1f2f6;
            padding-top: 15px;
            margin-top: 15px;
            text-align: left;
        }

        .section-title {
            font-size: 0.85rem;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        /* Optimizando a CSS Grid Responsivo */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: var(--spacing-grid);
        }

        /* Grid Responsivo para pantallas de celular */
        @media (min-width: 380px) {
            .info-grid {
                grid-template-columns: 1fr 1fr;
            }
            .full-width {
                grid-column: span 2;
            }
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .info-value {
            font-size: 1rem;
            color: var(--text-main);
            font-weight: 500;
            line-height: 1.3;
        }

        .message-invalid {
            padding: 30px 20px;
            color: var(--text-muted);
            font-size: 1.1rem;
            line-height: 1.5;
        }

        .card-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #f1f2f6;
            padding: 15px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .code-text {
            font-family: 'Courier New', Courier, monospace;
            word-break: break-all;
            color: #b2bec3;
            margin-top: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="verification-card">
        
        @if(isset($member) && $member)
            <div class="card-header">
                <h1>Innovación Humana</h1>
                <p>Sistema de Registro</p>
            </div>

            <div class="status-badge status-valid">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                CREDENCIAL VÁLIDA
            </div>

            <div class="user-profile">
                <img src="{{ Storage::url($member->foto_credencial_path) }}" alt="Foto de perfil" class="profile-img">
                
                <h2 class="user-name">{{ $member->nombres }} {{ $member->apellidos }}</h2>

                <div class="info-section">
                    <h3 class="section-title">Datos Personales</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Cédula de Identidad</span>
                            <span class="info-value">{{ $member->ci }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Fecha Nacimiento</span>
                            <span class="info-value">{{\Carbon\Carbon::parse($member->fecha_nacimiento)->format('d/m/Y') }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Celular / Whatsapp</span>
                            <span class="info-value">{{ $member->n_celular }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Ocupación</span>
                            <span class="info-value">{{ $member->profesion_ocupacion }}</span>
                        </div>

                        <div class="info-item full-width">
                            <span class="info-label">Zona</span>
                            <span class="info-value">{{ $member->zona ?? 'No especificada' }}</span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h3 class="section-title">Información adicional</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Partido Político</span>
                            <span class="info-value">{{ $member->partido }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Rol</span>
                            <span class="info-value">{{ $member->rol }}</span>
                        </div>

                        <div class="info-item full-width">
                            <span class="info-label">Grupo / Macrodistrito</span>
                            <span class="info-value">{{ $member->apoyo_macrodistrito_grupo }}</span>
                        </div>

                        <div class="info-item full-width">
                            <span class="info-label">Responsable a cargo</span>
                            <span class="info-value">{{ $member->nombre_responsable }}</span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h3 class="section-title">Disponibilidad y Horario</h3>
                    <div class="info-grid">
                        <div class="info-item full-width">
                            <span class="info-label">Días que colabora</span>
                            <span class="info-value">
                                {{ is_array($member->dias_que_colabora) ? implode(', ', $member->dias_que_colabora) : $member->dias_que_colabora }}
                            </span>
                        </div>

                        <div class="info-item full-width">
                            <span class="info-label">Horario</span>
                            <span class="info-value">{{ $member->horarios }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <p>Código Persona:</p>
                <p class="code-text">{{ $member->codigo_persona }}</p>
            </div>

        @else
            <div class="card-header header-danger">
                <h1>Innovación Humana</h1>
                <p>Alerta de Seguridad</p>
            </div>

            <div class="status-badge status-invalid">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z"/>
                </svg>
                CREDENCIAL INVÁLIDA
            </div>

            <div class="user-profile">
                <div class="message-invalid">
                    <p>El código QR escaneado <strong>no existe</strong> en la base de datos o el registro ha sido dado de baja.</p>
                </div>
            </div>

            <div class="card-footer">
                <p>Por favor, contacte a coordinación general.</p>
            </div>
        @endif

    </div>

</body>
</html>