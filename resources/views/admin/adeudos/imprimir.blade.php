<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Recibo {{ optional($recibo)->folio ?? $pago->id_pago }}</title>
    <style>
        @page {
            margin: 15px 15px 12px 15px;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            line-height: 1.35;
        }

        :root {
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

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
        }

        /* un pelín más grande para que luzca */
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
            margin-top: 12px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            overflow: hidden;
        }

        .section-title {
            background: var(--blue-700);
            color: #fff;
            padding: 6px 10px;
            font-weight: 700;
            font-size: 12.5px;
            text-transform: uppercase;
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

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .label {
            width: 30%;
            color: var(--gray-600);
            font-weight: 700;
        }

        .value {
            width: 70%;
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            color: #fff;
            background: var(--blue-500);
            text-transform: uppercase;
        }

        .totals {
            margin-top: 10px;
            border: 2px solid var(--blue-900);
            background: #fff;
            border-radius: 8px;
            padding: 8px 10px;
        }

        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 4px 0;
        }

        .totals-table .big {
            font-size: 15px;
            font-weight: 800;
            color: var(--blue-900);
        }

        .signatures {
            margin-top: 18px;
            width: 100%;
            border-collapse: collapse;
        }

        .signatures td {
            width: 50%;
            text-align: center;
            padding-top: 26px;
        }

        .line {
            border-top: 1px solid #111827;
            width: 80%;
            margin: 0 auto 6px auto;
        }

        .footer {
            position: fixed;
            bottom: -5px;
            left: 0;
            right: 0;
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
    <table class="signatures">
        <div class="foot" style="text-align:center">
            Reportes: Centro: 961 545 1165 · Mirador: 961 545 1186 · Maya: 961 212 8665
        </div>
    </table>
    {{-- ================= HEADER ================= --}}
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
                <td style="text-align:center; vertical-align:middle;">
                    <h1 class="title">Recibo de Pago</h1>
                    <p class="subtitle">
                        Sistema de Agua Potable y Alcantarillado Municipal<br>
                        Berriozábal, Chiapas. <br>
                        1a. Sur entre 6a. y 7a. Pte. Berriozábal, Chiapas.<br>
                        RFC SAP810904TG3<br>
                        Comprobante oficial de pago
                    </p>
                </td>


                {{-- LOGO SAPAM (derecha) + folio --}}
                <td style="width:260px; text-align:right;">
                    @if(!empty($logoSapamBase64))
                        <img class="logo" src="{{ $logoSapamBase64 }}" alt="Logo SAPAM" style="margin-bottom:4px;">
                    @endif

                    <div class="folio">
                        Folio: {{ optional($recibo)->folio ?? $pago->id_pago }}
                        <small>
                            Fecha:
                            {{ \Carbon\Carbon::parse($pago->fecha_pago ?? $pago->created_at)->format('d/m/Y H:i') }}
                        </small>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ================= DATOS DEL SERVICIO ================= --}}
    @php
        $primerAdeudo = optional($pagoDeudas->first())->adeudo;
        $contrato = optional($primerAdeudo)->contrato;
        $contribuyente = optional($contrato)->vivienda->contribuyente;
        $vivienda = optional($contrato)->vivienda;
    @endphp

    <div class="section">
        <div class="section-title">Datos del Servicio</div>
        <div class="section-body">
            <table class="info-table">
                <tr>
                    <td class="label">Contrato</td>
                    <td class="value">{{ optional($contrato)->contrato ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Contribuyente</td>
                    <td class="value">{{ optional($contribuyente)->nombre ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Dirección del servicio</td>
                    <td class="value">
                        {{ optional($vivienda)->calle ?? '' }}
                        #{{ optional($vivienda)->numero_casa ?? '' }},
                        {{ optional($vivienda)->barrio ?? '' }},
                        CP {{ optional($vivienda)->codigo_postal ?? '' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ================= DETALLE DE ADEUDOS PAGADOS ================= --}}
    <div class="section">
        <div class="section-title">Detalle de Adeudos Pagados</div>
        <div class="section-body">

            <table class="info-table">
                <tr>
                    <td class="label">Suministro de Agua</td>
                    <td class="value">
                        {{ $rangoMesesPagados }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Total pagado</td>
                    <td class="value">
                        ${{ number_format($totalAplicado ?? 0, 2) }} MXN
                    </td>
                </tr>

                <tr>
                    <td class="label">Saldo restante</td>
                    <td class="value">
                        ${{ number_format($saldoRestante ?? 0, 2) }} MXN
                    </td>
                </tr>
            </table>

        </div>
    </div>

    {{-- ================= DATOS DEL PAGO ================= --}}
    <div class="section">
        <div class="section-title">Datos del Pago</div>
        <div class="section-body">
            <table class="info-table">
                <tr>
                    <td class="label">Método</td>
                    <td class="value">{{ $pago->metodo_pago ?? $pago->tipo_pago ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Observaciones</td>
                    <td class="value">{{ $pago->observaciones ?? '(A petición del usuario)' }}</td>
                </tr>
            </table>

            @php
                // Total aplicado por los PagoDeudas del mismo id_pago
                $totalAplicado = $pagoDeudas->sum(fn($pd) => $pd->monto_aplicado ?? 0);

                // Subtotal: usa monto_total/subtotal si existe, si no toma el aplicado
                $subtotal = $pago->monto_recibido ?? $pago->subtotal ?? $totalAplicado;

                // Cambio si existe en pagos
                $cambio = $pago->cambio ?? 0;
            @endphp

            <div class="totals">
                <table class="totals-table">
                    <tr>
                        <td class="t-label">Importe Recibido:</td>
                        <td class="t-value">$ {{ number_format($subtotal, 2) }} MXN</td>
                    </tr>
                    <tr>
                        <td class="t-label">Cambio:</td>
                        <td class="t-value">$ {{ number_format($cambio, 2) }} MXN</td>
                    </tr>
                    <tr>
                        <td class="t-label" style="font-size:13px;">Total pagado:</td>
                        <td class="t-value big" style="font-size:13px;">
                            $ {{ number_format($totalAplicado, 2) }} MXN
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- ================= FIRMAS ================= --}}
    <table class="signatures">
        <div class="foot" style="text-align:center">
            Centro de pago abierto de lunes a viernes de 8:00 A.M. a 4:00 P.M. · Sábado de 9:00 A.M. a 2:00 P.M.
        </div>
    </table>

    {{-- ================= FOOTER ================= --}}
    <div class="footer">
        <span class="blue">SAPAM</span> · Recibo {{ optional($recibo)->folio ?? $pago->id_pago }}
        · Impreso el {{ now()->format('d/m/Y H:i') }}
    </div>

</body>

</html>