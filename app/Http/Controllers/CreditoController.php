<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CreditoController extends Controller
{
    public function procesar(Request $request)
    {
        // Datos de entrada (estos vendrían de un formulario)
        $clientes = [
            ['cedula' => '123', 'nombre' => 'Ana', 'tipo' => 1, 'valor' => 1000000, 'plazo' => 12],
            ['cedula' => '456', 'nombre' => 'Luis', 'tipo' => 2, 'valor' => 2000000, 'plazo' => 24],
            // ... más datos
        ];

        $contadores = ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
        $totalIntereses = 0;
        $totalCreditos = 0;
        $resultados = [];

        foreach ($clientes as $c) {
            $totalCreditos++;
            $contadores[$c['tipo']]++;

            // Cálculo financiero: 8% mes anticipado
            $interes = $c['valor'] * 0.08;
            $valorTotal = $c['valor'] + $interes;
            $valorCuota = $valorTotal / $c['plazo'];
            $totalIntereses += $interes;

            $resultados[] = [
                'nombre' => $c['nombre'],
                'cuota' => $valorCuota,
                'total' => $valorTotal
            ];
        }

        return view('creditos.index', compact('resultados', 'contadores', 'totalIntereses', 'totalCreditos'));
    }
}
