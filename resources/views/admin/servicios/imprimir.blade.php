<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Recibo de Servicio</title>
    <style>
        /* DomPDF-friendly CSS */
        @page {
            margin: 20px 22px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
        }

        .blue {
            color: #0b5ed7;
        }

        .muted {
            color: #6b7280;
        }

        .small {
            font-size: 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .mb-4 {
            margin-bottom: 14px;
        }

        .mb-2 {
            margin-bottom: 8px;
        }

        .mt-2 {
            margin-top: 8px;
        }

        .mt-4 {
            margin-top: 14px;
        }

        .px-2 {
            padding-left: 8px;
            padding-right: 8px;
        }

        .py-2 {
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .header {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logos {
            width: 22%;
            vertical-align: middle;
        }

        .logos img {
            height: 60px;
        }

        .header-center {
            width: 56%;
            vertical-align: middle;
            text-align: center;
        }

        .header-right {
            width: 22%;
            vertical-align: middle;
        }

        .receipt-box {
            border: 2px solid #0b5ed7;
            border-radius: 8px;
            padding: 10px;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: .4px;
        }

        .section {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
        }

        .section-title {
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 6px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e5e7eb;
        }

        table.info {
            width: 100%;
            border-collapse: collapse;
        }

        table.info td {
            padding: 4px 6px;
            vertical-align: top;
        }

        table.info td.label {
            width: 28%;
            font-weight: bold;
            color: #111827;
        }

        table.info td.value {
            width: 72%;
        }

        table.detail {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        table.detail th,
        table.detail td {
            border: 1px solid #e5e7eb;
            padding: 6px;
        }

        table.detail th {
            background: #eff6ff;
            /* azul clarito */
            color: #0b5ed7;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: .3px;
        }

        .totals {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .totals td {
            padding: 5px 6px;
        }

        .totals .label {
            text-align: right;
            font-weight: bold;
        }

        .totals .value {
            text-align: right;
            width: 140px;
        }

        .grand-total {
            font-size: 14px;
            font-weight: bold;
            color: #0b5ed7;
            border-top: 2px solid #0b5ed7;
        }

        .footer {
            border-top: 1px dashed #cbd5e1;
            padding-top: 8px;
            margin-top: 10px;
        }

        .signatures {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .signatures td {
            width: 50%;
            text-align: center;
            padding-top: 28px;
        }

        .signature-line {
            border-top: 1px solid #111827;
            width: 70%;
            margin: 0 auto 4px;
        }

        .badge {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            background: #eff6ff;
            color: #0b5ed7;
            border: 1px solid #bfdbfe;
        }
    </style>
</head>

<body>

    {{-- ====== HEADER ====== --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="logos text-left">
                    @if($logoSapamBase64)
                        <img src="{{ $logoSapamBase64 }}" alt="SAPAM">
                    @endif
                </td>

                <td class="header-center">
                    <div style="font-size:15px; font-weight:bold;" class="blue">
                        SISTEMA DE AGUA POTABLE Y ALCANTARILLADO
                    </div>
                    <div style="font-size:13px; font-weight:bold;">
                        Recibo de Servicio
                    </div>
                    <div class="small muted">
                        Berriozábal, Chiapas
                    </div>
                </td>

                <td class="header-right text-right logos">
                    @if($logoBerriozabalBase64)
                        <img src="{{ $logoBerriozabalBase64 }}" alt="Berriozabal">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- ====== RECIBO BOX ====== --}}
    <div class="receipt-box mb-4">
        <table style="width:100%; border-collapse: collapse;">
            <tr>
                <td>
                    <div class="receipt-title">RECIBO DE PAGO DE SERVICIO</div>
                    <div class="muted small">Comprobante interno de servicio</div>
                </td>
                <td class="text-right">
                    <div><span class="muted">Folio:</span> <span class="blue"
                            style="font-weight:bold;">{{ $recibos->folio ?? '---' }}</span></div>
                    <div><span class="muted">Fecha emisión:</span>
                        {{ \Carbon\Carbon::parse($recibos->fecha_emision ?? now())->format('d/m/Y') }}</div>

                </td>
            </tr>
        </table>
    </div>

    {{-- ====== DATOS DEL CONTRATO / USUARIO ====== --}}
    <div class="section">
        <div class="section-title blue">Datos del Contrato</div>
        <table class="info">
            <tr>
                <td class="label">Contrato No.:</td>
                <td class="value">{{ $servicios->contrato->contrato ?? $servicios->id_contrato }}</td>

                <td class="label">Titular:</td>
                <td class="value">
                    {{ $servicios->contrato->vivienda->contribuyente->nombre ?? 'N/D' }}
                </td>
            </tr>
            <tr>
                <td class="label">CURP/RFC:</td>
                <td class="value">
                    {{ $servicios->contrato->vivienda->contribuyente->curp
    ? $servicios->contrato->vivienda->contribuyente->curp
    : ($servicios->contrato->vivienda->contribuyente->rfc ?? 'N/D') }}
                </td>

                <td class="label">Teléfono:</td>
                <td class="value">{{ $servicios->contrato->vivienda->contribuyente->telefono ?? 'N/D' }}</td>
            </tr>
            <tr>
                <td class="label">Dirección:</td>
                <td class="value" colspan="3">
                    @php
                        $viv = $servicios->contrato->vivienda ?? null;
                        $dir = $viv
                            ? ($viv->calle . ' #' . $viv->numero_casa . ', Barrio: ' . $viv->barrio)
                            : 'N/D';
                    @endphp
                    {{ $dir }}
                </td>
            </tr>
        </table>
    </div>

    {{-- ====== DETALLE DEL SERVICIO ====== --}}
    <div class="section">
        <div class="section-title blue">Detalle del Servicio</div>

        <table class="detail">
            <thead>
                <tr>
                    <th style="width:12%;">ID</th>
                    <th style="width:50%;">Descripción</th>
                    <th style="width:13%;">Costo</th>
                    <th style="width:25%;">Fechas</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">{{ $servicios->id_servicio }}</td>
                    <td>{{ $servicios->TipoServicio->descripcion }}</td>
                    <td class="text-right">$ {{ number_format($servicios->costo, 2) }}</td>
                    <td class="small">
                        <div><b>Programada:</b>
                            {{ \Carbon\Carbon::parse($servicios->fecha_programada)->format('d/m/Y') }}</div>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="mt-2 small muted">
            Estado actual: <b class="blue">{{ strtoupper($servicios->estado) }}</b>
        </div>
    </div>

    {{-- ====== DATOS DEL PAGO ====== --}}
    <div class="section">
        <div class="section-title blue">Datos del Pago</div>
        <table class="info">
            <tr>
                <td class="label">Método de pago:</td>
                <td class="value">{{ $pagos->metodo_pago }}</td>

                <td class="label">Concepto:</td>
                <td class="value">{{ $pagos->concepto_pago }}</td>
            </tr>
            <tr>
                <td class="label">Fecha de pago:</td>
                <td class="value">{{ \Carbon\Carbon::parse($pagos->fecha_pago)->format('d/m/Y H:i') }}</td>

            </tr>

            @if(!empty($pagos->observaciones))
                <tr>
                    <td class="label">Observaciones:</td>
                    <td class="value" colspan="3">{{ $pagos->observaciones }}</td>
                </tr>
            @endif
        </table>

        <table class="totals">
            <tr>
                <td class="label">Subtotal servicio:</td>
                <td class="value">$ {{ number_format($servicios->costo, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Monto recibido:</td>
                <td class="value">$ {{ number_format($pagos->monto_recibido, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Cambio:</td>
                <td class="value">$ {{ number_format($pagos->cambio ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td class="label grand-total">TOTAL PAGADO:</td>
                <td class="value grand-total">$ {{ number_format($pagos->monto_cobrado, 2) }}</td>
            </tr>
        </table>
    </div>

    {{-- ====== FIRMA ====== --}}
    <table class="signatures">
        <tr>
            <td>
                <div class="signature-line"></div>
                <div class="small muted">Firma del contribuyente</div>
            </td>
            <td>
                <div class="signature-line"></div>
                <div class="small muted">Firma y sello de SAPAM</div>
            </td>
        </tr>
    </table>

    {{-- ====== FOOTER ====== --}}
    <div class="footer small muted text-center">
        <div>
            Este recibo ampara el pago del servicio descrito. Conserve su comprobante.
        </div>
        <div class="mt-2">
            Folio: <b class="blue">{{ $recibos->folio ?? '---' }}</b> &nbsp;|&nbsp;
            Emitido: {{ \Carbon\Carbon::parse($recibos->fecha_emision ?? now())->format('d/m/Y') }}
        </div>
    </div>

</body>

</html>