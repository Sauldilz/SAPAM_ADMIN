<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contrato {{ $contratos->contrato }}</title>
    <style>
        /* DomPDF friendly CSS */
        @page { margin: 28px 28px 22px 28px; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            line-height: 1.35;
        }

        /* Palette */
        :root{
            --blue-900: #0b2e59;
            --blue-700: #0f4c81;
            --blue-500: #1f78d1;
            --blue-100: #e8f2fb;
            --gray-100: #f3f4f6;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
        }

        .header {
            border: 2px solid var(--blue-900);
            padding: 10px 12px;
            border-radius: 8px;
            background: var(--blue-100);
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: middle; }
        .logo {
            width: 125px;
            height: 105px;
            object-fit: contain;
        }
        .title {
            font-size: 18px;
            font-weight: 700;
            color: var(--blue-900);
            text-transform: uppercase;
            letter-spacing: .3px;
            margin: 0 0 3px 0;
        }
        .subtitle {
            margin: 0;
            font-size: 12px;
            color: var(--gray-600);
        }
        .folio-box {
            text-align: right;
        }
        .folio {
            display: inline-block;
            border: 2px solid var(--blue-900);
            background: #fff;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 700;
            color: var(--blue-900);
            font-size: 13px;
        }
        .folio small {
            display: block;
            font-weight: 400;
            color: var(--gray-600);
            font-size: 10px;
            margin-top: 2px;
        }

        .section {
            margin-top: 14px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            overflow: hidden;
        }
        .section-title {
            background: var(--blue-700);
            color: white;
            padding: 6px 10px;
            font-weight: 700;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }
        .section-body {
            padding: 8px 10px 10px 10px;
            background: #fff;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2px;
        }
        .info-table td {
            padding: 6px 6px;
            border-bottom: 1px dashed var(--gray-300);
        }
        .info-table tr:last-child td{
            border-bottom: none;
        }
        .label {
            width: 28%;
            color: var(--gray-600);
            font-weight: 700;
        }
        .value {
            width: 72%;
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            color: white;
            background: var(--blue-500);
            text-transform: uppercase;
        }

        .note {
            font-size: 11px;
            color: var(--gray-600);
        }

        .terms {
            margin-top: 10px;
            font-size: 11.5px;
            text-align: justify;
            background: var(--gray-100);
            border: 1px solid var(--gray-300);
            padding: 8px 10px;
            border-radius: 6px;
        }

        .signatures {
            margin-top: 22px;
            width: 100%;
            border-collapse: collapse;
        }
        .signatures td {
            width: 50%;
            text-align: center;
            padding-top: 28px;
        }
        .line {
            border-top: 1px solid #111827;
            width: 80%;
            margin: 0 auto 6px auto;
        }

        .footer {
            position: fixed;
            bottom: -5px;
            left: 0; right: 0;
            font-size: 10px;
            color: var(--gray-600);
            text-align: center;
            border-top: 1px solid var(--gray-300);
            padding-top: 6px;
        }
        .footer .blue {
            color: var(--blue-900);
            font-weight: 700;
        }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="header">
        <table class="header-table">
            <tr>
                {{-- LOGO BERRIO (izquierda) --}}
                <td style="width:135px;">
                    @if(!empty($logoBerriozabalBase64))
                        <img class="logo" src="{{ $logoBerriozabalBase64 }}" alt="Logo Berriozábal">
                    @endif
                </td>

                {{-- TITULO --}}
                <td style="text-align:center; vertical-align:center;">
                    <h1 class="title">Contrato de Servicio</h1>
                    <p class="subtitle">
                        Sistema de Agua Potable y Alcantarillado Municipal<br>
                        Berriozábal, Chiapas. <br>
                        1a. Sur entre 6a. y 7a. Pte. Berriozábal, Chiapas.<br>
                        RFC SAP810904TG3<br>
                    </p>
                </td>


                {{-- LOGO SAPAM (derecha) + folio --}}
                <td style="width:260px; text-align:right;">
                    @if(!empty($logoSapamBase64))
                        <img class="logo" src="{{ $logoSapamBase64 }}" alt="Logo SAPAM" style="margin-bottom:4px;">
                    @endif

                    <div class="folio">
                        Contrato: {{ $contratos->contrato }}
                        
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- SECCIÓN: DATOS DEL CONTRATO --}}
    <div class="section">
        <div class="section-title">Datos del Contrato</div>
        <div class="section-body">
            <table class="info-table">
                <tr>
                    <td class="label">Tipo de contrato</td>
                    <td class="value">
                        {{ $contratos->tipoContrato->nombre ?? 'N/A' }}
                        
                    </td>
                    <td>
                        @if(($contratos->estado_contrato ?? '') === 'activo')
                            <span class="badge" style="margin-left:8px;">Activo</span>
                        @else
                            <span class="badge" style="margin-left:8px;background:#6b7280;">{{ $contratos->estado_contrato }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Fecha de inicio</td>
                    <td class="value">
                        {{ \Carbon\Carbon::parse($contratos->fecha_inicio)->format('d/m/Y') }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Costo</td>
                    <td class="value">
                        ${{ number_format($contratos->tipoContrato->costo_fijo ?? 0, 2) }} MXN
                    </td>
                    <td class="label">Tarifa mensual</td>
                    <td class="value">
                        ${{ number_format($contratos->tipoContrato->tarifa_mensual ?? 0, 2) }} MXN
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- SECCIÓN: vivienda->CONTRIBUYENTE --}}
    <div class="section">
        <div class="section-title">Datos del Contribuyente</div>
        <div class="section-body">
            <table class="info-table">
                <tr>
                    <td class="label">Tipo</td>
                    <td class="value">{{ strtoupper($vivienda->contribuyente->tipo ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <td class="label">Nombre / Razón social</td>
                    <td class="value">{{ $vivienda->contribuyente->nombre ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">RFC</td>
                    <td class="value">{{ $vivienda->contribuyente->rfc ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">CURP</td>
                    <td class="value">{{ $vivienda->contribuyente->curp ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Dirección</td>
                    <td class="value">{{ $vivienda->contribuyente->direccion ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Correo</td>
                    <td class="value">{{ $vivienda->contribuyente->correo ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Teléfono</td>
                    <td class="value">{{ $vivienda->contribuyente->telefono ?? 'N/A' }}</td>
                </tr>
                @if(!empty($vivienda->contribuyente->observacion))
                <tr>
                    <td class="label">Observaciones</td>
                    <td class="value">{{ $vivienda->contribuyente->observacion }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    {{-- SECCIÓN: VIVIENDA / SERVICIO --}}
    <div class="section">
        <div class="section-title">Datos de la Vivienda / Servicio</div>
        <div class="section-body">
            <table class="info-table">
                <tr>
                    <td class="label">Calle</td>
                    <td class="value">{{ $vivienda->calle ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Número</td>
                    <td class="value">{{ $vivienda->numero_casa ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Barrio / Colonia</td>
                    <td class="value">{{ $vivienda->barrio ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Código Postal</td>
                    <td class="value">{{ $vivienda->codigo_postal ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Lote / Manzana</td>
                    <td class="value">
                        Lote: {{ $vivienda->lote ?? 'N/A' }} &nbsp;&nbsp;|&nbsp;&nbsp;
                        Manzana: {{ $vivienda->manzana ?? 'N/A' }}
                    </td>
                </tr>
                @if(!empty($vivienda->descripcion))
                <tr>
                    <td class="label">Descripción</td>
                    <td class="value">{{ $vivienda->descripcion }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    {{-- TÉRMINOS CORTOS / NOTA --}}
    <div class="terms">
        <strong style="color: var(--blue-900);">Términos generales:</strong>
        El presente contrato acredita la prestación del servicio de agua potable y/o alcantarillado
        en el domicilio señalado. El contribuyente se compromete a cubrir las cuotas conforme a la
        tarifa vigente del tipo de contrato asignado. Cualquier modificación de datos deberá ser
        reportada en oficinas de SAPAM.
        <br><br>
        <span class="note">
            Este documento es una representación impresa del registro digital del contrato.
        </span>
    </div>

    {{-- FIRMAS --}}
    <table class="signatures">
        <tr>
            <td>
                <div class="line"></div>
                <strong>Contribuyente</strong><br>
                <span class="note">{{ $vivienda->contribuyente->nombre ?? '' }}</span>
            </td>
            <td>
                <div class="line"></div>
                <strong>Sebastían de Jesús Pérez López</strong><br>
                <span class="note">Nombre y firma</span>
            </td>
        </tr>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <span class="blue">SAPAM</span> · Contrato {{ $contratos->contrato }} · Impreso el
        {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
