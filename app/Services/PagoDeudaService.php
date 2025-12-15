<?php

namespace App\Services;

use App\Models\Contrato;
use App\Models\Pago;
use App\Models\Adeudo;
use App\Models\PagoDeuda;
use App\Models\Recibo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PagoDeudaService
{
    public function pagarAdeudos(int $idContrato, float $montoRecibido, array $dataPago)
    {
        return DB::transaction(function () use ($idContrato, $montoRecibido, $dataPago) {
            $upper = fn($v) => $v ? mb_strtoupper($v) : null;

            $user = Auth::user();
            if (!$user || !$user->id_caja) {
                throw new \Exception("El usuario no tiene caja asignada.");
            }
            $contrato = $dataPago['contrato'];

            $modo = $dataPago['modo_pago'] ?? 'todo';

            // monto que se va a aplicar a adeudos
            $montoAplicado = $montoRecibido;

            if ($modo === 'abono') {
                $montoAplicado = (float) ($dataPago['abono_deseado'] ?? 0);
                if ($montoAplicado <= 0) {
                    throw new \Exception("Abono inválido.");
                }
            }

            if ($modo === 'meses') {
                // aquí NO calculas aún, se calcula con los adeudos seleccionados abajo
                $montoAplicado = 0;
            }

            // traer adeudos
            $query = Adeudo::where('id_contrato', $idContrato)
                ->whereIn('estado', ['PENDIENTE', 'PARCIAL'])
                ->orderBy('mes_anio')
                ->lockForUpdate();

            if ($modo === 'meses') {
                $ids = $dataPago['adeudos_seleccionados'] ?? [];
                if (empty($ids)) {
                    throw new \Exception("No se seleccionaron meses.");
                }
                $query->whereIn('id_adeudo', $ids);
            }

            $adeudos = $query->get();

            // si es meses, suma el saldo de los seleccionados para saber cuánto se cobra
            if ($modo === 'meses') {
                $montoAplicado = $adeudos->sum('saldo');
            }

            // calcular cambio (lo que sobra del recibido)
            $cambio = max(0, $montoRecibido - $montoAplicado);

            // 1) pago cabecera
            $pago = Pago::create([
                'concepto_pago' => 'DEUDA',
                'metodo_pago' => $upper($dataPago['metodo_pago']),
                'fecha_pago' => now(),
                'monto_cobrado' => $montoAplicado,
                'monto_recibido' => $montoRecibido,  // lo que se cobra
                'cambio' => $cambio,         // 👈 ya no falla
                'observaciones' => $upper($dataPago['observaciones'] ?? null),
                'id_caja' => $user->id_caja,
                'user_id' => $user->id,
                'id_servicio' => null,
            ]);

            // ... aquí tu foreach igual pero usando $montoAplicado como restante
            $restante = $montoAplicado;
            $ultimaFechaAdeudoPAgado = null;
            $adeudosPagadosEnEstePago = []; // para quedarnos con sus fechas

            foreach ($adeudos as $adeudo) {
                if ($restante <= 0)
                    break;

                $aplicar = min($adeudo->saldo, $restante);

                PagoDeuda::create([
                    'id_pago' => $pago->id_pago,
                    'id_adeudo' => $adeudo->id_adeudo,
                    'monto_aplicado' => $aplicar,
                    'fecha' => now(),
                ]);

                $adeudo->saldo -= $aplicar;

                if ($adeudo->saldo <= 0) {
                    $adeudo->estado = 'PAGADO';
                    $adeudo->saldo = 0;

                    // guardamos su fecha (mes_anio)
                    $adeudosPagadosEnEstePago[] = $adeudo->mes_anio;
                } else {
                    $adeudo->estado = 'PARCIAL';
                }
                $adeudo->save();

                $restante -= $aplicar;
            }
            if (!empty($adeudosPagadosEnEstePago)) {

                // tomar el mes_anio más reciente que quedó PAGADO
                $ultimaFechaAdeudoPagado = collect($adeudosPagadosEnEstePago)->max();

                Contrato::where('id_contrato', $idContrato)->update([
                    'ultimo_pago' => $ultimaFechaAdeudoPagado,
                ]);
            }


            $recibo = Recibo::create([
                'folio' => $this->generarFolio(),
                'fecha_emision' => now()->toDateString(),
                'detalle' => "PAGO DE ADEUDOS DEL CONTRATO {$contrato} ({$modo})",
                'id_pago' => $pago->id_pago
            ]);

            return [$pago, $recibo];
        });
    }

    private function generarFolio(): string
    {
        $ultimo = (Recibo::max('id_recibo') ?? 0) + 1;
        return 'R-' . now()->format('Y') . '-' . str_pad($ultimo, 5, '0', STR_PAD_LEFT);
    }
}
