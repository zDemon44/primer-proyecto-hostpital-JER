<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class PdfController extends Controller
{

    public function generarPDF()
    {
        $data = [
            'title' => 'Ejemplo de PDF en Laravel 11',
            'content' => 'Este es un ejemplo de generación de PDF con Dompdf en Laravel 11.'
        ];

        $pdf = Pdf::loadView('pdf.documento', $data);
        return $pdf->stream('archivo.pdf'); // Para visualizar en el navegador
        // return $pdf->download('archivo.pdf'); // Para descargar automáticamente
    }

}
