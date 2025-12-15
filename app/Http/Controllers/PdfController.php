<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function reporteUsuarios()
    {
        $users = User::all();

        $pdf = Pdf::loadView('pdf.reporte', compact('users'))
                  ->setPaper('a4', 'portrait'); // opcional

        // 1) Ver en el navegador
        return $pdf->stream('reporte-usuarios.pdf');

        // 2) O forzar descarga
        // return $pdf->download('reporte-usuarios.pdf');
    }
}
