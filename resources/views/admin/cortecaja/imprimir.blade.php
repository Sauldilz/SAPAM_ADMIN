<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Corte de Caja</title>

    <style>
        /* ================== DomPDF friendly ================== */
        @page { margin: 18px 22px; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111;
        }

        .header {
            width: 100%;
            margin-bottom: 8px;
            border-bottom: 1px solid #444;
            padding-bottom: 6px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td { vertical-align: middle; }
        .logo { width: 95px; height: auto; }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: .5px;
        }
        .subtitle {
            text-align: center;
            font-size: 11px;
            margin-top: 2px;
            color: #555;
        }

        .section { margin-top: 10px; }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 4px;
            padding: 4px 6px;
            background: #f0f0f0;
            border: 1px solid #ddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 5px 6px;
        }
        th {
            background: #fafafa;
            font-weight: bold;
        }

        .no-border td, .no-border th {
            border: none;
            padding: 2px 0;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .muted { color:#666; font-size: 10px; }

        .totals td {
            font-weight: bold;
            background: #fcfcfc;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 10px;
            border-radius: 3px;
            border: 1px solid #ccc;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0; right: 0;
            font-size: 10px;
            color: #666;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 4px;
        }
        .page-number:before {
            content: "Página " counter(page) " de " counter(pages);
        }
    </style>
</head>

<body>

{{-- ===================== HEADER ===================== --}}
<div class="header">
    <table class="header-table">
        <tr>
            <td style="width: 20%;">
                @if(!empty($logoSapamBase64))
                    <img class="logo" src="{{ $logoSapamBase64 }}" alt="Logo SAPAM">
                @endif
            </td>

            <td style="width: 60%;">
                <div class="title">CORTE DE CAJA</div>
                <div class="subtitle">
                    Caja ID: {{ $corte->id_caja ?? 'N/D' }} |
                    Folio Corte: {{ $corte->id_corte ?? $corte->id ?? 'N/D' }}
                </div>
            </td>

            <td style="width: 20%; text-align: right;">
                @if(!empty($logoBerriozabalBase64))
                    <img class="logo" src="{{ $logoBerriozabalBase64 }}" alt="Logo Berriozábal">
                @endif
            </td>
        </tr>
    </table>
</div>

{{-- ===================== DATOS GENERALES ===================== --}}
<div class="section">
    <div class="section-title">Datos del corte</div>
    <table>
        <tr>
            <th style="width: 20%;">Folio corte</th>
            <td style="width: 30%;">
                {{ $corte->id_corte ?? $corte->id ?? 'N/D' }}
            </td>

            <th style="width: 20%;">Estado</th>
            <td style="width: 30%;">
                <span class="badge">{{ strtoupper($corte->estado ?? 'N/D') }}</span>
            </td>
        </tr>
        <tr>
            <th>Fecha apertura</th>
            <td>{{ $corte->fecha_apertura ?? 'N/D' }}</td>

            <th>Fecha cierre</th>
            <td>{{ $corte->fecha_cierre ?? 'N/D' }}</td>
        </tr>
        <tr>
            <th>Usuario / Cajero</th>
            <td>
                {{ optional($corte->usuario)->name
                    ?? optional($corte->user)->name
                    ?? $corte->user_id
                    ?? 'N/D' }}
            </td>

            <th>Caja</th>
            <td>
                {{ optional($corte->cajas)->nombre_caja ?? $corte->id_caja ?? 'N/D' }}
            </td>
        </tr>
    </table>
</div>

{{-- ===================== RESUMEN MONETARIO (según tabla corte) ===================== --}}
<div class="section">
    <div class="section-title">Resumen monetario del corte</div>

    @php
        $saldoInicial   = (float)($corte->saldo_inicial ?? 0);
        $ingresosTotal  = (float)($corte->ingresos_total ?? 0);
        $egresosTotal   = (float)($corte->egresos_total ?? 0);
        $esperadoTotal  = (float)($corte->esperado_total ?? ($saldoInicial + $ingresosTotal - $egresosTotal));
        $contadoTotal   = (float)($corte->contado_total ?? 0);
        $diferencia     = (float)($corte->diferencia ?? ($contadoTotal - $esperadoTotal));
    @endphp

    <table>
        <thead>
            <tr>
                <th>Concepto</th>
                <th class="text-right">Monto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Saldo inicial</td>
                <td class="text-right">${{ number_format($saldoInicial, 2) }}</td>
            </tr>
            <tr>
                <td>Ingresos del periodo</td>
                <td class="text-right">${{ number_format($ingresosTotal, 2) }}</td>
            </tr>
            <tr>
                <td>Egresos del periodo</td>
                <td class="text-right">-${{ number_format($egresosTotal, 2) }}</td>
            </tr>
            <tr class="totals">
                <td>Total esperado</td>
                <td class="text-right">${{ number_format($esperadoTotal, 2) }}</td>
            </tr>
            <tr>
                <td>Total contado / entregado</td>
                <td class="text-right">${{ number_format($contadoTotal, 2) }}</td>
            </tr>
            <tr class="totals">
                <td>Diferencia</td>
                <td class="text-right">
                    ${{ number_format($diferencia, 2) }}
                    @if($diferencia > 0)
                        <span class="muted">(Sobrante)</span>
                    @elseif($diferencia < 0)
                        <span class="muted">(Faltante)</span>
                    @else
                        <span class="muted">(Cuadrado)</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>

{{-- ===================== PAGOS POR METODO ===================== --}}
<div class="section">
    <div class="section-title">Pagos por método de pago</div>
    <table>
        <thead>
            <tr>
                <th>Método</th>
                <th class="text-center" style="width: 18%;">Cantidad</th>
                <th class="text-right" style="width: 25%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pagosPorMetodo as $row)
                <tr>
                    <td>{{ strtoupper($row->metodo_pago ?? 'N/D') }}</td>
                    <td class="text-center">{{ $row->cantidad }}</td>
                    <td class="text-right">${{ number_format((float)$row->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center muted">Sin pagos en este corte</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ===================== PAGOS POR CONCEPTO ===================== --}}
<div class="section">
    <div class="section-title">Pagos por concepto</div>
    <table>
        <thead>
            <tr>
                <th>Concepto</th>
                <th class="text-center" style="width: 18%;">Cantidad</th>
                <th class="text-right" style="width: 25%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pagosPorConcepto as $row)
                <tr>
                    <td>{{ strtoupper($row->concepto_pago ?? 'N/D') }}</td>
                    <td class="text-center">{{ $row->cantidad }}</td>
                    <td class="text-right">${{ number_format((float)$row->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center muted">Sin pagos en este corte</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ===================== OBSERVACIONES (si existen) ===================== --}}
<div class="section">
    <div class="section-title">Observaciones</div>
    <table>
        <tr>
            <td style="height: 50px;">
                {{ $corte->observaciones ?? $corte->nota ?? 'Sin observaciones.' }}
            </td>
        </tr>
    </table>
</div>

{{-- ===================== FIRMAS ===================== --}}
<div class="section">
    <div class="section-title">Firmas</div>
    <table class="no-border">
        <tr>
            <td class="text-center" style="width: 50%; padding-top: 28px;">
                _______________________________<br>
                <span class="muted">Cajero(a)</span>
            </td>
            <td class="text-center" style="width: 50%; padding-top: 28px;">
                _______________________________<br>
                <span class="muted">Supervisor(a)</span>
            </td>
        </tr>
    </table>
</div>

{{-- ===================== FOOTER ===================== --}}
<div class="footer">
    <span class="page-number"></span>
    <div class="muted">
        Documento generado el {{ now()->format('Y-m-d H:i') }}
    </div>
</div>

</body>
</html>
