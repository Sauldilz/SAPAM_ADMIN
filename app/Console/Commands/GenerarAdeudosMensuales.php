<?php

namespace App\Console\Commands;

use App\Models\Adeudo;
use App\Models\Contrato;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerarAdeudosMensuales extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'adeudos:generar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera adeudos mensuales para contratos activos';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $hoy = Carbon::today();
        $diaHoy = $hoy->day;
        $mesActual = $hoy->copy()->startOfMonth();  // ✅ mes actual normalizado

        $contratos = Contrato::where('estado_contrato', 'activo')
            ->whereHas('tipoContrato', function ($q) {
                $q->where('tarifa_mensual', '>', 0);
            })
            ->with('tipoContrato')
            ->get();

        foreach ($contratos as $contrato) {

            $tarifa = (float) ($contrato->tipoContrato->tarifa_mensual ?? 0);
            if ($tarifa <= 0) {
                continue; // seguridad extra
            }

            // Fecha inicio real del contrato
            $inicio = Carbon::parse($contrato->ultimo_pago);
            $diaInicio = $inicio->day;

            // Cursor desde el mes del contrato
            $cursor = $inicio->copy()->startOfMonth();
            $fin = $mesActual->copy(); // hasta el mes actual

            while ($cursor <= $fin) {

                // Último día del mes del cursor (29/30/31)
                $ultimoDiaMesCursor = $cursor->copy()->endOfMonth()->day;

                // Día de corte real para ese mes
                $diaCorteReal = min($diaInicio, $ultimoDiaMesCursor);

                // Fecha exacta del adeudo para ese mes (aniversario)
                $fechaAdeudo = $cursor->copy()
                    ->day($diaCorteReal)
                    ->startOfDay(); // ✅ 00:00:00 estable

                // Solo creamos si ese día ya pasó (o es hoy)
                if ($fechaAdeudo <= $hoy) {

                    Adeudo::firstOrCreate(
                        [
                            'id_contrato' => $contrato->id_contrato,
                            'mes_anio' => $fechaAdeudo,
                        ],
                        [
                            'monto' => $tarifa,
                            'saldo' => $tarifa,
                            'estado' => 'PENDIENTE',
                        ]
                    );
                }

                // siguiente mes
                $cursor->addMonth();
            }
        }

        $this->info("Adeudos generados/completados hasta {$mesActual->format('Y-m')}.");
        return 0;
    }

}
